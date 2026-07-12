<!doctype html>
<html lang="{{ config('app.locale') }}" itemscope itemtype="http://schema.org/WebPage">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1.0, user-scalable=no" />
        <title>{{ gs()->siteName(__($page_title ?? '' )) }}</title>
        @include('partials.seo')
        @routes
        @vite('resources/js/app.js')
        @inertiaHead
    </head>

    @php echo load_extension('google-analytics') @endphp
    <body>
        @inertia
        <script src="{{ asset( 'assets/global/js/jquery-3.7.1.min.js') }}"></script>
        
        @if (!Str::startsWith(Route::currentRouteName(), 'admin.'))     
            <script id="sbinit" src="{{ route('home') }}/sc.zuumhost.com/js/main.js"></script>

            @if (Auth::check())
                <script>
                    var SB_WHMCS_ACTIVE_USER = "{{ Auth::user()->id }}";
                    window.appLang = "{{ session('lang', 'en') }}";
                </script>
            @endif
        @endif
    </body>
</html>