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
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/financiabasicsdetail.css">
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
                <div>
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div data-history-node-id="153" class="layout layout--twocol">
                                <div class="layout__region layout__region--top">
                                    <div>{{ __('steps-for-personal-financial-planning.layout_region_top') }}</div>
                                </div>
                                <div class="layout__region layout__region--first">
                                    <div>
                                        <h2>{{ __('steps-for-personal-financial-planning.title') }}</h2>
                                    </div>
                                    <div>
                                        <p style="margin-bottom:8px; text-align:justify">
                                            {{ __('steps-for-personal-financial-planning.introduction') }}
                                        </p>
                                        <img alt="Personal" data-entity-type="file" data-entity-uuid="54b8d89c-fcef-4377-8b67-5f5787c3a77a" src="{{ __('steps-for-personal-financial-planning.image_url') }}" class="align-center">
                                        <p style="margin-bottom:8px; text-align:justify; color:#0070c0">
                                            <b>{!! __('steps-for-personal-financial-planning.step_1_title') !!}</b>
                                        </p>
                                        <ul>
                                            <li style="margin-bottom:8px; text-align:justify">
                                                {{ __('steps-for-personal-financial-planning.step_1_content') }}
                                            </li>
                                        </ul>
                                        <p style="margin-bottom:8px; text-align:justify; color:#0070c0">
                                            <b>{!! __('steps-for-personal-financial-planning.step_2_title') !!}</b>
                                        </p>
                                        <ul>
                                            <li style="margin-bottom:8px; text-align:justify">
                                                {{ __('steps-for-personal-financial-planning.step_2_content_1') }}
                                            </li>
                                            <li style="margin-bottom:8px; text-align:justify">
                                                {{ __('steps-for-personal-financial-planning.step_2_content_2') }}
                                            </li>
                                        </ul>
                                        <p style="margin-bottom:8px; text-align:justify; color:#0070c0">
                                            <b>{!! __('steps-for-personal-financial-planning.step_3_title') !!}</b>
                                        </p>
                                        <ul>
                                            <li class="CxSpMiddle" style="margin-bottom:8px; text-align:justify"><span style="line-height:110%"><span style="tab-stops:list .5in"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:&quot;Roboto&quot;,sans-serif">{{ __('steps-for-personal-financial-planning.step_3_content_1') }}</span></span></span></span></span></li>
                                            <li class="CxSpMiddle" style="margin-bottom:8px; text-align:justify"><span style="line-height:110%"><span style="tab-stops:list .5in"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:&quot;Roboto&quot;,sans-serif">{{ __('steps-for-personal-financial-planning.step_3_content_2') }}</span></span></span></span></span></li>
                                            <li class="CxSpMiddle" style="margin-bottom:8px; text-align:justify"><span style="line-height:110%"><span style="tab-stops:list .5in"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:&quot;Roboto&quot;,sans-serif">{{ __('steps-for-personal-financial-planning.step_3_content_3') }}</span></span></span></span></span></li>
                                        </ul>
                                        <p style="margin-bottom:8px; text-align:justify; color:#0070c0">
                                            <b>{!! __('steps-for-personal-financial-planning.step_4_title') !!}</b>
                                        </p>
                                        <ul>
                                            <li class="CxSpMiddle" style="margin-bottom:8px; text-align:justify"><span style="line-height:110%"><span style="tab-stops:list .5in"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:&quot;Roboto&quot;,sans-serif">{{ __('steps-for-personal-financial-planning.step_4_content') }}</span></span></span></span></span></li>
                                        </ul>
                                        <p style="margin-bottom:8px; text-align:justify; color:#0070c0">
                                            <b>{!! __('steps-for-personal-financial-planning.step_5_title') !!}</b>
                                        </p>
                                        <ul>
                                            <li class="CxSpMiddle" style="margin-bottom:8px; text-align:justify"><span style="line-height:110%"><span style="tab-stops:list .5in"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:&quot;Roboto&quot;,sans-serif">{{ __('steps-for-personal-financial-planning.step_5_content') }}</span></span></span></span></span></li>
                                        </ul>
                                        <p style="margin-bottom:8px; text-align:justify; color:#0070c0">
                                            <b>{!! __('steps-for-personal-financial-planning.step_6_title') !!}</b>
                                        </p>
                                        <ul>
                                            <li class="CxSpMiddle" style="margin-bottom:8px; text-align:justify"><span style="line-height:110%"><span style="tab-stops:list .5in"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:&quot;Roboto&quot;,sans-serif">{{ __('steps-for-personal-financial-planning.step_6_content_1') }}</span></span></span></span></span></li>
                                            <li class="CxSpMiddle" style="margin-bottom:8px; text-align:justify"><span style="line-height:110%"><span style="tab-stops:list .5in"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:&quot;Roboto&quot;,sans-serif">{{ __('steps-for-personal-financial-planning.step_6_content_2') }}</span></span></span></span></span></li>
                                        </ul>
                                    </div>
                                    <div>
                                        <div>{{ __('steps-for-personal-financial-planning.financial_video') }}</div>
                                        <div>
                                            <iframe width="854" height="480" frameborder="0" allowfullscreen="allowfullscreen" src="https://www.youtube.com/embed/DGha3qLE9d0?autoplay=1&amp;start=0"></iframe>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{$lang}}/who-we-are/contact-us">{{ __('steps-for-personal-financial-planning.contact_us') }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('layouts/common/learning-to-invest/dfvn-financial-basics-menu-left')
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
