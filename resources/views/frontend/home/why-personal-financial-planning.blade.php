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
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div data-history-node-id="152" class="layout layout--twocol">
                            <div class="layout__region layout__region--top">
                                <div>{{ __('why-personal-financial-planning.header_financial_basics') }}</div>
                            </div>
                            <div class="layout__region layout__region--first">
                                <div>
                                    <h2>
                                        {{ __('why-personal-financial-planning.title_why_financial_planning') }}
                                    </h2>
                                </div>
                                <div>
                                    <p>{{ __('why-personal-financial-planning.paragraph_financial_goals') }}</p>
                                    <table align="left" border="1" cellpadding="5" cellspacing="1">
                                        <tbody style="font-size: 16px; vertical-align: top;">
                                            <tr>
                                                <td style="width: 281px;">{{ __('why-personal-financial-planning.benefit_overview') }}</td>
                                                <td style="width: 295px;">{{ __('why-personal-financial-planning.benefit_emergency_plan') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="width: 281px;">{{ __('why-personal-financial-planning.benefit_investment_strategy') }}</td>
                                                <td style="width: 295px;">{{ __('why-personal-financial-planning.benefit_decision_making') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="width: 281px;">{{ __('why-personal-financial-planning.benefit_allocation') }}</td>
                                                <td style="width: 295px;">{{ __('why-personal-financial-planning.benefit_habits') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="width: 281px;">{{ __('why-personal-financial-planning.benefit_savings') }}</td>
                                                <td style="width: 295px;">{{ __('why-personal-financial-planning.benefit_safety') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div>
                                    <div>Financial_video</div>
                                    <div>
                                        <iframe width="854" height="480" frameborder="0" allowfullscreen="allowfullscreen" src="https://www.youtube.com/embed/XJuxfs4G5x4?autoplay=1&amp;start=0"></iframe>
                                    </div>
                                </div>
                                <div><a href="{{$lang}}/who-we-are/contact-us">{{ __('why-personal-financial-planning.contact_us') }}</a></div>
                            </div>
                        </div>
                    </div>
                </div>
                @include('layouts/common/learning-to-invest/dfvn-financial-basics-menu-left')
            </section>
        </main>
    </div>
</div>
@endsection
