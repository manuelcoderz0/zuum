<?php

namespace App\Http\Controllers\User;

use App\Constants\Status;
use App\HostingModule\HostingManager;
use App\Http\Controllers\Controller;
use App\Lib\FormProcessor;
use App\Lib\GoogleAuthenticator;
use App\Models\Contact;
use App\Models\DeviceToken;
use App\Models\Domain;
use App\Models\Form;
use App\Models\Hosting;
use App\Models\Invoice;
use App\Models\NotificationLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UserController extends Controller
{

    public function home(){
        $page_title = 'Dashboard';
        $user = auth()->user();
        //$total_ticket = SupportTicket::where('user_id', $user->id)->count();
        $total_invoice = Invoice::whereBelongsTo($user)->where('status', 2)->count();
        $total_domain = Domain::whereBelongsTo($user)->where('status', 1)->count();
        $total_service = Hosting::whereBelongsTo($user)->where('status', 1)->count();
        
        // Get overdue invoices count and total amount more safely
        $total_overdue_count = Invoice::where('status', 2)->whereBelongsTo($user)->count();
        $total_overdue_amount = Invoice::where('status', 2)->whereBelongsTo($user)->sum('amount') ?? 0;
        
        $total_overdue = (object)[
            'total' => $total_overdue_count,
            'totalDue' => $total_overdue_amount
        ];
        
        $balance = $user->balance;

        view()->share(compact('page_title'));
        return Inertia::render('user/dashboard', compact('page_title', 'user', 'total_invoice', 'total_domain', 'total_service', 'balance', 'total_overdue'));
    } 

    public function contacts()
    {
        $page_title = "All Contacts";
        $user = auth()->user();
        $contacts = $user->contacts()->orderBy('id', 'DESC')->get();
        $countries  = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        return Inertia::render('user/contacts', compact('page_title', 'contacts', 'countries'));
    }
    

    public function add_contact(Request $request){
        //dd($request->all());
        $request->validate([
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|max:100',
            'country_code' => 'nullable|string|max:10',
            'mobile_code' => 'required|max:10',
            'mobile' => ['required','regex:/^([0-9]*)$/','max:20'],
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'country' => 'required|string|max:100',
        ]);

        $user = auth()->user();
        $contact = new Contact;
        $contact->user_id = $user->id;
        $contact->firstname = $request->firstname;
        $contact->lastname = $request->lastname;
        $contact->email = $request->email;
        $contact->mobile = $request->mobile;
        $contact->country_code = $request->country_code;
        $contact->dial_code = $request->mobile_code;
        $contact->address = $request->address;
        $contact->city = $request->city;
        $contact->state = $request->state;
        $contact->zip = $request->zip;
        $contact->company = 'N/A';
        $contact->country_name = $request->country;
        $user->contacts()->save($contact);

        $notify[] = ['success', 'Contact added successfully'];
        return to_route('user.contacts')->withNotify($notify);
    }


    public function depositHistory(Request $request){
        if(!gs('deposit_module')){
            return abort(404);
        }

        $page_title = 'Deposit History';
        $deposits = auth()->user()->deposits()->searchable(['trx'])->with(['gateway'])->orderBy('id','desc')->paginate(getPaginate());
        
        return Inertia::render('user/deposit_history', [
            'page_title' => $page_title,
            'deposits' => $deposits,
        ]);
    }

    public function tickets(Request $request){
        $user = auth()->user();
        if (!$user) {
            abort(404);
        }
        $page_title = 'Support Tickets';
        
        return Inertia::render('user/support/tickets', [
            'page_title' => $page_title,
        ]);
    }

    public function show2faForm(){
        $ga = new GoogleAuthenticator();
        $user = auth()->user();
        $secret = $ga->createSecret();
        $qrCodeUrl = $ga->getQRCodeGoogleUrl($user->username . '@' . gs('site_name'), $secret);
        $pageTitle = '2FA Security';
        return view('Template::user.twofactor', compact('pageTitle', 'secret', 'qrCodeUrl'));
    }

    public function create2fa(Request $request){
        $user = auth()->user();
        $request->validate([
            'key' => 'required',
            'code' => 'required',
        ]);
        $response = verifyG2fa($user,$request->code,$request->key);
        if ($response) {
            $user->tsc = $request->key;
            $user->ts = Status::ENABLE;
            $user->save();
            $notify[] = ['success', 'Two factor authenticator activated successfully'];
            return back()->withNotify($notify);
        } else {
            $notify[] = ['error', 'Wrong verification code'];
            return back()->withNotify($notify);
        }
    }

    public function disable2fa(Request $request){
        $request->validate([
            'code' => 'required',
        ]);

        $user = auth()->user();
        $response = verifyG2fa($user,$request->code);
        if ($response) {
            $user->tsc = null;
            $user->ts = Status::DISABLE;
            $user->save();
            $notify[] = ['success', 'Two factor authenticator deactivated successfully'];
        } else {
            $notify[] = ['error', 'Wrong verification code'];
        }
        return back()->withNotify($notify);
    }

    public function transactions(){
        $page_title = 'Transactions';
        $remarks = Transaction::where('remark', '!=', null)->distinct('remark')->orderBy('remark')->get('remark');

        $transactions = Transaction::where('user_id',auth()->id())->searchable(['trx'])->filter(['trx_type','remark'])->orderBy('id','desc')->paginate(getPaginate());
        
        return Inertia::render('user/transactions', [
            'page_title' => $page_title,
            'remarks' => $remarks,
            'transactions' => $transactions,
        ]);
    }

    public function kycForm(){
        if (auth()->user()->kv == Status::KYC_PENDING) {
            $notify[] = ['error','Your KYC is under review'];
            return to_route('user.home')->withNotify($notify);
        }
        if (auth()->user()->kv == Status::KYC_VERIFIED) {
            $notify[] = ['error','You are already KYC verified'];
            return to_route('user.home')->withNotify($notify);
        }
        $pageTitle = 'KYC Form';
        $form = Form::where('act','kyc')->first();
        return view('Template::user.kyc.form', compact('pageTitle','form'));
    }

    public function kycData(){
        $user = auth()->user();
        $pageTitle = 'KYC Data';
        abort_if($user->kv == Status::VERIFIED,403);
        
        return view('Template::user.kyc.info', compact('pageTitle','user'));
    }

    public function kycSubmit(Request $request){  
        $form = Form::where('act','kyc')->first();
        $formData = @$form->form_data ?? [];
        $formProcessor = new FormProcessor();
        $validationRule = $formProcessor->valueValidation($formData);
        $request->validate($validationRule);
        $user = auth()->user();
        foreach (@$user->kyc_data ?? [] as $kycData) {
            if ($kycData->type == 'file') {
                fileManager()->removeFile(getFilePath('verify').'/'.$kycData->value);
            }
        }
        $userData = $formProcessor->processFormData($request, $formData);
        $user->kyc_data = $userData;
        $user->kyc_rejection_reason = null;
        $user->kv = Status::KYC_PENDING;
        $user->save();

        $notify[] = ['success','KYC data submitted successfully'];
        return to_route('user.home')->withNotify($notify);

    }

    public function userData()
    {
        $user = auth()->user();

        if ($user->profile_complete == Status::YES) {
            return to_route('user.home');
        }

        $page_title  = 'Complete Your Profile';
        $info       = json_decode(json_encode(getIpInfo()), true);
        $mobile_code = @implode(',', $info['code']);
        $countries  = json_decode(file_get_contents(resource_path('views/partials/country.json')));
        
        return Inertia::render('user/user_data', [
            'page_title' => $page_title,
            'user' => $user,
            'countries' => $countries,
            'mobile_code'=> $mobile_code,
        ]);
    }

    public function userDataSubmit(Request $request){

        $user = auth()->user();

        if ($user->profile_complete == Status::YES) {
            return to_route('user.home');
        }

        $countryData  = (array)json_decode(file_get_contents(resource_path('views/partials/country.json')));
        $countryCodes = implode(',', array_keys($countryData));
        $mobileCodes  = implode(',', array_column($countryData, 'dial_code'));
        $countries    = implode(',', array_column($countryData, 'country'));

        $request->validate([
            'country_code' => 'required|in:' . $countryCodes,
            'country'      => 'required|in:' . $countries,
            'mobile_code'  => 'required|in:' . $mobileCodes,
            'username'     => 'required|unique:users|min:6',
            'mobile'       => ['required','regex:/^([0-9]*)$/',Rule::unique('users')->where('dial_code',$request->mobile_code)],
        ]);


        if (preg_match("/[^a-z0-9_]/", trim($request->username))) {
            $notify[] = ['info', 'Username can contain only small letters, numbers and underscore.'];
            $notify[] = ['error', 'No special character, space or capital letters in username.'];
            return back()->withNotify($notify)->withInput($request->all());
        }

        $user->country_code = $request->country_code;
        $user->mobile       = $request->mobile;
        $user->username     = $request->username;


        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->zip = $request->zip;
        $user->country_name = @$request->country;
        $user->dial_code = $request->mobile_code;

        $user->profile_complete = Status::YES;
        $user->save();

        return to_route('user.home');
    }

    public function addDeviceToken(Request $request){

        $validator = Validator::make($request->all(), [
            'token' => 'required',
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()->all()];
        }

        $deviceToken = DeviceToken::where('token', $request->token)->first();

        if ($deviceToken) {
            return ['success' => true, 'message' => 'Already exists'];
        }

        $deviceToken          = new DeviceToken();
        $deviceToken->user_id = auth()->user()->id;
        $deviceToken->token   = $request->token;
        $deviceToken->is_app  = Status::NO;
        $deviceToken->save();

        return ['success' => true, 'message' => 'Token saved successfully'];
    }

    public function downloadAttachment($fileHash){
        $filePath = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $title = slug(gs('site_name')).'- attachments.'.$extension;
        try {
            $mimetype = mime_content_type($filePath);
        } catch (\Exception $e) {
            $notify[] = ['error','File does not exists'];
            return back()->withNotify($notify);
        }
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }

    public function emailHistory(Request $request){   
        $page_title = 'Email History';
        $emails = NotificationLog::where('user_id', auth()->user()->id)->where('notification_type', 'email')->with('user')->orderBy('id','desc')->paginate(getPaginate());
        return Inertia::render('user/email_history', [
            'page_title' => $page_title,
            'emails' => $emails,
        ]);
    }

    function emailDetails($id){ 
        $page_title = 'Email Details'; 
        $email = NotificationLog::where('user_id', auth()->user()->id)->where('notification_type', 'email')->findOrFail($id);
        return Inertia::render('user/email_details', [
            'page_title' => $page_title,
            'email' => $email,
        ]);
        //return view('email_details', compact('pageTitle', 'email'));
    }

    public function loginHosting($id){
        
        $service = Hosting::whereBelongsTo(auth()->user())->findOrFail($id);
        $product = $service->product;
        $server = $service->server;
        $serverGroup = $server->group;

        if(!$product->server_group_id){
            $notify[] = ['error', 'Unable to auto-login'];
            return back()->withNotify($notify);
        }

        if(!$server){
            $notify[] = ['error', 'There is no selected server to auto-login'];
            return back()->withNotify($notify); 
        }

        $execute = HostingManager::init($serverGroup)->loginAccount($service);

        if(!$execute['success']){
            $notify[] = ['error', $execute['message']];
            return back()->withNotify($notify);
        }

        return back()->with('login_url', $execute['url']);
    }
}
