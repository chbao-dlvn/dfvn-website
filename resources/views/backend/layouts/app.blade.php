<!doctype html>
<html lang="{{ htmlLang() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ appName() }} | @yield('title')</title>
    @vite([
    'resources/backend/app.css',
    'resources/backend/app.js',
    ])

    @include('backend.layouts.partials.tinymce')
    <link rel="shortcut icon" href="{{ Vite::asset('resources/backend/images/logo/favicon.ico') }}" type="image/x-icon">
</head>
<body>
<div id="app">
    @include('backend.layouts.partials.sidebar')
    <div id="main">

        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>
{{--        <div class="page-heading">--}}
{{--            <h3>@yield('title')</h3>--}}
{{--        </div>--}}
        <div class="page-content">
            @yield('content')
        </div>

        <footer>
            <div class="footer clearfix mb-0 text-muted">
                <div class="float-start">
                    <p>{{date('Y')}} &copy; Backend</p>
                </div>
                <div class="float-end">
                    <p><span class="text-danger"><i class="bi bi-heart"></i></span> by <a
                                href="https://starseed.fr/">Starseed</a></p>
                </div>
            </div>
        </footer>
    </div>
</div>
@include('backend.components.modal.single')
<script src="/dfvn/core/assets/vendor/jquery/jquery.min.js"></script>
@yield('js')
</body>

</html>
