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
                            <div data-history-node-id="378" class="layout layout--twocol">
                                <div class="layout__region layout__region--top">
                                    <div>{{ __('the-magic-of-compound-interest.top_region') }}</div>
                                </div>
                                <div class="layout__region layout__region--first">
                                    <div>
                                        <h2>{{ __('the-magic-of-compound-interest.first_region_header') }}</h2>
                                    </div>
                                    <div>
                                        <img alt="compound" data-entity-type="file" data-entity-uuid="79659649-0d13-4a94-b097-f3c8c032d24a" src="{{ __('the-magic-of-compound-interest.first_image_url') }}" class="align-center">
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#8a7864">{{ __('the-magic-of-compound-interest.what_is_compound_interest') }}</span></strong></p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.warren_buffett_quote') }}</p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.compound_interest_definition') }}</p>
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#8a7864">{{ __('the-magic-of-compound-interest.power_of_compound_interest') }}</span></strong></p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.warren_buffett_wealth') }}</p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.investment_with_disciplines') }}</p>
                                        <p class="text-align-justify">{!! __('the-magic-of-compound-interest.investment_example') !!}</p>
                                        <table align="center" class="table-responsive-invest" style="width: 325px; border-collapse: collapse; border: 1pt solid windowtext; margin-left: auto; margin-right: auto;" width="576">
                                            <tbody>
                                                <tr style="height:.25in">
                                                    <td rowspan="2" style="border:solid windowtext 1.0pt; background:#92d050; width:67.5pt; padding:0in 5.4pt 0in 5.4pt; height:.25in" width="90">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;">
                                                            <span style="font-size:11pt">
                                                                <span style="line-height:115%">
                                                                    <span style="font-family:Roboto,sans-serif">
                                                                        <b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">{{ __('the-magic-of-compound-interest.investment-results-title') }}</span></span></b>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                    <td colspan="5" nowrap="nowrap" style="border:solid windowtext 1.0pt; background:#92d050; width:364.5pt; border-left:none; padding:0in 5.4pt 0in 5.4pt; height:.25in" width="486">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;">
                                                            <span style="font-size:11pt">
                                                                <span style="line-height:115%">
                                                                    <span style="font-family:Roboto,sans-serif">
                                                                        <b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">{{ __('the-magic-of-compound-interest.investment-results-description') }}</span></span></b>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr style="height:.25in">
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#92d050; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:.25in" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;">
                                                            <span style="font-size:11pt">
                                                                <span style="line-height:115%">
                                                                    <span style="font-family:Roboto,sans-serif">
                                                                        <b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">{{ __('the-magic-of-compound-interest.five_years') }}</span></span></b>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#92d050; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:.25in" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;">
                                                            <span style="font-size:11pt">
                                                                <span style="line-height:115%">
                                                                    <span style="font-family:Roboto,sans-serif">
                                                                        <b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">{{ __('the-magic-of-compound-interest.ten_years') }}</span></span></b>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#92d050; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:.25in" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;">
                                                            <span style="font-size:11pt">
                                                                <span style="line-height:115%">
                                                                    <span style="font-family:Roboto,sans-serif">
                                                                        <b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">{{ __('the-magic-of-compound-interest.fifteen_years') }}</span></span></b>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#92d050; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:.25in" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;">
                                                            <span style="font-size:11pt">
                                                                <span style="line-height:115%">
                                                                    <span style="font-family:Roboto,sans-serif">
                                                                        <b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">{{ __('the-magic-of-compound-interest.twenty_years') }}</span></span></b>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#92d050; width:76.5pt; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:.25in" width="102">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;">
                                                            <span style="font-size:11pt">
                                                                <span style="line-height:115%">
                                                                    <span style="font-family:Roboto,sans-serif">
                                                                        <b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">{{ __('the-magic-of-compound-interest.thirty_years') }}</span></span></b>
                                                                    </span>
                                                                </span>
                                                            </span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                <tr style="height:24.95pt">
                                                    <td nowrap="nowrap" style="border:solid windowtext 1.0pt; width:67.5pt; border-top:none; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="90">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">8%</span></span></b></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">73</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">183</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">346</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">589</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:76.5pt; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="102">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">1,490</span></span></span></span></span></p>
                                                    </td>
                                                </tr>
                                                <tr style="height:24.95pt">
                                                    <td nowrap="nowrap" style="border:solid windowtext 1.0pt; background:#f2f2f2; width:67.5pt; border-top:none; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="90">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">10%</span></span></b></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">77</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">205</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">414</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">759</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:76.5pt; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="102">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">2,260</span></span></span></span></span></p>
                                                    </td>
                                                </tr>
                                                <tr style="height:24.95pt">
                                                    <td nowrap="nowrap" style="border:solid windowtext 1.0pt; width:67.5pt; border-top:none; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="90">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">12%</span></span></b></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">82</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">230</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">500</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">989</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; width:76.5pt; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="102">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">3,495</span></span></span></span></span></p>
                                                    </td>
                                                </tr>
                                                <tr style="height:24.95pt">
                                                    <td nowrap="nowrap" style="border:solid windowtext 1.0pt; background:#f2f2f2; width:67.5pt; border-top:none; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="90">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><b><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">15%</span></span></b></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">89</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">275</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">669</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:1.0in; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="96">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">1,497</span></span></span></span></span></p>
                                                    </td>
                                                    <td nowrap="nowrap" style="border-bottom:solid windowtext 1.0pt; background:#f2f2f2; width:76.5pt; border-top:none; border-left:none; border-right:solid windowtext 1.0pt; padding:0in 5.4pt 0in 5.4pt; height:24.95pt" width="102">
                                                        <p class="text-align-justify" style="margin-bottom: 13px;"><span style="font-size:11pt"><span style="line-height:115%"><span style="font-family:Roboto,sans-serif"><span style="font-family:&quot;Roboto&quot;,serif"><span style="color:black">6,923</span></span></span></span></span></p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <p class="text-align-justify"><span style="color:red"><em>{{ __('the-magic-of-compound-interest.note') }}</em></span></p>
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#8a7864">{{ __('the-magic-of-compound-interest.section_3_title') }}</span></strong></p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.section_3_text') }}</p>
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#0070c0">{{ __('the-magic-of-compound-interest.investment_early_title') }}</span></strong></p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.investment_early_text') }}</p>
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#0070c0">{{ __('the-magic-of-compound-interest.investment_discipline_title') }}</span></strong></p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.investment_discipline_text') }}</p>
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#0070c0">{{ __('the-magic-of-compound-interest.automation_title') }}</span></strong></p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.automation_text') }}</p>
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#0070c0">{{ __('the-magic-of-compound-interest.risk_acceptance_title') }}</span></strong></p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.risk_acceptance_text') }}</p>
                                        <p class="text-align-justify">{{ __('the-magic-of-compound-interest.investment_example_text') }}</p>
                                        <p class="text-align-justify">&nbsp;</p>
                                        <p class="text-align-justify"><strong><span style="color:#8a7864">{{ __('the-magic-of-compound-interest.section_4_title') }}</span></strong></p>
                                        <img alt="{{ __('the-magic-of-compound-interest.investment_image_alt') }}" data-entity-type="file" data-entity-uuid="6460d862-9f27-4e56-8542-334462fb3cb5" src="{{ __('the-magic-of-compound-interest.investment_image_url') }}" class="align-center">
                                        <p>&nbsp;</p>
                                    </div>
                                    <div><a href="{{$lang}}/who-we-are/contact-us">{{ __('the-magic-of-compound-interest.contact_us') }}</a></div>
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
