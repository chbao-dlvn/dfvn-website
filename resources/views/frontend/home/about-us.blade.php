@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/about-us.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/vendor/owl.carousel.min.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/vendor/owl.theme.default.min.css">
    <link rel="stylesheet" media="all" href="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.carousel.css">
    <link rel="stylesheet" media="all" href="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.theme.css">
    <link rel="stylesheet" media="all" href="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.transitions.css">

    <style>
       .views-field-body .field-content p {
             margin-bottom: 0rem;
        }
    </style>
@endsection

@section('js')
<script src="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.carousel.js?v=1.0"></script>
<script src="/dfvn/modules/owlcarousel/js/owlcarousel.js?v=1.0"></script>
<script src="/dfvn/themes/dfvn/js/news.js?v=1.0"></script>
@endsection

@section('content')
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
                                                        <a href="{{$lang}}/">{{ __('about_us.breadcrumb_home') }}</a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/who-we-are/about-us">{{ __('about_us.breadcrumb_about_us') }}</a>
                                                    </li>
                                                </ol>
                                            </nav>
                                        </div>
                                        <div class="block block-block-content">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        <h3>{{ __('about_us.title') }}</h3>
                                                        <div id="gtx-trans" style="position: absolute; left: -32px; top: 35.2813px;">
                                                            <div class="gtx-trans-icon"> </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="views-element-container block block-views block-views-blockabout-us-profile-block-1">
                                            <div class="content">
                                                <div data-settings="{&quot;grouping&quot;:[],&quot;row_class&quot;:&quot;&quot;,&quot;default_row_class&quot;:true,&quot;uses_fields&quot;:false,&quot;items&quot;:1,&quot;itemsDesktop&quot;:[1199,1],&quot;itemsDesktopSmall&quot;:[979,1],&quot;itemsTablet&quot;:[768,1],&quot;itemsMobile&quot;:[479,1],&quot;singleItem&quot;:false,&quot;itemsScaleUp&quot;:false,&quot;slideSpeed&quot;:200,&quot;paginationSpeed&quot;:800,&quot;rewindSpeed&quot;:1000,&quot;autoPlay&quot;:true,&quot;stopOnHover&quot;:false,&quot;navigation&quot;:false,&quot;navigationText&quot;:[&quot;prev&quot;,&quot;next&quot;],&quot;prevText&quot;:&quot;prev&quot;,&quot;nextText&quot;:&quot;next&quot;,&quot;rewindNav&quot;:true,&quot;scrollPerPage&quot;:true,&quot;pagination&quot;:true,&quot;paginationNumbers&quot;:false,&quot;responsive&quot;:true,&quot;responsiveRefreshRate&quot;:200,&quot;mouseDrag&quot;:true,&quot;touchDrag&quot;:true,&quot;transitionStyle&quot;:&quot;fade&quot;}" class="owl-slider-wrapper owl-carousel">
                                                    <div>
                                                        <div class="views-field views-field-field-image">
                                                            <div class="field-content">
                                                                <img src="/dfvn/sites/default/files/styles/why_working_375_x_500_/public/2019-11/Profile%2001_0.jpg?itok=qBkNu0vh" width="375" height="500" alt="{{ __('about_us.image_alt_1') }}" typeof="foaf:Image" />
                                                            </div>
                                                        </div>
                                                        <div class="views-field views-field-field-subtitle">
                                                            <div class="field-content content subtitle">{{ __('about_us.subtitle_1') }}</div>
                                                        </div>
                                                        <div class="views-field views-field-field-title">
                                                            {!! __('about_us.title_1') !!}
                                                        </div>
                                                        <div class="views-field views-field-body">
                                                            {!! __('about_us.body_1') !!}
                                                        </div>
                                                        <div class="views-field views-field-view-node">
                                                            <span class="field-content"><a href="{{$lang}}/who-we-are/about-us/dai-ichi-life" >{{ __('about_us.learn_more_link') }}</a></span>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="views-field views-field-field-image">
                                                            <div class="field-content">
                                                                <img src="/dfvn/sites/default/files/dfvn_building.png" width="375" height="500" alt="{{ __('about_us.image_alt_2') }}" typeof="foaf:Image" />
                                                            </div>
                                                        </div>
                                                        <div class="views-field views-field-field-subtitle">
                                                            <div class="field-content content subtitle">{{ __('about_us.subtitle_2') }}</div>
                                                        </div>
                                                        <div class="views-field views-field-field-title">
                                                            {!! __('about_us.title_2') !!}
                                                        </div>
                                                        <div class="views-field views-field-body">
                                                            {!! __('about_us.body_2') !!}
                                                        </div>
                                                        <div class="views-field views-field-view-node">
                                                            <span class="field-content">
                                                                <a href="{{$lang}}/who-we-are/about-us/dai-ichi-life-insurance-company-of-viet-nam">{{ __('about_us.learn_more_link') }}</a>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="views-field views-field-field-image">
                                                            <div class="field-content">
                                                                <img src="/dfvn/sites/default/files/dfvn_slide_3.png" width="375" height="500" alt="{{ __('about_us.image_alt_2') }}" typeof="foaf:Image" />
                                                            </div>
                                                        </div>
                                                        <div class="views-field views-field-field-subtitle">
                                                            <div class="field-content content subtitle">{{ __('about_us.subtitle_3') }}</div>
                                                        </div>
                                                        <div class="views-field views-field-field-title">
                                                            {!! __('about_us.title_3') !!}
                                                        </div>
                                                        <div class="views-field views-field-body">
                                                            {!! __('about_us.body_3') !!}
                                                        </div>
                                                        <div class="views-field views-field-view-node">
                                                            <span class="field-content">
                                                                <a href="{{$lang}}/who-we-are/about-us/dai-ichi-life-viet-nam-fund-management-company">{{ __('about_us.learn_more_link') }}</a>
                                                            </span>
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
