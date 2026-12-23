<!doctype html>
<html lang="{{ htmlLang() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ appName() }} | Login</title>
    @vite([
    'resources/backend/app.css',
    'resources/backend/login.js',
    ])
    <link rel="shortcut icon" href="{{ Vite::asset('resources/backend/images/logo/favicon.ico') }}" type="image/x-icon">
</head>

<body>
<div id="auth">
    <div class="row h-100">
        <div class="col-lg-5 col-12">
            @yield('content')
        </div>
        <div class="col-lg-7 d-none d-lg-block">
            <div id="auth-right">
            </div>
        </div>
    </div>
</div>
</body>
</body>
</html>
