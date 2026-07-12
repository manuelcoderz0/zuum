<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use App\Models\DeviceToken;
use App\Models\ShoppingCart;
use App\Models\UserDevice;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class LoginController extends Controller {

    protected $username;

    public function __construct() {
        $this->username = $this->findUsername();
    }


    public function showLoginForm() {
        $page_title = "Login";

        return Inertia::render('user/auth/login', [
            'title' => $page_title
        ]);
    }

    public function login(Request $request) {

        $this->validateLogin($request);

        // Attempt to log the user in
        if (Auth::guard('web')->attempt(
            [$this->username() => $request->input($this->username()), 'password' => $request->password],$request->filled('remember')
        )) {
            $random_id = session()->pull('random_id'); // gets and deletes in one line
            ShoppingCart::where('user_id', $random_id)->update(['user_id' => auth()->id()]);
            return $this->authenticated($request, Auth::user());
        }


        return back()->withErrors([
            'username' => 'Login failed. Check your credentials.',
        ])->withInput($request->only('username'));
    }


    public function findUsername() {
        $login = request()->input('username');

        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        request()->merge([$fieldType => $login]);
        return $fieldType;
    }


    public function username() {
        return $this->username;
    }

    protected function validateLogin($request) {

        $validator = Validator::make($request->all(), [
            $this->username() => 'required|string',
            'password'        => 'required|string',
            'captcha'         => 'sometimes|required',
        ]);
        if ($validator->fails()) {
            $validator->validate();
        }
    }


    protected function guard()
    {
        return Auth::guard('web');
    }

    public function logout() {
        $this->guard()->logout();
        request()->session()->invalidate();

        $notify[] = ['success', 'You have been logged out.'];
        return to_route('user.login')->withNotify($notify);
    }



    public function authenticated(Request $request, $user) {
        $ip = getRealIP();

        $exist     = UserLogin::where('user_ip', $ip)->first();
        $userLogin = new UserLogin();
        if ($exist) {
            $userLogin->longitude    = $exist->longitude;
            $userLogin->latitude     = $exist->latitude;
            $userLogin->city         = $exist->city;
            $userLogin->country_code = $exist->country_code;
            $userLogin->country      = $exist->country;
        } else {
            $info                    = json_decode(json_encode(getIpInfo()), true);
            $userLogin->longitude    = @implode(',', $info['long']);
            $userLogin->latitude     = @implode(',', $info['lat']);
            $userLogin->city         = @implode(',', $info['city']);
            $userLogin->country_code = @implode(',', $info['code']);
            $userLogin->country      = @implode(',', $info['country']);
        }

        $userAgent          = osBrowser();
        $userLogin->user_id = $user->id;
        $userLogin->user_ip = $ip;

        $userLogin->browser = @$userAgent['browser'];
        $userLogin->os      = @$userAgent['os_platform'];
        $userLogin->save();

        return redirect()->intended(route('user.home'));
    }

}
