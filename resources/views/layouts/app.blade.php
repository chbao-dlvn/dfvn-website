<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>

        @if(env('APP_ENV') == 'production')
            <!-- Google Tag Manager -->
            <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
                    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
                    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
                })(window,document,'script','dataLayer','GTM-P39QVTT');</script>
            <!-- End Google Tag Manager -->
            <!-- Hotjar Tracking Code for https://beta.dai-ichi-life.com.vn/ -->
            <script>
                (function(h,o,t,j,a,r){
                    h.hj=h.hj||function(){(h.hj.q=h.hj.q||[]).push(arguments)};
                    h._hjSettings={hjid:3633176,hjsv:6};
                    a=o.getElementsByTagName('head')[0];
                    r=o.createElement('script');r.async=1;
                    r.src=t+h._hjSettings.hjid+j+h._hjSettings.hjsv;
                    a.appendChild(r);
                })(window,document,'https://static.hotjar.com/c/hotjar-','.js?sv=');
            </script>
        @endif

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Daiichi VN')</title>
        <meta name="description" content="@yield('description','Daiichi VN')">
        <meta name="keywords" content="@yield('keyword','Daiichi VN')">
        <meta name="url" content="{{ url()->current() }}">
        <meta name="image" content="@yield('image',env('APP_URL').'/storage/photos/1/place-holder.jpg')">
        <link rel="canonical" href="{{ url()->current() }}">
        @if(getSetting('global_robot',['value'=>0]) ==0)
            <meta name="robots" content="none">{{--lên real đổi lại all--}}
        @else
            <meta name="robots" content="all">
        @endif
        <meta name="author" content="Daiichi Life Vietnam">
        <meta name="publisher" content="Daiichi Life">
        <meta name="lang" content="{{ str_replace('_', '-', app()->getLocale()) }}">

        <meta property="og:title" content="@yield('title', 'Daiichi VN')" />
        <meta property="og:description" content="@yield('description','Daiichi VN')" />
        <meta property="og:keywords" content="@yield('keyword','Daiichi VN')" />
        <meta property="og:url" content="{{ url()->current() }}" />
        <meta property="og:image" content="@yield('image',env('APP_URL').'/storage/photos/1/place-holder.jpg')" />
        <meta property="og:site_name" content="@yield('title', 'Daiichi VN')" />
        <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
        <meta property="og:type" content="article" />

        <meta name="twitter:title" content="@yield('title', 'Daiichi VN')">
        <meta name="twitter:description" content="@yield('description','Daiichi VN')">
        <meta name="twitter:keywords" content="@yield('keyword','Daiichi VN')">
        <meta name="twitter:image" content="@yield('image','DaiichiVN')">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:site" content="@Daiichi Life Vietnam">
        <meta name="twitter:creator" content="@Daiichi Life Vietnam">
        <link rel="shortcut icon" href="{{ Vite::asset('resources/frontend/images/logo/favicon.ico') }}" type="image/x-icon">
        <link rel="shortcut icon" href="" type="image/png">

        @vite([
        'resources/frontend/sass/style.scss',

        "resources/frontend/sass/page/partials/_menu.scss",
        "resources/frontend/sass/page/partials/_footer.scss",
        'resources/frontend/sass/page/partials/_support_setting-form.scss',
        'resources/frontend/sass/page/search.scss',
        'resources/frontend/sass/page/partials/_search.scss',
        ])

        @yield('styles')
        @stack('styles')

        @vite([
        'resources/frontend/app.js',
        'resources/frontend/js/main-script.js',
        'resources/backend/js/filemanager.js',
        'resources/frontend/js/lazy-loading.js',
        'resources/frontend/js/dark-mode.js'
        ])

    <style>
        {!!   getSetting('global_css',['value' => ''])!!}
    </style>

    <script>
        {!!   getSetting('global_script_head',['value' => ''])!!}
    </script>

    </head>
    <body class="bg-color-1">
    @if(env('APP_ENV') == 'production')
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-P39QVTT"
                          height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    @endif

    <script>
        {!!   getSetting('global_script_body',['value' => ''])!!}
    </script>

    <div id="app">
        @include('layouts/common/main-menu')
        <main>
            @yield('content')

        </main>
        @include('layouts/common/footer')
    </div>

    @include('layouts.common.search-advance')
    @include('layouts/common/cookies')
    @stack('scripts')

    <div id="formData" data-action="{{route("api.setting.layout")}}"></div>
    @if(!isAdmin())
        <style>
            .phpdebugbar{
                display: none;
            }
        </style>
    @endif

    </body>

    <div class="modal fade" id="modalVideo" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">

                </div>
            </div>
        </div>
    </div>
</html>


