@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/openended.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/financiabasics.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.column.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.grid.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.ratio.css" />
<link rel="stylesheet" media="all" href="/dfvn/modules/blazy/css/components/blazy.loading.css" />
@endsection

@section('js')
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-financial.jpg?itok=tLPnYHJf',
 'imgAlt' => __('financial-basics.image_alt'),
 'bannerTitle' =>  __('financial-basics.banner_title'),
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
                                        <div class="main-financial-basics">
                                            <div class="views-element-container block block-views block-views-blockfinancial-basics-block-1">
                                                <h2>{{ __('financial-basics.title') }}</h2>
                                                <div class="financial-basics">
                                                    <div class="js-view-dom-id-8aa637764a2eae60494ee2e166317417c40ffe48630299b82bbd2cd7db51f23f">
                                                        <ul class="blazy blazy--grid block-column block-count-6 medium-block-column-2 large-block-column-3" data-blazy="" id="blazy-views-financial-basics-block-1-1">
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-financial-basics-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2020-03/bien%20co2.jpg" width="281" height="179" alt="financial06" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/events-and-the-stock-market">{{ __('financial-basics.first_item_title') }}</a>
                                                                    </span>
                                                                </div>
                                                                <div class="views-field views-field-field-financial-basis-body">
                                                                    <div class="field-content">
                                                                        <p>{{ __('financial-basics.first_item_body') }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/events-and-the-stock-market" >{{ __('financial-basics.first_item_read_more') }}</a>
                                                                    </span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-financial-basics-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/financial01_2.jpg" width="491" height="333" alt="financial01" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/the-magic-of-compound-interest" >{{ __('financial-basics.second_item_title') }}</a>
                                                                    </span>
                                                                </div>
                                                                <div class="views-field views-field-field-financial-basis-body">
                                                                    <div class="field-content">
                                                                        <p>{{ __('financial-basics.second_item_body') }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/the-magic-of-compound-interest" >{{ __('financial-basics.second_item_read_more') }}</a>
                                                                    </span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-financial-basics-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/financial04_0.jpg" width="491" height="334" alt="financial04" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/steps-for-personal-financial-planning" >{{ __('financial-basics.third_item_title') }}</a>
                                                                    </span>
                                                                </div>
                                                                <div class="views-field views-field-field-financial-basis-body">
                                                                    <div class="field-content">
                                                                        <p>{{ __('financial-basics.third_item_body') }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/steps-for-personal-financial-planning" >{{ __('financial-basics.third_item_read_more') }}</a>
                                                                    </span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-financial-basics-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/financial02_2.jpg" width="491" height="333" alt="financial02" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/tools-to-implement-personal-financial-planning-from-DFVN" >{{ __('financial-basics.fourth_item_title') }}</a>
                                                                    </span>
                                                                </div>
                                                                <div class="views-field views-field-field-financial-basis-body">
                                                                    <div class="field-content">
                                                                        <p>{{ __('financial-basics.fourth_item_body') }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/tools-to-implement-personal-financial-planning-from-DFVN" >{{ __('financial-basics.fourth_item_read_more') }}</a>
                                                                    </span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-financial-basics-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/financial03_0.jpg" width="491" height="332" alt="financial03" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/why-personal-financial-planning" >{{ __('financial-basics.fifth_item_title') }}</a>
                                                                    </span>
                                                                </div>
                                                                <div class="views-field views-field-field-financial-basis-body">
                                                                    <div class="field-content">
                                                                        <p>{{ __('financial-basics.fifth_item_body') }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/why-personal-financial-planning" >{{ __('financial-basics.fifth_item_read_more') }}</a>
                                                                    </span>
                                                                </div>
                                                            </li>
                                                            <li class="grid">
                                                                <div class="views-field views-field-field-financial-basics-image">
                                                                    <div class="field-content">
                                                                        <img src="/dfvn/sites/default/files/2019-11/open-ended03_2.jpg" width="492" height="333" alt="financial05" typeof="foaf:Image">
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-title">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/what-is-persional-financial-plan" >{{ __('financial-basics.sixth_item_title') }}</a>
                                                                    </span>
                                                                </div>
                                                                <div class="views-field views-field-field-financial-basis-body">
                                                                    <div class="field-content">
                                                                        <p>{{ __('financial-basics.sixth_item_body') }}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="views-field views-field-view-node">
                                                                    <span class="field-content">
                                                                        <a href="{{$lang}}/learning-to-invest/financial-basics/what-is-persional-financial-plan" >{{ __('financial-basics.sixth_item_read_more') }}</a>
                                                                    </span>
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
