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
                        <div data-history-node-id="283" class="layout layout--twocol">
                            <div class="layout__region layout__region--top">
                                <div>{{ __('who-is-the-open-ended-fund-suitable-for.open_ended_fund_basics') }}</div>
                            </div>
                            <div class="layout__region layout__region--first">
                                <div>
                                    <h2>
                                        {{ __('who-is-the-open-ended-fund-suitable-for.title') }}
                                    </h2>
                                </div>
                                <div>
                                    <p class="text-align-justify">
                                        <strong>&nbsp;· </strong>{{ __('who-is-the-open-ended-fund-suitable-for.point1') }}<br>
                                        <strong>&nbsp;· </strong>{{ __('who-is-the-open-ended-fund-suitable-for.point2') }}<br>
                                        <strong>&nbsp;· </strong>{{ __('who-is-the-open-ended-fund-suitable-for.point3') }}<br>
                                        <strong>&nbsp;· </strong>{{ __('who-is-the-open-ended-fund-suitable-for.point4') }}
                                    </p>
                                </div>
                                <div><a href="{{$lang}}/who-we-are/contact-us">{{ __('who-is-the-open-ended-fund-suitable-for.contact_us') }}</a></div>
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
