<?php

namespace App\Http\Controllers\Admin;

use App\Constants\Status;
use App\Lib\VisitorManager;
use App\Http\Controllers\Controller;
use App\Models\Frontend;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GeneralSettingController extends Controller {

    public function countryDetectorSetting()
    {
        $page_title = "Country Detector";
        $ip        = getRealIP();
        $ipInfo    = (new VisitorManager)->countryDetector($ip);

        return view('admin.setting.country_detector', compact('page_title', 'ip', 'ipInfo'));
    }

    public function countryDetectorUpdate(Request $request)
    {

        $request->validate([
            'country_detector_method' => 'nullable|in:geoplugin,proxycheck,cloudflare,ipstack,disable',
            'ipstack_api_key'         => 'required_if:country_detector_method,ipstack',
            'proxycheck_api_key'      => 'required_if:country_detector_method,proxycheck',

        ], [
            'api_key.required_if' => 'The :attribute is required',

        ]);
        $data['name'] = $request->country_detector_method;
        if (in_array($request->country_detector_method, ['proxycheck', 'ipstack'])) {
            $key = "{$request->country_detector_method}_api_key";
            $data["{$request->country_detector_method}_api_key"] = $request->$key;
        }

        $general                 = gs();
        $general->country_detector_config = $data;
        $general->save();
        $notify[] = ['success', 'Country Detector settings updated successfully'];
        return back()->withNotify($notify);
    }

    public function systemSetting() {
        $page_title = 'System Settings';
        return Inertia::render('admin/setting/system', [
            'title'    => $page_title,
        ]);
    }

    public function general() {
        $page_title       = 'General Setting';
        $timezones       = timezone_identifiers_list();
        $currentTimezone = array_search(config('app.timezone'), $timezones);
        return view('admin.setting.general', compact('page_title', 'timezones', 'currentTimezone'));
    }

    public function generalUpdate(Request $request) {
        $request->validate([
            'site_name'       => 'required|string|max:40',
            'cur_text'        => 'required|string|max:40',
            'cur_sym'         => 'required|string|max:40',
            'timezone'        => 'required|integer',
            'currency_format' => 'required|in:1,2,3',
            'paginate_number' => 'required|integer',
            'skip_time'       => 'required|integer|max:60',
            'file_server'     => 'required|in:current,custom-ftp,wasabi,digital_ocean',
            'socket_appuri'   => ['required', 'regex:/^(ws|wss):\/\/([a-zA-Z0-9\-]+\.)+[a-zA-Z]{2,}(\/[a-zA-Z0-9\-._~:\/\?#\[\]@!$&\'()*+,;=]*)?$/'],
        ]);

        $timezones = timezone_identifiers_list();
        $timezone  = @$timezones[$request->timezone] ?? 'UTC';

        $general                  = gs();
        $general->site_name       = $request->site_name;
        $general->cur_text        = $request->cur_text;
        $general->cur_sym         = $request->cur_sym;
        $general->paginate_number = $request->paginate_number;
        $general->currency_format = $request->currency_format;
        $general->server          = $request->file_server;
        $general->skip_time       = $request->skip_time;
        $pusherConfiguration      = [
            'app_id'         => $request->app_id,
            'app_key'        => $request->app_key,
            'app_secret_key' => $request->app_secret_key,
            'cluster'        => $request->cluster,
        ];

        $general->pusher_config = $pusherConfiguration;
        $general->socket_appuri = $request->socket_appuri;
        $general->save();

        $timezoneFile = config_path('timezone.php');
        $content      = '<?php $timezone = "' . $timezone . '" ?>';
        file_put_contents($timezoneFile, $content);
        $notify[] = ['success', 'General setting updated successfully'];
        return back()->withNotify($notify);
    }

    public function systemConfiguration() {
        $page_title = 'System Configuration';
        $general   = gs();
        return Inertia::render('admin/setting/configuration', [
            'title'    => $page_title,
            'general'  => $general,
        ]);
    }

    public function systemConfigurationSubmit(Request $request) {
        $general                    = gs();
        $general->ev                = $request->ev ? Status::ENABLE : Status::DISABLE;
        $general->en                = $request->en ? Status::ENABLE : Status::DISABLE;
        $general->sv                = $request->sv ? Status::ENABLE : Status::DISABLE;
        $general->sn                = $request->sn ? Status::ENABLE : Status::DISABLE;
        $general->pn                = $request->pn ? Status::ENABLE : Status::DISABLE;
        $general->force_ssl         = $request->force_ssl ? Status::ENABLE : Status::DISABLE;
        $general->secure_password   = $request->secure_password ? Status::ENABLE : Status::DISABLE;
        $general->registration      = $request->registration ? Status::ENABLE : Status::DISABLE;
        $general->advert            = $request->advert ? Status::ENABLE : Status::DISABLE;
        $general->agree             = $request->agree ? Status::ENABLE : Status::DISABLE;
        $general->multi_language    = $request->multi_language ? Status::ENABLE : Status::DISABLE;
        $general->ad_show_mobile    = $request->ad_show_mobile ? Status::ENABLE : Status::DISABLE;
        $general->device_limit      = $request->device_limit ? Status::ENABLE : Status::DISABLE;
        $general->watch_party       = $request->watch_party ? Status::ENABLE : Status::DISABLE;
        $general->watch_party_users = $request->watch_party_users ? Status::ENABLE : Status::DISABLE;
        $general->in_app_payment    = $request->in_app_payment ? Status::ENABLE : Status::DISABLE;
        $general->control_socket    = $request->control_socket ? Status::ENABLE : Status::DISABLE;
        $general->save();
        $notify[] = ['success', 'System configuration updated successfully'];
        return back()->withNotify($notify);
    }

    public function logoIcon() {
        $page_title = 'Logo & Favicon';
        return view('admin.setting.logo_icon', compact('page_title'));
    }

    public function logoIconUpdate(Request $request) {
        $request->validate([
            'logo'    => ['image', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
            'favicon' => ['image', new FileTypeValidate(['png'])],
        ]);
        $path = getFilePath('logoIcon');
        if ($request->hasFile('logo')) {
            try {
                fileUploader($request->logo, $path, filename: 'logo.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the logo'];
                return back()->withNotify($notify);
            }
        }

        if ($request->hasFile('favicon')) {
            try {
                fileUploader($request->favicon, $path, filename: 'favicon.png');
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload the favicon'];
                return back()->withNotify($notify);
            }
        }
        $notify[] = ['success', 'Logo & favicon updated successfully'];
        return back()->withNotify($notify);
    }


    public function maintenanceMode() {
        $page_title   = 'Maintenance Mode';
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->firstOrFail();
        return view('admin.setting.maintenance', compact('page_title', 'maintenance'));
    }

    public function maintenanceModeSubmit(Request $request) {
        $request->validate([
            'description' => 'required',
            'image'       => ['nullable', new FileTypeValidate(['jpg', 'jpeg', 'png'])],
        ]);
        $general                   = gs();
        $general->maintenance_mode = $request->status ? Status::ENABLE : Status::DISABLE;
        $general->save();

        $maintenance = Frontend::where('data_keys', 'maintenance.data')->firstOrFail();
        $image       = @$maintenance->data_values->image;
        if ($request->hasFile('image')) {
            try {
                $old   = $image;
                $image = fileUploader($request->image, getFilePath('maintenance'), getFileSize('maintenance'), $old);
            } catch (\Exception $exp) {
                $notify[] = ['error', 'Couldn\'t upload your image'];
                return back()->withNotify($notify);
            }
        }

        $maintenance->data_values = [
            'description' => $request->description,
            'image'       => $image,
        ];
        $maintenance->save();

        $notify[] = ['success', 'Maintenance mode updated successfully'];
        return back()->withNotify($notify);
    }

    public function cookie() {
        $page_title = 'GDPR Cookie';
        $cookie    = Frontend::where('data_keys', 'cookie.data')->firstOrFail();
        return Inertia::render('admin/setting/cookie', [
            'title'  => $page_title,
            'cookie' => $cookie,
        ]);
    }

    public function cookieSubmit(Request $request) {
        $request->validate([
            'short_desc'  => 'required|string|max:255',
            'description' => 'required',
        ]);

        $cookie              = Frontend::where('data_keys', 'cookie.data')->firstOrFail();
        $cookie->data_values = [
            'short_desc'  => $request->short_desc,
            'description' => $request->description,
            'status'      => $request->status ? Status::ENABLE : Status::DISABLE,
        ];
        $cookie->save();
        $notify[] = ['success', 'Cookie policy updated successfully'];
        return back()->withNotify($notify);
    }

    public function socialiteCredentials() {
        $page_title = 'Social Login Credentials';
        return view('admin.setting.social_credential', compact('page_title'));
    }

    public function updateSocialiteCredentialStatus($key) {
        $general     = gs();
        $credentials = $general->socialite_credentials;
        try {
            $credentials->$key->status = $credentials->$key->status == Status::ENABLE ? Status::DISABLE : Status::ENABLE;
        } catch (\Throwable $th) {
            abort(404);
        }

        $general->socialite_credentials = $credentials;
        $general->save();

        $notify[] = ['success', 'Status changed successfully'];
        return back()->withNotify($notify);
    }

    public function updateSocialiteCredential(Request $request, $key) {
        $general     = gs();
        $credentials = $general->socialite_credentials;
        try {
            @$credentials->$key->client_id     = $request->client_id;
            @$credentials->$key->client_secret = $request->client_secret;
        } catch (\Throwable $th) {
            abort(404);
        }
        $general->socialite_credentials = $credentials;
        $general->save();

        $notify[] = ['success', ucfirst($key) . ' credential updated successfully'];
        return back()->withNotify($notify);
    }

    public function inAppPurchase() {
        $page_title  = 'In App Purchase Configuration - Google Play Store';
        $data       = null;
        $fileExists = file_exists(getFilePath('appPurchase') . '/google_pay.json');
        return view('admin.setting.in_app_purchase.google', compact('page_title', 'data', 'fileExists'));
    }

    public function inAppPurchaseConfigure(Request $request) {
        $request->validate([
            'file' => ['required', new FileTypeValidate(['json'])],
        ]);

        try {
            fileUploader($request->file, getFilePath('appPurchase'), filename: 'google_pay.json');
        } catch (\Exception $exp) {
            $notify[] = ['error', 'Couldn\'t upload your file'];
            return back()->withNotify($notify);
        }

        $notify[] = ['success', 'Configuration file uploaded successfully'];
        return back()->withNotify($notify);
    }

    public function inAppPurchaseFileDownload() {
        $filePath = getFilePath('appPurchase') . '/google_pay.json';
        if (!file_exists(getFilePath('appPurchase') . '/google_pay.json')) {
            $notify[] = ['success', "File not found"];
            return back()->withNotify($notify);
        }
        return response()->download($filePath);
    }

    public function socketDocumentation() {
        $page_title = 'WebSocket Application Setup';
        return view('admin.setting.socket_documentation', compact('page_title'));
    }
}
