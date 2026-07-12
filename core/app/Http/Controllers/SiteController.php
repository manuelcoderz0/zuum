<?php

namespace App\Http\Controllers;


use App\Constants\Status;
use App\Domain\Register;
use App\Models\DomainRegister;
use App\Models\DomainSetup;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\Page;
use App\Models\Product;
use App\Models\ServiceCategory;
use App\Models\Subscriber;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class SiteController extends Controller {

    public function index(){
        $reference = @$_GET['reference'];
        if ($reference) {
            session()->put('reference', $reference);
        }

        $page_title   = 'Home';
        //$sections = Page::where('slug','/')->first();
        //$seoContents = $sections->seo_content;
        //$seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        
        view()->share(compact('page_title'));
        return Inertia::render('home', compact('page_title'));
    }

    public function changeLanguage($lang = null) {
        $language = Language::where('code', $lang)->first();
        if (!$language) {
            $lang = 'en';
        }
        session()->put('lang', $lang);
        return back();
    }

    public function maintenance() {
        $page_title = 'Maintenance Mode';
        if (gs('maintenance_mode') == Status::DISABLE) {
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->first();
        
        return Inertia::render('maintenance', [
            'page_title' => $page_title,
            'maintenance' => $maintenance
        ]);
    }

    public function placeholderImage($size = null){
        $imgWidth = explode('x',$size)[0];
        $imgHeight = explode('x',$size)[1];
        $text = $imgWidth . '×' . $imgHeight;
        $fontFile = realpath('assets/font/solaimanLipi_bold.ttf');
        $fontSize = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if($imgHeight < 100 && $fontSize > 30){
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $bgFill);
        $textBox = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function blogs() {
        $page_title = 'Announcements';
        $sections = Page::where('slug', 'announcements')->first();
        
        return Inertia::render('blogs', [
            'page_title' => $page_title,
            'sections'=> $sections,
        ]);
    }

    public function registerDomain(Request $request) {

        $page_title = 'Register New Domain';
        $domain = strtolower($request->domain);
        $result = [];   

        if ($domain) { 
            if (strpos($domain, '.') === false) {
                $domain .= '.com';
            }

            $request->validate([
                'domain' => ['required', 'regex:/^[a-zA-Z0-9.-]+$/']
            ], [
                'domain.unique' => 'Domain already exists. Please renew or contact support.'
            ]);
            
            // Check if domain exists
            if (\App\Models\Domain::where('domain', $domain)->exists()) {
                $notify[] = ['error', 'Domain already exists. Please renew or contact support.'];
                return redirect()->route('register.domain')->withNotify($notify);
            }

           
            $request->merge(['domain' => $domain]);
            $result = \App\Domain\Search::domain($domain, false);
        }
        $tlds = DomainSetup::with('pricing')->get()->map(function($tld) {
            $tld->renewPriceForOneYear = $tld->pricing ? $tld->pricing->renewPrice()[1]['renew'] ?? null : null;
            return $tld;
        });

        view()->share(compact('page_title'));
        return Inertia::render('register_domain', compact('page_title', 'tlds', 'result'));
    }

    public function transferDomain(Request $request) {

        $page_title = 'Transfer Domain';
        $domain = strtolower($request->domain);
        $result = [];

        if ($domain) {

            $request->validate([
                'domain' => ['required', 'regex:/^[a-zA-Z0-9.-]+$/']
            ], [
                'domain.unique' => 'Domain already exists. Please renew or contact support.'
            ]);
            
            // Check if domain exists
            if (\App\Models\Domain::where('domain', $domain)->exists()) {
                $notify[] = ['error', 'Domain already exists. Please renew or contact support.'];
                return redirect()->route('register.domain')->withNotify($notify);
            }

            // Use the centralized search logic (same as search) to check domain status
            $request->merge(['domain' => $domain]);
            $result = \App\Domain\Search::domain($domain, false);
        }

        return Inertia::render('transfer_domain', compact('page_title', 'result'));
    }

    public function domain_pricing() {

        $page_title = 'Domain Pricing';
        $tlds = Inertia::scroll(fn () => DomainSetup::with('pricing')->paginate(getPaginate())->through(function($tld) {
            $tld->renewPriceForOneYear = $tld->pricing ? $tld->pricing->renewPrice()[1]['renew'] ?? null : null;
            return $tld;
        }));

        view()->share(compact('page_title'));
        return Inertia::render('domain_pricing', compact('page_title', 'tlds'));
    }

    public function serviceCategory($slug = null) {

        $service_category = ServiceCategory::active()->when($slug, function ($category) use ($slug) {
            $category->where('slug', $slug);
        })->firstOrFail(); 
        $products = $service_category->products($filter = true)->paginate(getPaginate());
        //dd($products);
        $page_title = $service_category->name;
        return Inertia::render('service_category', [
            'page_title' => $page_title,
            'service_category'=> $service_category,
            'products' => $products
        ]);
    }

    public function productConfigure($categorySlug, $productSlug, $id) {

        $product = Product::active()->where('id', $id)->whereHas('serviceCategory', function ($category) {
            $category->active($category);
        })->whereHas('price', function ($price) {
            $price->priceFilter($price);
        })->with('getConfigs.activeGroup.activeOptions.activeSubOptions.getOnlyPrice')->firstOrFail();

        $domains = [];
        $page_title = 'Product Configure';

        if ($product->domain_register) {
            $domains = DomainSetup::active()->orderBy('id', 'DESC')->with('pricing')->get();
        }
        //dd($product->price);

        return Inertia::render('product_configure', [
            'page_title' => $page_title,
            'domains' => $domains,
            'product' => $product,
            'price' => $product->price
        ]);
    } 

    public function pages($slug){

        $page = Page::where('slug',$slug)->firstOrFail();
        $page_title = $page->name;
        $sections = $page->secs;
        $seoContents = $page->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        
        return Inertia::render('pages', [
            'page_title' => $page_title,
            'sections'=> $sections,
            'seoImage'=> $seoImage,
            'seoContents'=> $seoContents
        ]);
    }

    public function contact(){
        
        $page_title = "Contact Us";
        $user = auth()->user();
        $sections = Page::where('slug','contact')->first();
        $seoContents = $sections->seo_content;
        $seoImage = @$seoContents->image ? getImage(getFilePath('seo') . '/' . @$seoContents->image, getFileSize('seo')) : null;
        
        return Inertia::render('contact', [
            'page_title' => $page_title,
            'user' => $user,
            'sections'=> $sections,
            'seoImage'=> $seoImage,
            'seoContents'=> $seoContents
        ]);
    }

    public function whois() {
        $page_title = "Whois Checker";
        $sections = Page::where('slug', 'whois')->first();
        return Inertia::render('whois', compact('page_title', 'sections'));
    }

    public function knowledgebase()
    {
        $page_title = "Knowledgebase";
        $user = auth()->user();
        return Inertia::render('knowledgebase', compact('page_title', 'user'));
    }
    
    public function policyPages($slug)
    {   
        $policy = Frontend::where('slug',$slug)->where('data_keys','policy_pages.element')->firstOrFail();
        $page_title = $policy->data_values->title;
        $seo_contents = $policy->seo_content;
        $seo_image = @$seo_contents->image ? frontendImage('policy_pages',$seo_contents->image,getFileSize('seo'),true) : null;
        return Inertia::render('policy', [
            'page_title' => $page_title,
            'policy' => $policy,
            'seo_image'=> $seo_image,
            'seo_contents'=> $seo_contents
        ]);
    }

    public function cookieAccept(){
        Cookie::queue('gdpr_cookie',gs('site_name') , 43200);
    }

    public function cookiePolicy(){
        $cookieContent = Frontend::where('data_keys','cookie.data')->first();
        abort_if($cookieContent->data_values->status != Status::ENABLE,404);
        $page_title = 'Cookie Policy';
        $cookie = Frontend::where('data_keys','cookie.data')->first();
        
        return Inertia::render('cookie', [
            'page_title' => $page_title,
            'cookie' => $cookie
        ]);
    }


    public function subscribe(Request $request) {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255|unique:subscribers,email'
        ]);

        if (!$validator->passes()) {
            return response()->json(['error' => $validator->errors()->all()]);
        }

        $newSubscriber = new Subscriber();
        $newSubscriber->email = $request->email;
        $newSubscriber->save();

        $notify[] = ['success', 'Thank you, we will notice you our latest news'];
        return back()->withNotify($notify);
    }


    public function searchDomain(Request $request) {

        $validator = Validator::make($request->all(), [
            'domain' => ['required', 'regex:/^[a-zA-Z0-9.-]+$/']
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'=>false,
                'message'=>[$validator->errors()->all()],
            ]);
        }

        $domain = strtolower($request->domain);
        $result = \App\Domain\Search::domain($domain, false);

        if (!$result['success']) {
            return ['success' => false, 'message' => $result['message']];
        }

        if (@$result['data']['status'] == 'ERROR') {
            return ['success' => false, 'message' => $result['data']['message']];
        }
  
        return ['success' =>true, 'result'=>$result];
    }
}
