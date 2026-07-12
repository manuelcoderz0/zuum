<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Http\Controllers\Controller;
use App\Lib\CurlRequest;
use App\Models\AdminNotification;
use App\Models\DomainSetup;
use App\Models\Domain;
use App\Models\DomainRegister;  
use App\Models\Deposit;
use App\Models\Hosting;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceCategory;
use App\Models\User;
use App\Models\UserLogin;
use App\Rules\FileTypeValidate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class AdminController extends Controller {

    public function dashboard() {
        $page_title = 'Dashboard';

        // User Info
        $widget['total_users']             = User::count();
        $widget['verified_users']          = User::active()->count();
        $widget['email_unverified_users']  = User::emailUnverified()->count();
        $widget['mobile_unverified_users'] = User::mobileUnverified()->count();

        $userLoginData = UserLogin::where('created_at', '>=', Carbon::now()->subDays(3000))->get(['browser', 'os', 'country']);

        $chart['user_browser_counter'] = $userLoginData->groupBy('browser')->map(function ($item, $key) {
            return collect($item)->count();
        });

        $chart['user_os_counter'] = $userLoginData->groupBy('os')->map(function ($item, $key) {
            return collect($item)->count();
        });
        $chart['user_country_counter'] = $userLoginData->groupBy('country')->map(function ($item, $key) {
            return collect($item)->count();
        })->sort()->reverse()->take(5);

        $deposit['total_deposit_amount']   = Deposit::successful()->sum('amount');
        $deposit['total_deposit_pending']  = Deposit::pending()->count();
        $deposit['total_deposit_rejected'] = Deposit::rejected()->count();
        $deposit['total_deposit_charge']   = Deposit::successful()->sum('charge');

       

        

        $trans = Deposit::successful()->where('created_at', '>=', now()->subDays(30))->selectRaw("DATE(created_at) as created_on")->selectRaw("SUM(amount) as amount")->groupBy('created_on')->orderBy('created_on', 'asc')->get();

        
        $statistics['count_active_service'] = Hosting::active()->count();
        $statistics['count_domain_service'] = Domain::active()->count();
        $order_status = Order::status();
        
        return Inertia::render('admin/dashboard', [
            'page_title'    => $page_title,
            'widget'   => $widget,
            'chart'    => $chart,
            'trans'    => $trans,
            'deposit'  => $deposit,
            'order_status'       => $order_status,
            //'invoice_statistics' => $invoice_statistics,
            //'order_statistics'   => $order_statistics,
            'statistics'         => $statistics,
        ]);
    }

    public function profile() {
        $page_title = "Profile";
        $admin     = auth('admin')->user();
        return Inertia::render('admin/profile', [
            'title' => $page_title,
            'admin' => $admin
        ]);
    }

    public function profileUpdate(Request $request) {
        $request->validate([
            'name'  => 'required',
            'email' => 'required|email',
            'image' => 'nullable',
        ]);
        $user = auth('admin')->user();

        if ($request->hasFile('image')) {
            validator(['image' => $request->image], [
                'image' => [new FileTypeValidate(['jpg','jpeg','png','webp'])]
            ])->validate();
            try {
                $old         = $user->image;
                $user->image = fileUploader($request->image, getFilePath('adminProfile'), getFileSize('adminProfile'), $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload your image'];
                return back()->withNotify($notify);
            }
        }

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->save();
        $notify[] = ['success', 'Profile updated successfully'];
        return to_route('admin.profile')->withNotify($notify);
    }

    public function password() {
        $page_title = 'Password Setting';
        $admin     = auth('admin')->user();
        return Inertia::render('admin/password', [
            'title' => $page_title,
            'admin' => $admin
        ]);
    }

    public function passwordUpdate(Request $request) {
        $request->validate([
            'old_password' => 'required',
            'password'     => 'required|min:5|confirmed',
        ]);

        $user = auth('admin')->user();
        if (!Hash::check($request->old_password, $user->password)) {
            $notify[] = ['error', 'Password doesn\'t match!!'];
            return back()->withNotify($notify);
        }
        $user->password = Hash::make($request->password);
        $user->save();
        $notify[] = ['success', 'Password changed successfully.'];
        return to_route('admin.password')->withNotify($notify);
    }

    public function notifications() {
        $notifications   = AdminNotification::orderBy('id', 'desc')->with('user')->paginate(getPaginate());
        $has_unread       = AdminNotification::where('is_read', Status::NO)->exists();
        $has_notification = AdminNotification::exists();
        $page_title       = 'Notifications';

        return Inertia::render('admin/notifications', compact('page_title', 'notifications', 'has_unread', 'has_notification'));
    }

    public function notificationRead($id) {
        $notification          = AdminNotification::findOrFail($id);
        $notification->is_read = Status::YES;
        $notification->save();
        $url = $notification->click_url;
        if ($url == '#') {
            $url = url()->previous();
        }
        return redirect($url);
    }

    public function readAllNotification() {
        AdminNotification::where('is_read', Status::NO)->update([
            'is_read' => Status::YES,
        ]);
        $notify[] = ['success', 'Notifications read successfully'];
        return back()->withNotify($notify);
    }

    public function deleteAllNotification() {
        AdminNotification::truncate();
        $notify[] = ['success', 'Notifications deleted successfully'];
        return back()->withNotify($notify);
    }

    public function deleteSingleNotification($id) {
        AdminNotification::where('id', $id)->delete();
        $notify[] = ['success', 'Notification deleted successfully'];
        return back()->withNotify($notify);
    }

    public function downloadAttachment($fileHash) {
        $filePath  = decrypt($fileHash);
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $title     = slug(gs('site_name')) . '- attachments.' . $extension;
        try {
            $mimetype = mime_content_type($filePath);
        } catch (\Exception $e) {
            $notify[] = ['error', 'File does not exists'];
            return back()->withNotify($notify);
        }
        header('Content-Disposition: attachment; filename="' . $title);
        header("Content-Type: " . $mimetype);
        return readfile($filePath);
    }


    public function automationErrors(){
        $page_title = 'Automation Errors';
        $notifications = AdminNotification::orderBy('id','desc')->where('api_response', 1)->paginate(getPaginate());
        return Inertia::render('admin/automation_errors', [
            'title' => $page_title,
            'notifications' => $notifications
        ]);
    }

    public function deleteAutomationErrors(){
  
        AdminNotification::where('api_response', 1)->delete();

        $notify[] = ['success', 'Automation errors deleted successfully'];
        return back()->withNotify($notify);
    }

    public function readAutomationErrors(){

        AdminNotification::where('api_response', 1)->where('is_read', 0)->update([
            'is_read'=>1
        ]);

        $notify[] = ['success', 'Automation errors read successfully'];
        return back()->withNotify($notify);
    }

    public function deleteAutomationError($id){
        $data = AdminNotification::where('api_response', 1)->findOrFail($id);
        $data->delete();

        $notify[] = ['success', 'An automation error was deleted successfully'];
        return back()->withNotify($notify);
    }

    public function checkSlug(Request $request){

    	$validator = Validator::make($request->all(), [
            'input' => 'required',
            'product_id' => 'sometimes|exists:products,id',
            'id' => 'nullable|exists:service_categories,id',
            'model_type' => 'required|in:service_category,product',
            'category_id' => 'sometimes|exists:service_categories,id'
        ]);
     
        if(!$validator->passes()){
            return response()->json(['error'=>$validator->errors()->all()]);
        }
     
        if($request->model_type == 'service_category'){
            $serviceCategory = ServiceCategory::where('slug', $request->input)->when($request->id, function($query) use ($request){
                $query->where('id', '!=', $request->id);
            })->first();

            if($serviceCategory){
                return ['success'=>false, 'message'=>'This slug is already used'];
            }

            return ['success'=>true, 'message'=>'OK'];
        }

        $product = Product::where('slug', $request->input)->where('category_id', $request->category_id)->when($request->product_id, function($query) use ($request){
            $query->where('id', '!=', $request->product_id);
        })->first();
       
        if($product){
            return ['success'=>false, 'message'=>'This slug is already used'];
        }

        return ['success'=>true, 'message'=>'OK'];
    }

    public function services(){
        $page_title = 'All Services';
        $services = Hosting::searchable(['user:username', 'user:email', 'domain'])->orderBy('id', 'DESC')->with('product.serviceCategory', 'user')->paginate(getPaginate());
        
        return Inertia::render('admin/services', compact('page_title', 'services'));
    }

    public function domains(){
        $page_title = 'All Domains';
        $domains = Domain::searchable(['user:username', 'user:email', 'domain'])->orderBy('id', 'DESC')->with('user')->paginate(getPaginate());
        $tlds = DomainSetup::orderBy('id', 'ASC')->get(['id', 'extension']);
        $users = User::orderBy('id', 'ASC')->get(['id', 'email']);
        $registers = DomainRegister::active()->orderBy('id', 'DESC')->get(['id', 'name']); 
        
        return Inertia::render('admin/domains', compact('page_title', 'domains', 'tlds', 'users', 'registers'));
    }

    public function addDomain(Request $request){
        $request->validate([
            'domain' => ['required', 'regex:/^[a-zA-Z0-9.-]+$/', 'unique:domains,domain'],
            'authcode' => 'nullable',
            'user_id' => 'required|integer',
            'tld' => 'required|integer',
            'registrar' => 'required|integer',
        ]);

        $domain = new Domain;
        $domain->domain = $request->domain;
        $domain->auth_code = $request->authcode;
        $domain->invoice = "1";
        $domain->domain_setup_id = $request->tld;
        $domain->domain_register_id = $request->registrar;
        $domain->user_id = $request->user_id;

        $domain->save();

        $notify[] = ['success', 'Domain added successfully'];
        return back()->withNotify($notify);
    }
}
