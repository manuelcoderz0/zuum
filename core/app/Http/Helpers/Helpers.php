<?php

use App\Constants\Status;
use App\Lib\ClientInfo;
use App\Lib\FileManager;
use App\Models\Extension;
use App\Models\Frontend;
use App\Models\GeneralSetting;
use App\Models\Language;
use App\Models\ShoppingCart;
use App\Notify\Notify;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;



function billingCycle($period = null, $showNextDate = false) {
    try {

        $array = [
            0 => ['billing_cycle' => 'one_time', 'showText' => 'One Time', 'carbon' => null, 'index' => 0],
            1 => ['billing_cycle' => 'monthly', 'carbon' => Carbon::now()->addMonth()->toDateTimeString(), 'showText' => 'Monthly', 'index' => 1],
            2 => ['billing_cycle' => 'quarterly', 'carbon' => Carbon::now()->addMonth(3)->toDateTimeString(), 'showText' => 'Quarterly', 'index' => 2],
            3 => ['billing_cycle' => 'semi_annually', 'carbon' => Carbon::now()->addMonth(6)->toDateTimeString(), 'showText' => 'Semi Annually', 'index' => 3],
            4 => ['billing_cycle' => 'annually', 'carbon' => Carbon::now()->addYear()->toDateTimeString(), 'showText' => 'Annually', 'index' => 4],
            5 => ['billing_cycle' => 'biennially', 'carbon' => Carbon::now()->addYear(2)->toDateTimeString(), 'showText' => 'Biennially', 'index' => 5],
            6 => ['billing_cycle' => 'triennially', 'carbon' => Carbon::now()->addYear(3)->toDateTimeString(), 'showText' => 'Triennially', 'index' => 6]
        ];

        if (!is_numeric($period) && !$showNextDate) {
            return $array;
        }

        foreach ($array as $index => $data) {

            $type = $data['billing_cycle'];

            if (is_numeric($period)) {
                $type = $index;
            }

            if ($type == $period) {

                if ($showNextDate) {
                    return $data;
                }

                return $index;
            }
        }
    } catch (\Exception $e) {
        return $e->getMessage();
    }
}

function diffForHumans($date)
{
    $lang = session()->get('lang');

    if(!$lang){
        $lang = getDefaultLang();
    }

    Carbon::setlocale($lang);
    return Carbon::parse($date)->diffForHumans();
}

function fileManager()
{
    return new FileManager();
}

function fileUploader($file, $location, $size = null, $old = null, $thumb = null,$filename = null)
{
    $fileManager = new FileManager($file);
    $fileManager->path = $location;
    $fileManager->size = $size;
    $fileManager->old = $old;
    $fileManager->thumb = $thumb;
    $fileManager->filename = $filename;
    $fileManager->upload();
    return $fileManager->filename;
}

function frontendImage($sectionName, $image, $size = null,$seo = false)
{
    if ($seo) {
        return getImage('assets/images/frontend/' . $sectionName . '/seo/' . $image, $size);
    }
    return getImage('assets/images/frontend/' . $sectionName . '/' . $image, $size);
}

function getAmount($amount, $length = 2)
{
    $amount = round($amount ?? 0, $length);
    return $amount + 0;
}

function getContent($dataKeys, $singleQuery = false, $limit = null, $orderById = false) {


    if ($singleQuery) {
        $content = Frontend::where('data_keys', $dataKeys)->orderBy('id', 'desc')->first();
    } else {
        $article = Frontend::query();
        $article->when($limit != null, function ($q) use ($limit) {
            return $q->limit($limit);
        });
        if ($orderById) {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id')->get();
        } else {
            $content = $article->where('data_keys', $dataKeys)->orderBy('id', 'desc')->get();
        }
    }
    return $content;
}

function getDefaultLang(){
    return Language::where('is_default', Status::YES)->first()->code ?? 'en';
}

function getFilePath($key)
{
    return fileManager()->$key()->path;
}

function getFileSize($key)
{
    return fileManager()->$key()->size;
}

function getIpInfo()
{
    $ipInfo = ClientInfo::ipInfo();
    return $ipInfo;
}

function getImage($image, $size = null)
{
    $clean = '';
    if (file_exists($image) && is_file($image)) {
        return asset($image) . $clean;
    }
    if ($size) {
        return route('placeholder.image', $size);
    }
    return asset('assets/images/default.png');
}

function getPageSections($arr = false)
{
    $jsonUrl = resource_path('views/') . 'sections.json';
    $sections = json_decode(file_get_contents($jsonUrl));
    if ($arr) {
        $sections = json_decode(file_get_contents($jsonUrl), true);
        ksort($sections);
    }
    return $sections;
}

function getPaginate($paginate = null)
{
    if (!$paginate) {
        $paginate = gs('paginate_number');
    }
    return $paginate;
}

function getRealIP()
{
    $ip = $_SERVER["REMOTE_ADDR"];
    //Deep detect ip
    if (filter_var(@$_SERVER['HTTP_FORWARDED'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED'];
    }
    if (filter_var(@$_SERVER['HTTP_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_X_FORWARDED_FOR'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    if (filter_var(@$_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_X_REAL_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_X_REAL_IP'];
    }
    if (filter_var(@$_SERVER['HTTP_CF_CONNECTING_IP'], FILTER_VALIDATE_IP)) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    }
    if ($ip == '::1') {
        $ip = '127.0.0.1';
    }

    return $ip;
}

function getSld($domain){
    $domain = strtolower($domain);
    return explode('.', $domain)[0];
}

function getTld($domain){
    $domain = strtolower($domain);
    $explode = explode('.', $domain);

    if(count($explode) > 1){
        array_shift($explode);
        return '.'.implode('.', $explode);
    }

    return null;
}

function getTrx($length = 12)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function gs($key = null){
    $general = Cache::get('GeneralSetting');
    if (!$general) {
        $general = GeneralSetting::first();
        Cache::put('GeneralSetting', $general);
    }

    if (is_array($key)) {
        $result = [];
        foreach ($key as $k) {
            $result[$k] = @$general->$k;
        }
        return $result;
    }

    if ($key) return @$general->$key;
    return $general;
}

function keyToTitle($text)
{
    return ucfirst(preg_replace("/[^A-Za-z0-9 ]/", ' ', $text));
}

function load_extension($key)
{
    $extension = Extension::where('act', $key)->where('status', Status::ENABLE)->first();
    return $extension ? $extension->generateScript() : '';
}

function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = true,$pushImage = null)
{
    $globalShortCodes = [
        'site_name' => gs('site_name'),
        'site_currency' => gs('cur_text'),
        'currency_symbol' => gs('cur_sym'),
    ];

    if (gettype($user) == 'array') {
        $user = (object) $user;
    }

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes = $shortCodes;
    $notify->user = $user;
    $notify->createLog = $createLog;
    $notify->pushImage = $pushImage;
    $notify->userColumn = isset($user->id) ? $user->getForeignKey() : 'user_id';
    $notify->send();
}

function osBrowser()
{
    $osBrowser = ClientInfo::osBrowser();
    return $osBrowser;
}

function pricing($billingCycle = null, $price = null, $type = null, $showText = false, $column = null) {
    try {

        $array = [
            1 => ['setupFee' => 'monthly_setup_fee', 'price' => 'monthly'],
            2 => ['setupFee' => 'quarterly_setup_fee', 'price' => 'quarterly'],
            3 => ['setupFee' => 'semi_annually_setup_fee', 'price' => 'semi_annually'],
            4 => ['setupFee' => 'annually_setup_fee',  'price' => 'annually'],
            5 => ['setupFee' => 'biennially_setup_fee', 'price' => 'biennially'],
            6 => ['setupFee' => 'triennially_setup_fee', 'price' => 'triennially']
        ];

        if (!$price) {
            return implode(',', array_column($array, 'price'));
        }

        if (!$type) {
            $general = gs();
            $options = null;

            foreach ($array as $data) {
                $setupFee = null;
                $getColumn = $data['price'];
                $getFeeColumn = $data['setupFee'];

                if ($billingCycle && $billingCycle == 1) {
                    if ($price->monthly_setup_fee > 0) {
                        $setupFee .= ' + ' . $general->cur_sym . getAmount($price->monthly_setup_fee) . ' ' . $general->cur_text . ' Setup Fee';
                    }

                    $options .= '<option value="monthly">' .
                        $general->cur_sym . getAmount($price->monthly) . ' ' . $general->cur_text .
                        $setupFee
                        . '</option>';

                    return $options;
                }

                if ($price->$getColumn >= 0) {

                    if ($price->$getFeeColumn > 0) {
                        $setupFee .= ' + ' . $general->cur_sym . getAmount($price->$getFeeColumn) . ' ' . $general->cur_text . ' Setup Fee';
                    }

                    $options .= '<option value="' . $getColumn . '">' .
                        $general->cur_sym . getAmount($price->$getColumn) . ' ' . $general->cur_text . ' ' . ucwords(str_replace('_', ' ', $getColumn)) . ' ' .
                        $setupFee
                        . '</option>';
                }
            }

            return $options;
        }

        foreach ($array as $data) {

            $getColumn = $data['price'];

            if ($column) {
                if ($type == 'price') {
                    return getAmount($price->$column);
                } else {
                    $column = $column . '_setup_fee';
                    return getAmount($price->$column);
                }
            }

            if ($billingCycle && $billingCycle == 1) {
                if ($showText) {
                    if ($type == 'price') {
                        return 'One Time';
                    }
                    return 'Setup Fee';
                }

                if ($type == 'price') {
                    return getAmount($price->monthly);
                }

                return getAmount($price->monthly_setup_fee);
            }

            if ($price->$getColumn >= 0) {

                if ($showText) {
                    if ($type == 'price') {
                        $replace = str_replace('_', ' ', $getColumn);
                        return ucwords($replace);
                    }
                    return 'Setup Fee';
                }

                if ($type == 'price') {
                    return getAmount($price->$getColumn);
                }

                $getColumn = $data[$type];
                return getAmount($price->$getColumn);
            }
        }
    } catch (\Exception $e) {
        return $e->getMessage();
    }
}


function productType() {
    $array = [
        1 => 'Shared Hosting',
        2 => 'Reseller Hosting',
        3 => 'Server/VPS',
        4 => 'Other',
    ];

    return $array;
}

function random_id(){
    $id = date('shdy');
    $cart = ShoppingCart::orderBy('id', 'DESC')->first();
    if($cart){
        $id = $id.$cart->id;
    }else{
        $id = $id.rand(10, 99);
    }
    return $id;
}

function showAmount($amount, $decimal = 2, $separate = true, $exceptZeros = false, $currencyFormat = true)
{
    $separator = '';
    if ($separate) {
        $separator = ',';
    }
    $printAmount = number_format($amount, $decimal, '.', $separator);
    if ($exceptZeros) {
        $exp = explode('.', $printAmount);
        if ($exp[1] * 1 == 0) {
            $printAmount = $exp[0];
        } else {
            $printAmount = rtrim($printAmount, '0');
        }
    }
    if ($currencyFormat) {
        if (gs('currency_format') == Status::CUR_BOTH) {
            return gs('cur_sym').$printAmount.' '.__(gs('cur_text'));
        }elseif(gs('currency_format') == Status::CUR_TEXT){
            return $printAmount.' '.__(gs('cur_text'));
        }else{
            return gs('cur_sym').$printAmount;
        }
    }
    return $printAmount;
}


function showDateTime($date, $format = 'Y-m-d h:i A')
{
    if (!$date) {
        return false;
    }
    $lang = session()->get('lang');
    Carbon::setlocale($lang ?? 'en');
    return Carbon::parse($date)->translatedFormat($format);
}

function siteFavicon() {
    return getImage(getFilePath('logoIcon'). '/favicon.png');
}

function siteLogo($type = null) {
    $name = $type ? "/logo_$type.svg" : '/logo.svg';
    return getImage(getFilePath('logoIcon') . $name);
}

function urlPath($routeName, $routeParam = null)
{
    if ($routeParam == null) {
        $url = route($routeName);
    } else {
        $url = route($routeName, $routeParam);
    }
    $basePath = route('home');
    $path = str_replace($basePath, '', $url);
    return $path;
}

function verificationCode($length){
    if ($length == 0) return 0;
    $min = pow(10, $length - 1);
    $max = (int) ($min - 1).'9';
    return random_int($min,$max);
}

function verify_captcha(): bool {

    $token  = request()->input('captcha');
    $secret = config('services.turnstile.secret_key');

    if (!$token || !$secret) {
        return false;
    }

    try {
        $response = Http::asForm()->post(
            'https://challenges.cloudflare.com/turnstile/v0/siteverify',
            [
                'secret'   => $secret,
                'response' => $token,
                'remoteip' => request()->ip(),
            ]
        );

        $data = $response->json();

        return $data['success'] ?? false;
    } catch (\Exception $e) {
        return false;
    }
}


function welcomeEmail() {
    try {

        $array = [
            1 => ['name' => 'Hosting Account Welcome Email', 'act' => 'HOSTING_ACCOUNT'],
            2 => ['name' => 'Reseller Account Welcome Email', 'act' => 'RESELLER_ACCOUNT'],
            3 => ['name' => 'Dedicated/VPS Server Welcome Email', 'act' => 'VPS_SERVER'],
            4 => ['name' => 'Other Product/Service Welcome Email', 'act' => 'OTHER_PRODUCT'],
        ];

        return $array;
    } catch (\Exception $e) {
        return $e->getMessage();
    }
}