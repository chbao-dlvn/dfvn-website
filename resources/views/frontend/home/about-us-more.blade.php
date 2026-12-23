@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-2col.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/about-us.css">
@endsection

@section('js')
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <div>
            <div id="block-breadcrumbs" class="settings-tray-editable block block-system block-system-breadcrumb-block" data-drupal-settingstray="editable">
                <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{$lang}}">{{ __('about_us.breadcrumb_home') }}</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{$lang}}/who-we-are/about-us">{{ __('about_us.breadcrumb_about_us') }}</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div data-history-node-id="307" class="node node--type-about-us node--view-mode-full ds-2col clearfix item">
                            <div class="group-left">
                                <div>
                                    @if(request()->is('*who-we-are/about-us/dai-ichi-life'))
                                    <img src="/dfvn/sites/default/files/styles/large/public/2019-11/Profile%2001.jpg?itok=Xdq7lWnk" width="360" height="480" alt="Profile 01" typeof="foaf:Image">
                                    @elseif(request()->is('*who-we-are/about-us/dai-ichi-life-insurance-company-of-viet-nam'))
                                    <img src="//dfvn.com.vn/sites/default/files/styles/large/public/2019-11/Profile%202.jpg?itok=xPA6N9ae" width="360" height="480" alt="Profile 02" typeof="foaf:Image">
                                    @endif
                                </div>
                            </div>
                            <div class="group-right">
                                @if(request()->is('*who-we-are/about-us/dai-ichi-life'))
                                {!! __('about_us_more.title_profile1') !!}
                                @elseif(request()->is('*who-we-are/about-us/dai-ichi-life-insurance-company-of-viet-nam'))
                                {!! __('about_us_more.title_profile2') !!}
                                @elseif(request()->is('*who-we-are/about-us/dai-ichi-life-viet-nam-fund-management-company'))
                                {!! __('about_us_more.title_profile3') !!}
                                @endif
                                <p class="underline"> </p>
                                @if(request()->is('*who-we-are/about-us/dai-ichi-life'))
                                {!! __('about_us_more.body_profile1') !!}
                                @elseif(request()->is('*who-we-are/about-us/dai-ichi-life-insurance-company-of-viet-nam'))
                                {!! __('about_us_more.body_profile2') !!}
                                @elseif(request()->is('*who-we-are/about-us/dai-ichi-life-viet-nam-fund-management-company'))
                                {!! __('about_us_more.body_profile3') !!}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
