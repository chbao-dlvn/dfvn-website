
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="google" content="notranslate">
    <title>{!!$page->seo_title ?? $page->name ?? 'Daiichi Việt Nam'!!}</title>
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
    <style>
      body{
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        -o-user-select: none;
        user-select: none;
      }
    </style>
    <script language="JavaScript">
    window.onload = function() {
      const isFirefox = navigator.userAgent.toLowerCase().includes('firefox');
      document.addEventListener("contextmenu", function(e) {
        e.preventDefault();
      }, false);

      document.addEventListener("keydown", function(e) {
        //document.onkeydown = function(e) {
        // "I" key
        if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
          disabledEvent(e);
        }
        // "J" key
        if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
          disabledEvent(e);
        }
        // "S" key + macOS
        if (e.keyCode == 83 && (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)) {
          disabledEvent(e);
        }
        // "U" key
        if (e.ctrlKey && e.keyCode == 85) {
          disabledEvent(e);
        }
        // "Shift + F5" key
        if (isFirefox && e.shiftKey && e.keyCode == 116) {
          disabledEvent(e);
        }
        // "F12" key
        if (event.keyCode == 123) {
          disabledEvent(e);
        }
      }, false);

      function disabledEvent(e) {
        if (e.stopPropagation) {
          e.stopPropagation();
        } else if (window.event) {
          window.event.cancelBubble = true;
        }
        e.preventDefault();
        return false;
      }
    };
    </script>
      
  </head>
  <body>
    <iframe frameborder="0" width="100%" height="100%" src="/pdfjs/web/viewer.html?file={!! $page->thumbnail_product??'' !!}"></iframe>
  </body>
</html>
