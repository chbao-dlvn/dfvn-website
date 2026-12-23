@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/careers.css">
<link rel="stylesheet" media="all" href="/dfvn/core/assets/vendor/jquery.ui/themes/base/core.css" />
<link rel="stylesheet" media="all" href="/dfvn/core/assets/vendor/jquery.ui/themes/base/accordion.css" />
<link rel="stylesheet" media="all" href="/dfvn/core/assets/vendor/jquery.ui/themes/base/theme.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.column.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.grid.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.ratio.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.loading.css" />

<style type="text/css">
    .ui-state-default {
        border: 1px solid #c5c5c5 !important;
    }
</style>

@endsection
@section('js')
<script type="application/json" data-drupal-selector="drupal-settings-json">
    {
        "path": {
            "baseUrl": "\/",
            "scriptPath": null,
            "pathPrefix": "vi\/",
            "currentPath": "who-we-are\/careers",
            "currentPathIsAdmin": false,
            "isFront": false,
            "currentLanguage": "vi"
        },
        "pluralDelimiter": "\u0003",
        "ajaxPageState": {
            "libraries": "ajax_loader\/ajax_loader.throbber,blazy\/column,blazy\/grid,blazy\/load,blazy\/ratio,core\/html5shiv,core\/jquery.ui.effects.core,dfvn\/fonts,dfvn\/global-scripts,dfvn\/global-styling,floating_menu\/floating-menu,google_analytics\/google_analytics,layout_discovery\/onecol,system\/base,views\/views.module,views_accordion\/views_accordion.accordion",
            "theme": "dfvn",
            "theme_token": null
        },
        "ajaxTrustedUrl": [],
        "ajaxLoader": {
            "markup": "\u003Cdiv class=\u0022ajax-throbber sk-circle\u0022\u003E\n              \u003Cdiv class=\u0022sk-circle1 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle2 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle3 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle4 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle5 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle6 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle7 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle8 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle9 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle10 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle11 sk-child\u0022\u003E\u003C\/div\u003E\n              \u003Cdiv class=\u0022sk-circle12 sk-child\u0022\u003E\u003C\/div\u003E\n            \u003C\/div\u003E",
            "hideAjaxMessage": false,
            "alwaysFullscreen": true,
            "throbberPosition": "body"
        },
        "google_analytics": {
            "trackOutbound": true,
            "trackMailto": true,
            "trackDownload": true,
            "trackDownloadExtensions": "7z|aac|arc|arj|asf|asx|avi|bin|csv|doc(x|m)?|dot(x|m)?|exe|flv|gif|gz|gzip|hqx|jar|jpe?g|js|mp(2|3|4|e?g)|mov(ie)?|msi|msp|pdf|phps|png|ppt(x|m)?|pot(x|m)?|pps(x|m)?|ppam|sld(x|m)?|thmx|qtm?|ra(m|r)?|sea|sit|tar|tgz|torrent|txt|wav|wma|wmv|wpd|xls(x|m|b)?|xlt(x|m)|xlam|xml|z|zip"
        },
        "views_accordion": {
            "453ca0d7100954671d9266d5f8ca0951ea008788e202244537706f72f0665084": {
                "usegroupheader": false,
                "collapsible": 1,
                "rowstartopen": 0,
                "animated": "easeInBack",
                "duration": "100",
                "heightStyle": "auto",
                "event": "click",
                "useHeaderIcons": 1,
                "iconHeader": "ui-icon-plus",
                "iconActiveHeader": "ui-icon-minusthick",
                "display": ".js-view-dom-id-453ca0d7100954671d9266d5f8ca0951ea008788e202244537706f72f0665084",
                "header": ".js-views-accordion-header-453ca0d7100954671d9266d5f8ca0951ea008788e202244537706f72f0665084"
            }
        },
        "blazy": {
            "loadInvisible": false,
            "offset": 100,
            "saveViewportOffsetDelay": 50,
            "validateDelay": 25
        },
        "blazyIo": {
            "enabled": false,
            "disconnect": false,
            "rootMargin": "0px",
            "threshold": [0]
        },
        "user": {
            "uid": 0,
            "permissionsHash": "09cc02e7ee31803e395e5c0528034584cdf75e938c5ca1624eb18f52caad8dae"
        }
    }
</script>
<script src="/dfvn/core/assets/vendor/domready/ready.min.js?v=1.0.8"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/data-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/disable-selection-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/form-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/labels-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/jquery-1-7-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/scroll-parent-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/tabbable-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/unique-id-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/version-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/focusable-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/ie-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/keycode-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/plugin-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/safe-active-element-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/safe-blur-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/widget-min.js?v=1.12.1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/effect-min.js?v=1.12.1"></script>
<script src="/dfvn/modules/blazy/js/dblazy.js?rjw6w1"></script>
<script src="/dfvn/modules/blazy/js/bio.js?rjw6w1"></script>
<script src="/dfvn/modules/blazy/js/bio.media.js?rjw6w1"></script>
<script src="/dfvn/modules/blazy/js/blazy.load.js?rjw6w1"></script>
<script src="/dfvn/core/assets/vendor/jquery.ui/ui/widgets/accordion-min.js?v=1.12.1"></script>
<script src="/dfvn/modules/views_accordion/views-accordion.js?rjw6w1"></script>

<script src="/dfvn/core/assets/vendor/jquery/jquery.min.js?v=3.4.1"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Bắt sự kiện click vào tiêu đề
        $(".views-accordion-header").click(function() {
            // Tìm phần tử nội dung tương ứng
            var content = $(this).next(".ui-accordion-content");
            var icon = $(this).find('.ui-accordion-header-icon'); // Tìm icon trong cùng phần tử tiêu đề
            
            // Kiểm tra nếu nội dung đang mở hay đóng
            if (content.is(":visible")) {
                // Nếu nội dung đang mở, thu lại và thay đổi icon
                content.slideUp();
                icon.removeClass('ui-icon-minusthick').addClass('ui-icon-plus');
            } else {
                // Nếu nội dung đang đóng, xổ ra và thay đổi icon
                content.slideDown();
                icon.removeClass('ui-icon-plus').addClass('ui-icon-minusthick');
            }
        });
    });
</script>

@endsection
@section('content')
<!-- File: resources/views/careers.blade.php -->
<div id="block-careersbanneren" class="block block-block-content block-block-contentbce69251-e29f-4e46-ab4b-40fa972772c7">
    <div class="content">
        <div class="long-banner">
            <div> 
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-careers_1.jpg?itok=7rnEDfmQ" width="1920" height="897" alt="{{ __('careers.banner_image_alt') }}" typeof="foaf:Image" />
            </div>
        </div>
        <div>
            <div class="banner-careers">
                <h1>{{ __('careers.banner_title') }}</h1>
            </div>
        </div>
    </div>
</div>
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        <div class="block block-system block-system-breadcrumb-block">
                                            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}">{{ __('careers.home') }}</a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/who-we-are/about-us">{{ __('careers.who_we_are_about_us') }}</a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/who-we-are/careers">{{ __('careers.who_we_are_careers') }}</a>
                                                    </li>
                                                </ol>
                                            </nav>
                                        </div>
                                        <div class="block block-block-content block-block-contenta3e96ed9-39e0-419f-99e1-70b31285708f">
                                            <div class="content">
                                                <section class="block-content block-content--type-home-section-header block-content--view-mode-full ds-1col clearfix">
                                                    <div>
                                                        <h1>{{ __('careers.header_title') }}</h1>
                                                    </div>
                                                </section>
                                            </div>
                                        </div>
                                        <div class="views-element-container block block-views block-views-blockcareers-why-working-dfvn-block-1">
                                            <div class="careers">
                                                <div class="js-view-dom-id-24f49b803da4b7beb2039e16c9494a5eaa62aaadb23baa6ecffa2afebb317fe8">
                                                    <ul class="blazy blazy--grid block-column block-count-3 medium-block-column-2 large-block-column-3" data-blazy="" id="blazy-views-careers-why-working-dfvn-block-1-1">
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image">
                                                                <div class="field-content">
                                                                    <img src="/dfvn/sites/default/files/2019-08/careers-01.jpg" width="936" height="667" alt="Personal Development" typeof="foaf:Image">
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <div class="gradient">
                                                                        <p class="career-title"><a href="{{$lang}}/who-we-are/careers/personal-development">{{ __('careers.personal_development_title') }}</a></p>
                                                                        <p><span>{{ __('careers.personal_development_description') }}</span></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image">
                                                                <div class="field-content">
                                                                    <img src="/dfvn/sites/default/files/2019-08/careers-02.jpg" width="1174" height="661" alt="Good Benefits" typeof="foaf:Image">
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <div class="gradient">
                                                                        <p class="career-title"><a href="{{$lang}}/who-we-are/careers/good-benefits">{{ __('careers.benefits_title') }}</a></p>
                                                                        <p><span>{!! __('careers.benefits_description') !!}</span></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li class="grid">
                                                            <div class="views-field views-field-field-image">
                                                                <div class="field-content">
                                                                    <img src="/dfvn/sites/default/files/2019-08/careers-03.jpg" width="968" height="667" alt="Teamwork" typeof="foaf:Image">
                                                                </div>
                                                            </div>
                                                            <div class="views-field views-field-body">
                                                                <div class="field-content">
                                                                    <div class="gradient">
                                                                        <p class="career-title"><a href="{{$lang}}/who-we-are/careers/teamwork">{{ __('careers.teamwork_title') }}</a></p>
                                                                        <p><span>{{ __('careers.teamwork_description') }}</span></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ul>
                                                    <div class="col-md-12 text-center">
                                                        <div class="btn-contact-careers">
                                                            <a href="{{$lang}}/who-we-are/contact-us">{{ __('careers.contact_us_button') }}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="block block-block-content block-block-contentde08d0fc-7eed-417d-a042-67da0206a337">
                                            <div class="content">
                                                <section class="block-content block-content--type-home-section-header block-content--view-mode-full ds-1col clearfix">
                                                    <div>
                                                        <h1>{{ __('careers.title') }}</h1>
                                                    </div>
                                                </section>
                                            </div>
                                        </div>
                                        <div class="views-element-container block block-views block-views-blockcareers-open-vacancies-en-block-1">
                                            <div class="content">
                                                <div class="js-view-dom-id-453ca0d7100954671d9266d5f8ca0951ea008788e202244537706f72f0665084 ui-accordion ui-widget ui-helper-reset" role="tablist">
                                                    <div class="col-md-12 views-row">
                                                        <div class="col-md-12 views-row">
                                                            <div class="views-field views-field-nothing views-accordion-header js-views-accordion-header-453ca0d7100954671d9266d5f8ca0951ea008788e202244537706f72f0665084 ui-accordion-header ui-corner-top ui-state-default ui-accordion-icons ui-accordion-header-active ui-state-active" role="tab" id="ui-id-1" aria-controls="ui-id-2" aria-selected="true" aria-expanded="true" tabindex="0"><span class="ui-accordion-header-icon ui-icon ui-icon-minusthick"></span>
                                                                <p class="careers-title">{{ __('careers.talent_title') }}</p>
                                                                <div class="div-careers-deadline">
                                                                    <p class="careers-deadline">{{ __('careers.deadline') }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content ui-accordion-content-active" id="ui-id-2" aria-labelledby="ui-id-1" role="tabpanel" aria-hidden="false" style="height: 173.578px;">
                                                                <p class="text-align-justify">{!! __('careers.job_description_1') !!}</p>
                                                                <p class="text-align-justify">{{ __('careers.job_description_2') }}</p>
                                                                <table border="1" cellpadding="1" cellspacing="1" style="width: auto;">
                                                                    <tbody>
                                                                        <tr>
                                                                            <td class="text-align-center"><a href="{{$lang}}/investor-relations/investment-consulting"><span><span><span><span>{{ __('careers.cv_submission') }}</span></span></span></span></a></td>
                                                                        </tr>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
