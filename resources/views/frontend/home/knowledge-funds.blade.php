@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/openended.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.column.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.grid.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.ratio.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.loading.css" />
@endsection

@section('js')
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-openfund.jpg?itok=hVANUTnQ',
 'imgAlt' => __('knowledge-funds.image_alt_text'),
 'bannerTitle' =>  __('knowledge-funds.title'),
 'class_banner' => 'content',
 'class_banner_body' => 'banner-manageaccount',
])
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
                                        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                        <div class="main-openended-basics">
                                            <div class="views-element-container block block-views block-views-blockopen-ended-fund-basics-block-1">
                                                <h2>{{ __('knowledge-funds.content_title') }}</h2>
                                                <div class="openended-basics">
                                                    <div class="js-view-dom-id-a83ac1ce972fda2f325e9283b2130fcdbd365bc4d759266e8a453f5beb258304">
                                                        <ul class="blazy blazy--grid block-column block-count-5 medium-block-column-2 large-block-column-3" data-blazy="" id="blazy-views-open-ended-fund-basics-block-1-1">
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-open-ended-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/open-ended01_0.jpg" width="491" height="333" alt="open-ended01" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/what-is-open-ended-fund" >{{ __('knowledge-funds.fund_1_title') }}</a></span>
                                                                </div>
                                                                <div class="views-field views-field-field-open-ended-title">
                                                                    <div class="field-content">{{ __('knowledge-funds.fund_1_description') }}</div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/what-is-open-ended-fund" >{{ __('knowledge-funds.fund_1_link') }}</a></span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-open-ended-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/open-ended02_0.jpg" width="491" height="333" alt="open-ended02" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/what-is-benefits-of-open-ended-fund" >{{ __('knowledge-funds.fund_2_title') }}</a></span>
                                                                </div>
                                                                <div class="views-field views-field-field-open-ended-title">
                                                                    <div class="field-content">{{ __('knowledge-funds.fund_2_description') }}</div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/what-is-benefits-of-open-ended-fund" >{{ __('knowledge-funds.fund_2_link') }}</a></span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-open-ended-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/open-ended03_0.jpg" width="492" height="333" alt="open-ended03" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/who-is-the-open-ended-fund-suitable-for" >{{ __('knowledge-funds.fund_3_title') }}</a></span>
                                                                </div>
                                                                <div class="views-field views-field-field-open-ended-title">
                                                                    <div class="field-content">{{ __('knowledge-funds.fund_3_description') }}</div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/who-is-the-open-ended-fund-suitable-for" >{{ __('knowledge-funds.fund_3_link') }}</a></span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-open-ended-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/financial01_0.jpg" width="491" height="333" alt="open-ended03" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/how-is-a-potentinal-open-ended-fund-growth" >{{ __('knowledge-funds.fund_4_title') }}</a></span>
                                                                </div>
                                                                <div class="views-field views-field-field-open-ended-title">
                                                                    <div class="field-content">{{ __('knowledge-funds.fund_4_description') }}</div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/how-is-a-potentinal-open-ended-fund-growth" >{{ __('knowledge-funds.fund_4_link') }}</a></span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-open-ended-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/financial02_0.jpg" width="491" height="333" alt="open-ended05" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/how-to-invest-in-the-open-ended-fund" >{{ __('knowledge-funds.fund_5_title') }}</a></span>
                                                                </div>
                                                                <div class="views-field views-field-field-open-ended-title">
                                                                    <div class="field-content">{{ __('knowledge-funds.fund_5_description') }}</div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content"><a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/how-to-invest-in-the-open-ended-fund" >{{ __('knowledge-funds.fund_5_link') }}</a></span>
                                                                </div>
                                                            </li>
                                                        </ul>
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
