@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/riskassessment.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/savinggoals.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/open-ended-fund-interest-calculator.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/investmentvalue.css">
@endsection

@section('js')
<script src="/dfvn/modules/calculator/js/investment-value.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/autonum_min.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/Chart.min.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/chartjs-plugin-datalabels.min.js?v=8.7.10"></script>
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-tool-calculator.jpg?itok=7JVZiKDx',
 'imgAlt' => __('investment-value.image_alt'),
 'bannerTitle' =>  __('investment-value.banner_title'),
])

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="toc-investvalue invest-content">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-content102e6859-7b87-4325-8e9d-07476ea70314">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        <div class="row">
                                                            <div class="col-xl-12">
                                                                <h3>{{ __('investment-value.content_title') }}</h3>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content07d57c5e-c96f-4795-ad6b-37de5406310b">
                                            <div class="content">
                                                <div>
                                                    <div class="range-slider">
                                                        <div class="item">
                                                            <p>{{ __('investment-value.initial_investment_amount') }}</p>
                                                            <div class="form-range">
                                                                <input type="range"
                                                                    id="Invest_Slider_initialInvestmentAmount"
                                                                    min="{{ __('investment-value.min_initial_investment_amount') }}"
                                                                    max="{{ __('investment-value.max_initial_investment_amount') }}"
                                                                    value="{{ __('investment-value.value_initial_investment_amount') }}">
                                                            </div>
                                                            <div class="form-input">
                                                                <input type="text"
                                                                    id="Invest_Input_initialInvestmentAmount"
                                                                    data-symbol="VNĐ"
                                                                    data-thousands=","
                                                                    data-decimal="."
                                                                    min="{{ __('investment-value.min_initial_investment_amount') }}"
                                                                    max="{{ __('investment-value.max_initial_investment_amount') }}"
                                                                    value="{{ __('investment-value.value_initial_investment_amount') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="item">
                                                            <p>{{ __('investment-value.monthly_investment_amount') }}</p>
                                                            <div class="form-range">
                                                                <input type="range"
                                                                    id="Invest_Slider_monthlyInvestmentAmount"
                                                                    min="{{ __('investment-value.min_monthly_investment_amount') }}"
                                                                    max="{{ __('investment-value.max_monthly_investment_amount') }}"
                                                                    value="{{ __('investment-value.value_monthly_investment_amount') }}">
                                                            </div>
                                                            <div class="form-input">
                                                                <input type="text"
                                                                    id="Invest_Input_monthlyInvestmentAmount"
                                                                    data-symbol="VNĐ"
                                                                    data-thousands=","
                                                                    data-decimal="."
                                                                    min="{{ __('investment-value.min_monthly_investment_amount') }}"
                                                                    max="{{ __('investment-value.max_monthly_investment_amount') }}"
                                                                    value="{{ __('investment-value.value_monthly_investment_amount') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="item">
                                                            <p>{{ __('investment-value.annual_profit_rate') }}</p>
                                                            <div class="form-range">
                                                                <input type="range"
                                                                    id="Invest_Slider_annualProfitRate"
                                                                    min="{{ __('investment-value.min_annual_profit_rate') }}"
                                                                    max="{{ __('investment-value.max_annual_profit_rate') }}"
                                                                    value="{{ __('investment-value.value_annual_profit_rate') }}">
                                                            </div>
                                                            <div class="form-input">
                                                                <input type="text"
                                                                    id="Invest_Input_annualProfitRate"
                                                                    data-symbol="%"
                                                                    data-thousands=","
                                                                    data-decimal="."
                                                                    min="{{ __('investment-value.min_annual_profit_rate') }}"
                                                                    max="{{ __('investment-value.max_annual_profit_rate') }}"
                                                                    value="{{ __('investment-value.value_annual_profit_rate') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="item">
                                                            <p>{{ __('investment-value.investment_period') }}</p>
                                                            <div class="form-range">
                                                                <input type="range"
                                                                    id="Invest_Slider_investmentPeriod"
                                                                    min="{{ __('investment-value.min_investment_period') }}"
                                                                    max="{{ __('investment-value.max_investment_period') }}"
                                                                    value="{{ __('investment-value.value_investment_period') }}">
                                                            </div>
                                                            <div class="form-input">
                                                                <input type="text"
                                                                    id="Invest_Input_investmentPeriod"
                                                                    data-symbol="{{ __('investment-value.years') }}"
                                                                    data-thousands=","
                                                                    data-decimal="."
                                                                    min="{{ __('investment-value.min_investment_period') }}"
                                                                    max="{{ __('investment-value.max_investment_period') }}"
                                                                    value="{{ __('investment-value.value_investment_period') }}"
                                                                    class="form-control">
                                                            </div>
                                                        </div>

                                                        <div class="btn-result"><button id="btnInvest">{{ __('investment-value.view_result') }}</button>
                                                            <p></p>
                                                        </div>
                                                    </div>

                                                    <div id="investHRR"></div>
                                                    <div class="row">
                                                        <!--Column-->
                                                        <div class="col-xl-6">
                                                            <div id="bar_chart" class="canvas">

                                                            </div>
                                                        </div>
                                                        <!--PieChart-->
                                                        <div class="col-xl-6">
                                                            <h4 id="title_chart" class="title_chart text-center"></h4>
                                                            <div id="pie_chart" class="canvas2">

                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!--Table-->
                                                    <div id="investHr" class="hrTable"></div>
                                                    <div class="row">
                                                        <div class="col-xl-12 text-center">
                                                            <h4 id="investH4"></h4>
                                                        </div>
                                                        <div class="col-xl-12">
                                                            <table id="resultTable" style="display:none" border="2" class="table table-striped  table-responsive-invest">
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        var totalAmountFromPreviousYear = "{{ __('investment-value.total_amount_from_previous_year') }}";
                                                        var investmentInTheYear = "{{ __('investment-value.investment_in_the_year') }}";
                                                        var profitInTheYear = "{{ __('investment-value.profit_in_the_year') }}";

                                                        var InvestmentValue;
                                                        InvestmentValue = [
                                                            ["Displayed Text", "Default Value", "Min Value", "Max Value", "Format"],
                                                            ["Số tiền đầu tư ban đầu", "100000000", "0", "100000000", "VNĐ"],
                                                            ["Số tiền đầu tư hàng tháng", "20000000", "0", "20000000", "VNĐ"],
                                                            ["Mức sinh lời hàng năm", "7", "0", "100", "%"],
                                                            ["Thời gian đầu tư", "5", "0", "100", "Năm"]
                                                        ];

                                                        var yearLabel = "{{ __('investment-value.year') }}";
                                                        var investmentInYearLabel = "{{ __('investment-value.investment_in_the_year_vnd') }}";
                                                        var totalInvestmentAmountLabel = "{{ __('investment-value.total_investment_amount') }}";
                                                        var annualProfitLabel = "{{ __('investment-value.annual_profit') }}";
                                                        var yearEndInvestmentValueLabel = "{{ __('investment-value.year_end_investment_value') }}";

                                                        var investmentResult = "{{ __('investment-value.investment_result') }}";
                                                        var annualInvestmentValue = "{{ __('investment-value.annual_investment_value') }}";
                                                        var totalProfits = "{{ __('investment-value.total_profits') }}";
                                                        var initialInvestmentValue = "{{ __('investment-value.initial_investment_value') }}";
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content652aaf93-1abd-4567-9ecf-605ebdc15a93">
                                            <div class="toc-investvaluelink saving">
                                                <div>
                                                    <p>{{ __('investment-value.contact_message') }}</p>
                                                </div>
                                                <div>
                                                    <div class="saving toc-link" id="resultLink">
                                                        <a href="{{$lang}}/who-we-are/contact-us">{{ __('investment-value.contact_link_text') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="saving">
                                            <div class="content-basic">
                                                <div>
                                                    <hr>
                                                    <p style="font-size:14px;"><em><strong>{{ __('investment-value.note') }}</strong>&nbsp;{{ __('investment-value.note_content') }}</em></p>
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
