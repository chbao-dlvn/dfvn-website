@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')  

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/core/modules/layout_discovery/layouts/twocol/twocol.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/main-content.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/investment-consulting.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/learningtoinvestdetail.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/openendeddetail.css">
@endsection

@section('js')
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div data-history-node-id="281" class="layout layout--twocol">
                            <div class="layout__region layout__region--top">
                                <div>{{ __('what-is-open-ended-fund.section_title') }}</div>
                            </div>
                            <div class="layout__region layout__region--first">
                                <div>
                                    <h2>{{ __('what-is-open-ended-fund.heading') }}</h2>
                                </div>
                                <div>
                                    <p class="text-align-justify">{{ __('what-is-open-ended-fund.description') }}</p>
                                    <p>&nbsp;</p>
                                    <img alt="{{ __('what-is-open-ended-fund.image_alt') }}" src="{{ __('what-is-open-ended-fund.image_url') }}" class="align-center">
                                    <p class="text-align-justify"><strong>{{ __('what-is-open-ended-fund.characteristics_title') }}</strong></p>
                                    <p class="text-align-justify"><strong>· </strong>{{ __('what-is-open-ended-fund.characteristic_1') }}</p>
                                    <p class="text-align-justify"><strong>· </strong>{{ __('what-is-open-ended-fund.characteristic_2') }}</p>
                                    <p class="text-align-justify"><strong>{{ __('what-is-open-ended-fund.types_title') }}</strong></p>
                                    <p class="text-align-justify">{{ __('what-is-open-ended-fund.types_description') }}</p>
                                </div>
                                <div><a href="{{$lang}}/who-we-are/contact-us">{{ __('what-is-open-ended-fund.contact_us') }}</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('layouts/common/learning-to-invest/dfvn-open-ended-fund-basics-menu-left')
            </section>
        </main>
    </div>
</div>
@endsection
