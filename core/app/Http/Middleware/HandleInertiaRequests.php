<?php

namespace App\Http\Middleware;

use App\Models\Frontend;
use App\Models\Page;
use App\Models\ServiceCategory;
use App\Models\ShoppingCart;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'site_name' => config('app.name'),

            'turnstile' => [
                'site_key' => config('services.turnstile.site_key'),
            ],

            'gs' => fn () => [
                'cur_sym'         => gs('cur_sym'),
                'cur_text'        => gs('cur_text'),
                'currency_format' => gs('currency_format'),
                'site_name'       => gs('site_name'),
                'socialite_credentials' => [
                    'slack'    => gs('socialite_credentials')->slack->status,
                    'github'   => gs('socialite_credentials')->github->status,
                    'google'   => gs('socialite_credentials')->google->status,
                    'facebook' => gs('socialite_credentials')->facebook->status,
                    'linkedin' => gs('socialite_credentials')->linkedin->status,
                ],
            ],

            'auth.admin' => fn() => Auth::guard('admin')->user()?->only('id','username','email','image'),
            'auth.user' => fn() => Auth::user()?->only('id','username','email','fullname'),

            'auth.permissions' => fn () => (
                Auth::guard('admin')->check() && Auth::guard('admin')->id() === 1 ? ['*']  : (Auth::guard('admin')->user()?->role ? Cache::get(Auth::guard('admin')->user()->role->name . '_permission', []) : [])
            ),

            'cart_count' => ShoppingCart::where('user_id', @auth()->user()->id ?? session()->get('random_id'))->count(),

            'service_categories'=> ServiceCategory::active()->get(['id', 'name', 'slug']),
            'blogs' => Frontend::where('data_keys', 'blog.element')->orderBy('id', 'DESC')->paginate(getPaginate()),
            'pages' => Page::where('is_default', 0)->get(),

            'policies' => @getContent('policy_pages.element', orderById:true),

            'cookie' => Frontend::where('data_keys','cookie.data')->first(),
            'accept' => Cookie::get('gdpr_cookie'),

            'session' => function () {
                return [
                    'reference' => Session::get('reference'),
                    'notify'    => Session::get('notify'),
                    'login_url' => Session::get('login_url'),
                ];
            },
        ];
    }
}
