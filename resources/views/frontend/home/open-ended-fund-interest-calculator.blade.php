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

@endsection

@section('js')
@if ($lang =='/en')
<script src="/dfvn/modules/calculator/js/open-ended-fund.js?v=8.7.10"></script>
@else
<script src="/dfvn/modules/calculator/js/open-ended-fund-vi.js?v=8.7.10"></script>
@endif
<script src="/dfvn/modules/calculator/js/autonum_min.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/Chart.min.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/chartjs-plugin-datalabels.min.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/pie_chart.js?v=8.7.10"></script>
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-openfund_0.jpg?itok=uzX1NmtX',
 'imgAlt' => __('open-ended-fund-interest-calculator.image_alt'),
 'bannerTitle' =>  __('open-ended-fund-interest-calculator.banner_title'),
])

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="invest-content toc-risk">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-content114b94c8-f52f-454e-b2fe-37d7106a2527">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        {!!__('open-ended-fund-interest-calculator.title') !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content9b0a3586-6422-4958-8788-7d4cca41ee42">
                                            <div class="content">
                                                <div class="block-content block-content--type-open-fund-calculator block-content--view-mode-full ds-1col clearfix">
                                                    <div>
                                                        <div class="range-slider">
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input1_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_1" min="0" max="1.00E+09" value="1000000">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_1" data-symbol="VNĐ" data-thousands="," data-decimal="." min="0" max="1.00E+09" value="1000000" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input2_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_2" min="0" max="100" value="50">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_2" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="50" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input3_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_3" min="0" max="100" value="10">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_3" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="10" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input4_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_4" min="0" max="100" value="50">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_4" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="50" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input5_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_5" min="0" max="100" value="8.5">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_5" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="8.5" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input6_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_6" min="0" max="100" value="0">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_6" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="0" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input7_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_7" min="0" max="100" value="9">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_7" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="9" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="item">
                                                                <p>{{__('open-ended-fund-interest-calculator.input8_title') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="openFund_Slider_8" min="1" max="50" value="5">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="openFund_Input_8" data-symbol="Năm" data-thousands="," data-decimal="." min="1" max="50" value="5" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="btn-result"><button id="btnopenFund">{{ __('open-ended-fund-interest-calculator.btnResult') }}</button>
                                                                <p></p>
                                                            </div>
                                                        </div>
                                                        <div class="row saving">
                                                            <div class="col-xl-12">
                                                                <div id="resultHrOpen">
                                                                </div>
                                                                <div class="row align-items-center mb-4">
                                                                    <div class="col-xl-7" id="result">
                                                                    </div>
                                                                    <div class="col-xl-5">
                                                                        <div id="pie_chart">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <script>
                                                            @if ($lang =='/en')
                                                            var markup = [
                                                                ["Displayed Text"," Default Value"," Min Value"," Max Value"," Format"],
                                                                ["Total investment amount (VND)","1000000","0","1.00E+09","VND"],
                                                                ["Allocation rate to DFVN-CAF","50","0","100","%"],
                                                                ["Expected interest rate of DFVN-CAF","10","0","100","%"],
                                                                ["Allocation rate to DFVN-FIX","50","0","100","%"],
                                                                ["Expected interest rate of DFVN-FIX","8.5","0","100","%"],
                                                                ["Allocation rate to Fund 3","0","0","100","%"],
                                                                ["Expected interest rate of Fund 3","9","0","100","%"],
                                                                ["Estimated investment time (year)","5","1","50","Years"]
                                                            ][
                                                                ["Displayed Text"," Default Value"," Min Value"," Max Value"," Format"],
                                                                ["Total investment amount (VND)","1000000","0","1.00E+09","VND"],
                                                                ["Allocation rate to DFVN-CAF","50","0","100","%"],
                                                                ["Expected interest rate of DFVN-CAF","10","0","100","%"],
                                                                ["Allocation rate to DFVN-FIX","50","0","100","%"],
                                                                ["Expected interest rate of DFVN-FIX","8.5","0","100","%"],
                                                                ["Allocation rate to Fund 3","0","0","100","%"],
                                                                ["Expected interest rate of Fund 3","9","0","100","%"],
                                                                ["Estimated investment time (year)","5","1","50","Years"]
                                                            ];
                                                            @else
                                                            var markup = [
                                                                ["\ufeffDisplayed Text", " Default Value", " Min Value", " Max Value", " Format"],
                                                                ["T\u1ed5ng s\u1ed1 ti\u1ec1n \u0111\u1ea7u t\u01b0 (VN\u0110)", "1000000", "0", "1.00E+09", "VN\u0110"],
                                                                ["T\u1ef7 l\u1ec7 ph\u00e2n b\u1ed5 v\u00e0o Qu\u1ef9 DFVN-CAF", "50", "0", "100", "%"],
                                                                ["M\u1ee9c sinh l\u1eddi k\u00ec v\u1ecdng c\u1ee7a Qu\u1ef9 DFVN-CAF", "10", "0", "100", "%"],
                                                                ["T\u1ef7 l\u1ec7 ph\u00e2n b\u1ed5 v\u00e0o Qu\u1ef9 DFVN-FIX", "50", "0", "100", "%"],
                                                                ["M\u1ee9c sinh l\u1eddi k\u00ec v\u1ecdng c\u1ee7a Qu\u1ef9 DFVN-FIX", "8.5", "0", "100", "%"],
                                                                ["T\u1ef7 l\u1ec7 ph\u00e2n b\u1ed5 v\u00e0o Qu\u1ef9 3", "0", "0", "100", "%"],
                                                                ["M\u1ee9c sinh l\u1eddi k\u00ec v\u1ecdng c\u1ee7a Qu\u1ef9 3", "9", "0", "100", "%"],
                                                                ["Th\u1eddi gian \u0111\u1ea7u t\u01b0 d\u1ef1 ki\u1ebfn (n\u0103m)", "5", "1", "50", "N\u0103m"]
                                                            ][
                                                                ["\ufeffDisplayed Text", " Default Value", " Min Value", " Max Value", " Format"],
                                                                ["T\u1ed5ng s\u1ed1 ti\u1ec1n \u0111\u1ea7u t\u01b0 (VN\u0110)", "1000000", "0", "1.00E+09", "VN\u0110"],
                                                                ["T\u1ef7 l\u1ec7 ph\u00e2n b\u1ed5 v\u00e0o Qu\u1ef9 DFVN-CAF", "50", "0", "100", "%"],
                                                                ["M\u1ee9c sinh l\u1eddi k\u00ec v\u1ecdng c\u1ee7a Qu\u1ef9 DFVN-CAF", "10", "0", "100", "%"],
                                                                ["T\u1ef7 l\u1ec7 ph\u00e2n b\u1ed5 v\u00e0o Qu\u1ef9 DFVN-FIX", "50", "0", "100", "%"],
                                                                ["M\u1ee9c sinh l\u1eddi k\u00ec v\u1ecdng c\u1ee7a Qu\u1ef9 DFVN-FIX", "8.5", "0", "100", "%"],
                                                                ["T\u1ef7 l\u1ec7 ph\u00e2n b\u1ed5 v\u00e0o Qu\u1ef9 3", "0", "0", "100", "%"],
                                                                ["M\u1ee9c sinh l\u1eddi k\u00ec v\u1ecdng c\u1ee7a Qu\u1ef9 3", "9", "0", "100", "%"],
                                                                ["Th\u1eddi gian \u0111\u1ea7u t\u01b0 d\u1ef1 ki\u1ebfn (n\u0103m)", "5", "1", "50", "N\u0103m"]
                                                            ];
                                                            @endif
                                                        </script>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-contente4f4780d-b585-4e7b-8abd-62dac4898cdc">
                                            <div class="content">
                                                <div>
                                                    <div class="saving toc-link" id="resultLink">
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('open-ended-fund-interest-calculator.overview_caf_title') }}</a>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('open-ended-fund-interest-calculator.overview_fix_title') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content9623c5e5-9bbc-42a0-8f6d-1d608cc236bb">
                                            <div class="saving">
                                                <div class="content-basic">
                                                    <div>
                                                        <hr>
                                                        <p style="font-size:14px;"><em><b>{{ __('open-ended-fund-interest-calculator.note_title') }}</b> {{ __('open-ended-fund-interest-calculator.note') }}</em></p>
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
