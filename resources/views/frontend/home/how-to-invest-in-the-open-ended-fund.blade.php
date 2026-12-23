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
                <a id="main-content" tabindex="-1"></a>
                <div>
                    <div data-drupal-messages-fallback="" class="hidden"></div>
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div data-history-node-id="374" class="layout layout--twocol">
                                <div class="layout__region layout__region--top">
                                    <div>{{ __('how-to-invest-in-the-open-ended-fund.title') }}</div>
                                </div>
                                <div class="layout__region layout__region--first">
                                    <div>
                                        <h2>
                                            {{ __('how-to-invest-in-the-open-ended-fund.section_title') }}
                                        </h2>
                                    </div>
                                    <div>
                                        <p class="text-align-justify">{{ __('how-to-invest-in-the-open-ended-fund.investment_instructions') }}</p>
                                        <p>&nbsp;</p>
                                        <img alt="{{ __('what-is-open-ended-fund.image_alt') }}" data-entity-type="file" data-entity-uuid="76f57a72-53d7-475f-b420-4c99bc138856" src="{{ __('how-to-invest-in-the-open-ended-fund.image_url') }}" class="align-center">
                                        <p>&nbsp;</p>
                                        <p class="text-align-justify">{{ __('how-to-invest-in-the-open-ended-fund.investment_opportunity') }}</p>
                                        <p class="text-align-justify">{{ __('how-to-invest-in-the-open-ended-fund.sip_guide') }}<a class="learning-to-invest-101" href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/sip-scheme">{{ __('how-to-invest-in-the-open-ended-fund.sip_guide_here') }}</a></p>
                                    </div>
                                    <div><a href="{{$lang}}/who-we-are/contact-us">{{ __('how-to-invest-in-the-open-ended-fund.contact_us') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('layouts/common/learning-to-invest/dfvn-open-ended-fund-basics-menu-left')
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
