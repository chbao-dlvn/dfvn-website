@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/riskassessment.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/savinggoals.css">
@endsection

@section('js')
<script src="/dfvn/modules/calculator/js/risk-assessment.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/Chart.min.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/chartjs-plugin-datalabels.min.js?v=8.7.10"></script>
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-risk_0.jpg?itok=ox0npEpm',
 'imgAlt' => __('risk-assessment.image_alt'),
 'bannerTitle' =>  __('risk-assessment.banner_title'),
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
                                        <div class="block block-block-content block-block-contentdb9f3e9f-a736-4966-8892-d052f0d6ba39">
                                            <div class="content">
                                                <div>
                                                    <div class="row question">
                                                        <div class="col-xl-12">
                                                            <p id="question-count"></p>
                                                            <h4 id="ra-question"></h4>
                                                            <div class="check">
                                                                <div id="ra-checkbox">
                                                                    <div class="right">
                                                                        <div class="form-check"><label class="container-radio-risk" for="cb1">30-39<input type="radio" id="cb1" value="2"><span class="checkmark2"></span></label></div>
                                                                        <div class="form-check"><label class="container-radio-risk" for="cb3">50-59<input type="radio" id="cb3" value="4"><span class="checkmark2"></span></label></div>
                                                                    </div>
                                                                    <div class="left">
                                                                        <div class="form-check"><label class="container-radio-risk" for="cb0">20-29<input type="radio" id="cb0" value="1" checked="checked"><span class="checkmark2 check2"></span></label></div>
                                                                        <div class="form-check"><label class="container-radio-risk" for="cb2">40-49<input type="radio" id="cb2" value="3"><span class="checkmark2"></span></label></div>
                                                                        <div class="form-check"><label class="container-radio-risk" for="cb4">60 trở lên<input type="radio" id="cb4" value="5"><span class="checkmark2"></span></label></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <button id="btnPrev" style="display: none;">&lt; {{ __('risk-assessment.btnPrev') }}</button>
                                                            <button id="btnNext" style=" background-color:#e1e0e0">{{ __('risk-assessment.btnNext') }} &gt;</button>
                                                            <button id="btnSeeResult" style="display: none;">{{ __('risk-assessment.btnSeeResult') }}</button>
                                                            <div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="resultHR"></div>
                                                    <script>
                                                        @if ($lang =='/en')
                                                        var question = [
                                                            ["\ufeffQuestion","Options","Points"],
                                                            ["Please indicate your age","20-29|30-39|40-49|50-59|60 and above","1|2|3|4|5"],
                                                            ["You plan when you will not work anymore and need to withdraw money to consumers","5 years|10 years|15 years|20 years|25 years","1|2|3|4|5"],
                                                            ["Investment always has value and value reduction.\r\nIf you invest 100,000,000, how will you accept the reduction?","95,000,000 (5% reduction)|90,000,000 (10% reduction)|85,000,000 (15% reduction)|80,000,000 VND remaining (20% reduction)","1|2|3|4|5"],
                                                            ["How do you feel about investing in the stock market?","Like so much|Prefer|Medium|Don't like it very much|Dislike","1|2|3|4|5"],["What are your thoughts on risk and profit?","Willing to accept high risks for high profits|Accept a moderate level of risk|Accepting a bit of risk, but a little worried|Accept a little risk|Safety is number 1","1|2|3|4|5"],
                                                            ["With your current salary and savings, do you think you will have enough money to use when you retire?","Very full|Full|Meet the demand|Not enough, will be missing a part|Absolutely not enough","1|2|3|4|5"]]
                                                        @else
                                                        var question = [
                                                            ["\ufeffQuestion", "Options", "Points"],
                                                            ["H\u00e3y ch\u1ecdn \u0111\u1ed9 tu\u1ed5i c\u1ee7a b\u1ea1n", "20-29|30-39|40-49|50-59|60 tr\u1edf l\u00ean", "1|2|3|4|5"],
                                                            ["B\u1ea1n d\u1ef1 \u0111\u1ecbnh khi n\u00e0o th\u00ec b\u1ea1n s\u1ebd d\u1eebng l\u00e0m vi\u1ec7c v\u00e0 c\u1ea7n r\u00fat ti\u1ec1n ti\u1ebft ki\u1ec7m ra \u0111\u1ec3 sinh ho\u1ea1t", "5 n\u0103m|10 n\u0103m|15 n\u0103m|20 n\u0103m|25 n\u0103m", "1|2|3|4|5"],
                                                            ["\u0110\u1ea7u t\u01b0 th\u00ec lu\u00f4n song h\u00e0nh gi\u1eefa l\u1ee3i nhu\u1eadn v\u00e0 r\u1ee7i ro. N\u1ebfu b\u1ea1n \u0111\u1ea7u t\u01b0 100.000.000, b\u1ea1n s\u1ebd ch\u1ea5p nh\u1eadn m\u1ee9c gi\u1ea3m nh\u01b0 th\u1ebf n\u00e0o?", "95.000.000 (gi\u1ea3m 5%)|90.000.000 (gi\u1ea3m 10%)|85.000.000 (gi\u1ea3m 15%)|80.000.000 VN\u0110 c\u00f2n l\u1ea1i (gi\u1ea3m 20%)", "1|2|3|4|5"],
                                                            ["B\u1ea1n nh\u00ecn nh\u1eadn th\u1ebf n\u00e0o v\u1ec1 vi\u1ec7c \u0111\u1ea7u t\u01b0 v\u00e0o th\u1ecb tr\u01b0\u1eddng ch\u1ee9ng kho\u00e1n?", "R\u1ea5t th\u00edch|Th\u00edch v\u1eeba ph\u1ea3i|Th\u00edch|Kh\u00f4ng th\u00edch l\u1eafm|Kh\u00f4ng th\u00edch", "1|2|3|4|5"],
                                                            ["Quan \u0111i\u1ec3m c\u1ee7a b\u1ea1n v\u1ec1 v\u1ea5n \u0111\u1ec1 r\u1ee7i ro v\u00e0 l\u1ee3i nhu\u1eadn?", "S\u1eb5n s\u00e0ng ch\u1ea5p nh\u1eadn r\u1ee7i ro \u0111\u1ec3 c\u00f3 l\u1ee3i nhu\u1eadn|Ch\u1ea5p nh\u1eadn m\u1ee9c r\u1ee7i ro v\u1eeba ph\u1ea3i|Ch\u1ea5p nh\u1eadn r\u1ee7i ro \u00edt nh\u01b0ng v\u1eabn lo l\u1eafng|Ch\u1ea5p nh\u1eadn t\u00ed x\u00edu r\u1ee7i ro|Y\u00eau c\u00e2u lu\u00f4n an to\u00e0n", "1|2|3|4|5"],
                                                            ["V\u1edbi thu nh\u1eadp t\u1eeb l\u01b0\u01a1ng v\u00e0 ti\u1ebft ki\u1ec7m hi\u1ec7n gi\u1edd, b\u1ea1n c\u00f3 t\u1ef1 tin s\u1ebd c\u00f3 \u0111\u1ee7 ti\u1ec1n \u0111\u1ec3 ti\u00eau d\u00f9ng khi ngh\u1ec9 h\u01b0u kh\u00f4ng?", "R\u1ea5t \u0111\u1ee7|\u0110\u1ea7y \u0111\u1ee7|\u0110\u00e1p \u1ee9ng|G\u1ea7n \u0111\u1ee7|Ho\u00e0n to\u00e0n kh\u00f4ng \u0111\u1ee7", "1|2|3|4|5"]
                                                        ]
                                                        @endif
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content21157e70-dd18-45d1-bb5d-462445ae9a8c">
                                            <div class="content">
                                                <div>
                                                    <div class="row saving">
                                                        <div class="col-xl-12">
                                                            <h4 id="resultH4"></h4>
                                                            <div class="saving-percent" id="resultRisk">
                                                                <h1 id="resultH1"></h1>
                                                                <p id="resultP"></p>
                                                            </div>
                                                            <div id="resultHr">
                                                            </div>
                                                            <div class="row align-items-center" id="resultHR">
                                                                <div class="col-xl-7" id="resultDiv">
                                                                </div>
                                                                <div class="col-xl-5">
                                                                    <div id="pie_chart">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <script>
                                                        var riskResult;
                                                        @if ($lang =='/en')
                                                        riskResult = [
                                                            ["Min","Max","Result","Description","DFVN-CAF","DFVN-FIX"],
                                                            ["1","10","Caution","For investors seeking long-term and stable income sources, and not paying much attention to the growth of investment property value.","10%","90%"],
                                                            ["11","20","Relatively cautious","For investors seeking long-term and stable income, a little attention is paid to the value of the investment.","20%","80%"],
                                                            ["21","30","Relatively daring","For long-term investors, it does not matter whether the investment has brought about current income, but expects value to have a certain growth in the future. They can accept some value fluctuations from time to time, but these fluctuations must be lower than the overall market movement.","30%","70%"],
                                                            ["31","40","Aggressive","For long-term investors, it does not matter if the investment has brought about current income, but expect investment value to have good growth in the future. They can accept quite a high level of volatility in investment value, but not to the level of a portfolio that only includes stocks.","40%","60%"],
                                                            ["41","50","Very daring","For long-term investors, it doesn't matter if the investment has brought about current income, but expect the investment value to have outstanding growth in the future. Therefore, they are willing to accept a high level of investment volatility this year compared to the previous year in exchange for a higher level of expected return in the long term.","50%","50%"]];
                                                        @else
                                                        riskResult = [
                                                            ["\ufeffMin", "Max", "Result", "Description", "DFVN-CAF", "DFVN-FIX", "", "", ""],
                                                            ["1", "10", "Th\u1eadn tr\u1ecdng", "Nh\u00e0 \u0111\u1ea7u t\u01b0 t\u00ecm ki\u1ebfm ngu\u1ed3n thu nh\u1eadp d\u00e0i h\u1ea1n v\u00e0 \u1ed5n \u0111\u1ecbnh v\u00e0 kh\u00f4ng quan t\u00e2m nhi\u1ec1u \u0111\u1ebfn s\u1ef1 t\u0103ng tr\u01b0\u1edfng c\u1ee7a gi\u00e1 tr\u1ecb t\u00e0i s\u1ea3n \u0111\u1ea7u t\u01b0.", "10%", "90%", "", "", ""],
                                                            ["11", "20", "T\u01b0\u01a1ng \u0111\u1ed1i th\u1eadn tr\u1ecdng", "Nh\u00e0 \u0111\u1ea7u t\u01b0 t\u00ecm ki\u1ebfm thu nh\u1eadp d\u00e0i h\u1ea1n v\u00e0 \u1ed5n \u0111\u1ecbnh, c\u00f3 quan t\u00e2m \u0111\u1ebfn gi\u00e1 tr\u1ecb c\u1ee7a kho\u1ea3n \u0111\u1ea7u t\u01b0.", "20%", "80%", "", "", ""],
                                                            ["21", "30", "T\u01b0\u01a1ng \u0111\u1ed1i t\u00e1o b\u1ea1o", " \"Nh\u00e0 \u0111\u1ea7u t\u01b0 d\u00e0i h\u1ea1n", " vi\u1ec7c \u0111\u1ea7u t\u01b0 c\u00f3 mang l\u1ea1i thu nh\u1eadp hi\u1ec7n t\u1ea1i kh\u00f4ng qu\u00e1 quan tr\u1ecdng", " nh\u01b0ng hy v\u1ecdng gi\u00e1 tr\u1ecb s\u1ebd c\u00f3 s\u1ef1 t\u0103ng tr\u01b0\u1edfng nh\u1ea5t \u0111\u1ecbnh trong t\u01b0\u01a1ng lai. H\u1ecd c\u00f3 th\u1ec3 ch\u1ea5p nh\u1eadn m\u1ed9t s\u1ed1 bi\u1ebfn \u0111\u1ed9ng gi\u00e1 tr\u1ecb theo th\u1eddi gian", " nh\u01b0ng nh\u1eefng bi\u1ebfn \u0111\u1ed9ng n\u00e0y ph\u1ea3i th\u1ea5p h\u01a1n so v\u1edbi bi\u1ebfn \u0111\u1ed9ng chung c\u1ee7a th\u1ecb tr\u01b0\u1eddng.\"", "30%", "70%"],
                                                            ["31", "40", "N\u0103ng \u0111\u1ed9ng", "Nh\u00e0 \u0111\u1ea7u t\u01b0 d\u00e0i h\u1ea1n, vi\u1ec7c \u0111\u1ea7u t\u01b0 mang l\u1ea1i thu nh\u1eadp hi\u1ec7n t\u1ea1i kh\u00f4ng qu\u00e1 quan tr\u1ecdng, nh\u01b0ng k\u1ef3 v\u1ecdng gi\u00e1 tr\u1ecb \u0111\u1ea7u t\u01b0 s\u1ebd c\u00f3 s\u1ef1 t\u0103ng tr\u01b0\u1edfng t\u1ed1t trong t\u01b0\u01a1ng lai. H\u1ecd c\u00f3 th\u1ec3 ch\u1ea5p nh\u1eadn m\u1ee9c \u0111\u1ed9 bi\u1ebfn \u0111\u1ed9ng kh\u00e1 cao trong gi\u00e1 tr\u1ecb \u0111\u1ea7u t\u01b0, nh\u01b0ng kh\u00f4ng \u0111\u1ebfn m\u1ee9c ch\u1ec9 ph\u00e2n b\u1ed5 danh m\u1ee5c \u0111\u1ea7u t\u01b0 v\u00e0o to\u00e0n b\u1ed9 c\u1ed5 phi\u1ebfu.", "40%", "60%", "", "", ""],
                                                            ["41", "50", "R\u1ea5t t\u00e1o b\u1ea1o", "Nh\u00e0 \u0111\u1ea7u t\u01b0 d\u00e0i h\u1ea1n, vi\u1ec7c \u0111\u1ea7u t\u01b0 mang l\u1ea1i thu nh\u1eadp hi\u1ec7n t\u1ea1i qu\u00e1 quan tr\u1ecdng, nh\u01b0ng hy v\u1ecdng gi\u00e1 tr\u1ecb \u0111\u1ea7u t\u01b0 s\u1ebd c\u00f3 s\u1ef1 t\u0103ng tr\u01b0\u1edfng v\u01b0\u1ee3t tr\u1ed9i trong t\u01b0\u01a1ng lai. Do \u0111\u00f3, h\u1ecd s\u1eb5n s\u00e0ng ch\u1ea5p nh\u1eadn m\u1ee9c \u0111\u1ed9 bi\u1ebfn \u0111\u1ed9ng \u0111\u1ea7u t\u01b0 cao trong n\u0103m nay so v\u1edbi n\u0103m tr\u01b0\u1edbc \u0111\u1ec3 \u0111\u1ed5i l\u1ea5y m\u1ee9c l\u1ee3i nhu\u1eadn k\u1ef3 v\u1ecdng cao h\u01a1n trong d\u00e0i h\u1ea1n.", "50%", "50%", "", "", ""]
                                                        ];
                                                        @endif
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-contenta36c1975-a568-440b-81c7-d1bae04a5476">
                                            <div class="content">
                                                <div>
                                                    <div class="saving toc-link" id="resultLink">
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('risk-assessment.overview_caf_title') }}</a>
                                                        <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('risk-assessment.overview_fix_title') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-content48a7341b-8d13-42e2-8978-01430cb28f47">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        <div class="link-re-assess"><a class="reassess" href="">{{ __('risk-assessment.btnReset') }}</a></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="block block-block-content block-block-contenta6994bc5-6698-4384-b296-fb74ea6c286c">
                                            <div class="saving">
                                                <div class="content-basic">
                                                    <div>
                                                        <hr>
                                                        <p style="font-size:14px;"><em><b>{{ __('risk-assessment.note_title') }}</b> {{ __('risk-assessment.note') }}</em></p>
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
