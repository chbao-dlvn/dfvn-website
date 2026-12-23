@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
@endsection

@section('js')
@endsection

@section('content')
<div class="banner-caf-performance">
    <div class="banner banner-performance">
        <div class="long-banner">
            <div>
                <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-08/bannermanage.png?itok=OnUClDLD" width="1920" height="897" alt="{{ __('trading-guide-caf.image.alt') }}" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('trading-guide-caf.banner_title') }}</h1>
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
                        <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                            <div class="group-header">
                                <div class="block-region-header">
                                    <div class="block block-system block-system-breadcrumb-block">
                                        <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}">{{ __('trading-guide-caf.breadcrumb_home') }} </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('trading-guide-caf.breadcrumb_investment_solutions') }} </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('trading-guide-caf.breadcrumb_fund_management') }} </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('trading-guide-caf.breadcrumb_dfvn_caf') }} </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment">{{ __('trading-guide-caf.breadcrumb_investor_guide') }} </a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/trading-guide">{{ __('trading-guide-caf.breadcrumb_trading_guide') }} </a>
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                            <div class="group-left memberfund">
                                <div class="block-region-left">
                                    <nav role="navigation" aria-labelledby="-menu" class="block block-menu navigation menu--fund-management">
                                        <div class="fundmanagement">
                                            <ul class="clearfix">
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview" title="{{ __('trading-guide-caf.overview') }}">{{ __('trading-guide-caf.overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-performance" title="{{ __('trading-guide-caf.fund_performance') }}">{{ __('trading-guide-caf.fund_performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('trading-guide-caf.investor_guide') }}">{{ __('trading-guide-caf.investor_guide') }}</a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('trading-guide-caf.account_opening') }}">{{ __('trading-guide-caf.account_opening') }}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/trading-guide" title="{{ __('trading-guide-caf.trading_guide') }}" class="is-active">{{ __('trading-guide-caf.trading_guide') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/sip-scheme" title="{{ __('trading-guide-caf.fund_sip_scheme') }}">{{ __('trading-guide-caf.fund_sip_scheme') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-documents" title="{{ __('trading-guide-caf.fund_documents') }}">{{ __('trading-guide-caf.fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-reports" title="{{ __('trading-guide-caf.fund_reports') }}">{{ __('trading-guide-caf.fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-content73de388c-1979-4761-b180-7d64069fc944">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3>{{ __('trading-guide-caf.title') }}</h3>
                                                    </div>
                                                    <p><b><span style="color:#8a7864">{{ __('trading-guide-caf.transaction_1') }}</span></b></p>
                                                    <img alt="{{ __('trading-guide-caf.ccq_image_alt') }}" data-entity-type="file" data-entity-uuid="49350b0a-cd98-44d0-a58c-3c47770bcb65" height="236" src="/dfvn/sites/default/files/inline-images/Annotation%202019-10-21%20173420_0.png" width="693" class="align-center">
                                                    <p>&nbsp; &nbsp; <span style="color:#8a7864">{{ __('trading-guide-caf.consultation_1') }}</span></p>
                                                    <p>{{ __('trading-guide-caf.consultation_text') }}</p>
                                                    <p>&nbsp; &nbsp; <span style="color:#8a7864">{{ __('trading-guide-caf.account_1') }}</span></p>
                                                    <p>{{ __('trading-guide-caf.account_text') }}</p>
                                                    <p>&nbsp; &nbsp; <span style="color:#8a7864">{{ __('trading-guide-caf.transfer_1') }}</span></p>
                                                    <p>{!! __('trading-guide-caf.transfer_text') !!}</p>
                                                    <p>{{ __('trading-guide-caf.deposit_text') }}</p>
                                                    <table align="left" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr style="background-color: rgb(214, 227, 188); font-size: 16px;">
                                                                <td>&nbsp;·&nbsp;{{ __('trading-guide-caf.account_name') }}<br>
                                                                    &nbsp;·&nbsp;{{ __('trading-guide-caf.account_number') }}<br>
                                                                    &nbsp;·&nbsp;{{ __('trading-guide-caf.bank_name') }}<br>
                                                                    &nbsp;·&nbsp;{{ __('trading-guide-caf.transfer_content') }}<br>
                                                                </td>
                                                                <td>: {{ __('trading-guide-caf.fund_name') }}<br>
                                                                    : {{ __('trading-guide-caf.dfvn_guideline') }}<br>
                                                                    : {{ __('trading-guide-caf.bank_info') }}<br>
                                                                    : {{ __('trading-guide-caf.account_info') }}<br>
                                                                    &nbsp;&nbsp;{{ __('trading-guide-caf.example_account') }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p><u><strong>{{ __('trading-guide-caf.note_title') }}</strong></u></p>
                                                    <p><strong>&nbsp;· </strong>{{ __('trading-guide-caf.minimum_amount') }}<br><strong>&nbsp;· </strong>{{ __('trading-guide-caf.valid_purchase_order') }}</p>
                                                    <p><strong>&nbsp;· </strong>{{ __('trading-guide-caf.payment_received_time') }}</p>
                                                    <p>&nbsp;</p>
                                                    <p>&nbsp; &nbsp; <span style="color:#8a7864">{{ __('trading-guide-caf.section_1_4_title') }}</span></p>
                                                    <p>{{ __('trading-guide-caf.purchase_order_instructions') }}</p>
                                                    <img alt="{{ __('trading-guide-caf.ccq_image_alt') }}" data-entity-type="file" data-entity-uuid="42441499-7bfc-45e8-93eb-773eb4c232a2" src="/dfvn/sites/default/files/inline-images/Annotation%202019-10-21%20180941.png" class="align-center">
                                                    <p>{{ __('trading-guide-caf.ccq_quantity_instructions') }}</p>
                                                    <p>{{ __('trading-guide-caf.invalid_purchase_order') }}&nbsp;</p>
                                                    <table border="0" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr style="background-color: rgb(214, 227, 188); font-size: 16px;">
                                                                <td>
                                                                    <p>&nbsp;.&nbsp; {{ __('trading-guide-caf.note1') }}</p>
                                                                    <p>&nbsp;.&nbsp; {{ __('trading-guide-caf.note2') }}</p>
                                                                    <p>&nbsp;.&nbsp; {{ __('trading-guide-caf.note3') }}</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>&nbsp; &nbsp; <span style="color:#8a7864">{{ __('trading-guide-caf.section_1_title') }}</span></p>
                                                    <p>{{ __('trading-guide-caf.section_1_content_1') }}</p>
                                                    <p>{{ __('trading-guide-caf.section_1_content_2') }}</p>
                                                    <p>&nbsp;</p>
                                                    <p><b><span style="color:#8a7864">{{ __('trading-guide-caf.section_2_title') }}</span></b></p>
                                                    <p><span style="color:#8a7864">&nbsp; &nbsp; {{ __('trading-guide-caf.section_2_subtitle_1') }}</span></p>
                                                    {!! __('trading-guide-caf.section_2_content') !!}
                                                    <table border="0" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr style="background-color: rgb(214, 227, 188); font-size: 16px;">
                                                                <td>
                                                                    <p style="text-align: center;">
                                                                        <strong>{!! __('trading-guide-caf.payment_formula') !!}</strong>
                                                                    </p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>&nbsp; &nbsp; <span style="color:#8a7864">{{ __('trading-guide-caf.sell_title') }}</span></p>
                                                    <p>{{ __('trading-guide-caf.payment_deadline') }}</p>
                                                    <p>{{ __('trading-guide-caf.partial_sell_notice') }}</p>
                                                    <ul>
                                                        <li>{!! __('trading-guide-caf.sell_case_1') !!}</li>
                                                        <li>{{ __('trading-guide-caf.sell_case_2') }}</li>
                                                        <li>{{ __('trading-guide-caf.sell_case_3') }}</li>
                                                    </ul>
                                                    <p>{{ __('trading-guide-caf.partial_sell_allocation') }}</p>
                                                    <p style="margin-bottom:13px"><b><span style="color:#8a7864">{{ __('trading-guide-caf.conversion_title') }}</span></b></p>
                                                    <p><span style="color:#8a7864">&nbsp; &nbsp; {{ __('trading-guide-caf.conversion_order') }}</span></p>
                                                    <p>{!! __('trading-guide-caf.conversion_instruction') !!}</p>
                                                    <p>{{ __('trading-guide-caf.minimum_conversion') }}</p>
                                                    <p>{{ __('trading-guide-caf.decimal_conversion') }}</p>
                                                    <p><span style="color:#8a7864">&nbsp; &nbsp; {{ __('trading-guide-caf.confirmation') }}</span></p>
                                                    <p>{{ __('trading-guide-caf.confirmation_notice') }}</p>
                                                    <p>&nbsp; &nbsp; <span style="color:#8a7864">{{ __('trading-guide-caf.cancellation') }}</span></p>
                                                    <p>{{ __('trading-guide-caf.cancellation_permission') }}</p>
                                                    <p>{{ __('trading-guide-caf.refund_policy') }}</p>
                                                    <table align="left" border="1" cellpadding="1" cellspacing="1">
                                                        <tbody>
                                                            <tr style="background-color: rgb(214, 227, 188); font-size: 16px;">
                                                                <td>
                                                                    <p><strong><u>{{ __('trading-guide-caf.note_title') }}</u></strong></p>
                                                                    <p>{{ __('trading-guide-caf.note_content') }}</p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p>&nbsp;</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="group-footer">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
