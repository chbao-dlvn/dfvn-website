@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/about-us.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/our-value.css">

<style>
    .about-pyramid .our-value-button-list ul {
        width: 100%;
        text-align: center;
        padding: 60px 0 70px;
    }

    @media only screen and (min-width: 1100px) {
        .about-pyramid .our-value-button-list ul {
            width: 100%;
            text-align: center;
            padding: unset !important;
        }
    }

    .about-pyramid .our-value-button-list ul li {
        list-style: none;
        display: inline-block;
        margin-left: 50px;
        color: #393939;
        font-size: 17px;
        font-weight: 700;
        cursor: pointer;
        padding: 5px 10px;
    }

    .about-pyramid .our-value-button-list ul {
        width: 100%;
        text-align: center;
        padding: 60px 0 70px;
    }

    @media only screen and (min-width: 1100px) {
        .about-pyramid .our-value-button-list ul {
            width: 100%;
            text-align: center;
            padding: unset !important;
        }
    }

    .about-pyramid .our-value-button-list ul li.active a {
        color: white;
    }

    @media only screen and (min-width: 1100px) {
        .about-pyramid .our-value-button-list ul li a {
            list-style: none;
            display: inline-block;
            color: #393939;
            font-size: 17px;
            font-weight: 700;
            cursor: pointer;
            padding: 5px 10px;
        }
    }

    .about-pyramid .our-value-button-list ul li a {
        margin-left: 0px;
    }

    .about-pyramid .our-value-button-list ul li {
        list-style: none;
        display: inline-block;
        margin-left: 50px;
        color: #393939;
        font-size: 17px;
        font-weight: 700;
        cursor: pointer;
        padding: 5px 10px;
    }

    .about-pyramid .our-value-button-list ul {
        width: 100%;
        text-align: center;
        padding: 60px 0 70px;
    }

    @media only screen and (min-width: 1100px) {
        .about-pyramid .our-value-button-list ul {
            width: 100%;
            text-align: center;
            padding: unset !important;
        }
    }

    .our-value-hidden {
        display: none;
    }

    .our-value-show {
        display: inherit;
    }

    .block-views-blockabout-us-pyramid--block-1 .views-row-mission:nth-child(1) .views-field-body .field-content .model div {
        position: absolute;
        top: 15%;
        left: 22%;
        transform: translate(-30%, -30%);
        text-align: left;
    }

    .block-views-blockabout-us-pyramid--block-1 .views-row-mission:nth-child(2) .views-field-body .field-content .model div {
        position: absolute;
        top: 30%;
        left: 70%;
        transform: translate(-30%, -30%);
        text-align: right;
    }

    .block-views-blockabout-us-pyramid--block-1 .views-row-mission:nth-child(3) .views-field-body .field-content .model div {
        position: absolute;
        top: 39%;
        left: 11%;
        transform: translate(-30%, -30%);
        text-align: left;
    }

    .block-views-blockabout-us-pyramid--block-1 .views-row-mission:nth-child(4) .views-field-body .field-content .model div {
        position: absolute;
        top: 63%;
        left: 73%;
        transform: translate(-30%, -30%);
        text-align: right;
    }
</style>
@endsection

@section('js')
<script>
    (function($) {
        $(document).ready(function() {
            $('.our-value-tabs li').first().addClass('active');
            $('.views-row-mission').first().addClass('active').removeClass('our-value-hidden');
            $('.our-value-tabs li').click(function() {
                var listTabs = $('.our-value-tabs li').each(function(index, element) {
                    $(element).removeClass('active');
                });
                $(this).addClass('active');
                $('.our-value-tab-content .views-row-mission').each(function(index, element) {
                    $(element).addClass('our-value-hidden');
                    $(element).removeClass('our-value-show');
                });
                var missionId = $(this).data("missionId");
                $('#' + missionId).removeClass('our-value-hidden');
                $('#' + missionId).addClass('our-value-show');
            });

        });
    })(jQuery);
</script>
@endsection

@section('content')
<div id="block-ourvaluebanner" class="settings-tray-editable block block-block-content block-block-contentc7f6940b-a834-4703-b0ac-d579a1b32063" data-drupal-settingstray="editable">
    <div class="content">
        <div class="long-banner">
            <div>
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-11/Our%20value.png?itok=i402cbhh" width="1920" height="897" alt="Our value" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('our-value.banner_title') }}</h1>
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
                                                        <a href="{{$lang}}">{{ __('our-value.breadcrumb_home') }}</a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/who-we-are/about-us">{{ __('our-value.breadcrumb_about_us') }}</a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/who-we-are/our-value">{{ __('our-value.breadcrumb_our_value') }}</a>
                                                    </li>
                                                </ol>
                                            </nav>
                                        </div>
                                        <div class="block block-quicktabs block-quicktabs-blockabout-us-mission about-pyramid">
                                            <div class="content our-value-button-list">
                                                @if (!empty($aboutUsMissions))
                                                <ul class="quicktabs-tabs our-value-tabs">
                                                    @foreach ($aboutUsMissions as $aboutUsMission)
                                                    <li data-mission-id="our-value_mission-{{$aboutUsMission->id}}">
                                                        <a>{{$aboutUsMission->title_button}}</a>
                                                    </li>
                                                    @endforeach
                                                </ul>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="views-element-container block block-views block-views-blockabout-us-pyramid--block-1">
                                            @if (!empty($aboutUsMissions))
                                            <div class="content">
                                                <div class="our-value-tab-content">
                                                    @foreach ($aboutUsMissions as $aboutUsMission)
                                                    <div class="views-row-mission our-value-hidden" id='our-value_mission-{{$aboutUsMission->id}}'>
                                                        <div class="views-field views-field-body">
                                                            <div class="field-content">
                                                                <div class="about-pyramid">
                                                                    <div class="content button-list">
                                                                    </div>
                                                                </div>
                                                                <div class="model float-ease-out">
                                                                    <img src="{{ json_decode($aboutUsMission->field_image_pyramid_center_uri, true)[0] ?? '' }}" width="{{$aboutUsMission->field_image_pyramid_center_width}}" height="{{$aboutUsMission->field_image_pyramid_center_height}}" alt="{{$aboutUsMission->field_image_pyramid_center_alt}}" typeof="Image">
                                                                    <div>
                                                                        {!!$aboutUsMission->field_sub_title_pyramid!!}
                                                                        <img src="{{ json_decode($aboutUsMission->field_image_pyramid_uri, true)[0] ?? '' }}" width="{{$aboutUsMission->field_image_pyramid_width}}" height="{{$aboutUsMission->field_image_pyramid_height}}" alt="{{$aboutUsMission->field_image_pyramid_alt}}" typeof="Image">
                                                                    </div>
                                                                </div>
                                                                <div class="aboutus-item">
                                                                    <h2>{!!$aboutUsMission->title!!}</h2>
                                                                    {!!$aboutUsMission->body!!}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                    <a href="{{$lang}}/who-we-are/our-people-and-leadership">{{ __('our-value.leadership_team') }}</a>
                                                </div>
                                            </div>
                                            @endif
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
