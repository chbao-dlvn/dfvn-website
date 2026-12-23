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
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/dfvn-toolsandcalculators/familybuget.css">
@endsection

@section('js')
<script src="/dfvn/modules/calculator/js/savings-goals.js?v=8.7.10"></script>
<script src="/dfvn/modules/calculator/js/autonum_min.js?v=8.7.10"></script>
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-saving-goal.jpg?itok=VlaAg5ft',
 'imgAlt' => __('saving-goals.image_alt'),
 'bannerTitle' =>  __('saving-goals.banner_title'),
])

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="invest-content toc-saving-goal">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="ds-1col clearfix">
                            <div class="block-region-ds-content">
                                @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                <div class="block block-block-content block-block-contentd031dc77-0f08-470c-b70e-2557ff832349">
                                    <div class="content">
                                        <div class="content-basic">
                                            <div>
                                                <h4>{{ __('saving-goals.heading') }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="views-element-container block block-views block-views-blocksaving-goals-tab-block-1">
                                    <div class="content">
                                        <div class="js-view-dom-id-326c5b5635fe2575f09dd09c94d80d363e4c40a4b3fd1bca447d8f4eefbaee45">
                                            <div class="col-sm-6 col-xl-4 views-row">
                                                <div class="views-field views-field-field-image-saving-goals">
                                                    <div class="field-content">
                                                        <div class="598" id="btnTab">
                                                            <img src="/dfvn/sites/default/files/2019-10/goal-01.jpg" width="358" height="216" alt="Child's Education" typeof="Image" style="opacity:1">
                                                            <p>{{ __('saving-goals.child_education') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-xl-4 views-row">
                                                <div class="views-field views-field-field-image-saving-goals">
                                                    <div class="field-content">
                                                        <div class="599" id="btnTab">
                                                            <img src="/dfvn/sites/default/files/2019-10/goal-02.jpg" width="358" height="216" alt="Retirement" typeof="Image">
                                                            <p>{{ __('saving-goals.retirement') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 col-xl-4 views-row">
                                                <div class="views-field views-field-field-image-saving-goals">
                                                    <div class="field-content">
                                                        <div class="600" id="btnTab">
                                                            <img src="/dfvn/sites/default/files/2019-10/goal-03.jpg" width="358" height="216" alt="Other Goals" typeof="Image">
                                                            <p>{{ __('saving-goals.other_goals') }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="block block-block-content block-block-content99ffd890-703b-4698-8ae3-b843b7dadf22">
                                    <div class="content">
                                        <div>
                                            <div class="content-tab" style="">
                                                <div class="range-slider" style="display:inherit">
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.annual_income') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_annualIncome" min="0" max="1.00E+11" value="500000000">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_annualIncome" data-symbol="{{ __('saving-goals.annual_income_unit') }}" data-thousands="," data-decimal="." min="0" max="1.00E+11" value="500000000" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.income_growth_rate') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_incomesInterestRate" min="0" max="100" value="0">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_incomesInterestRate" data-symbol="{{ __('saving-goals.income_growth_rate_unit') }}" data-thousands="," data-decimal="." min="0" max="100" value="0" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.current_age') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_currentAge" min="0" max="100" value="10">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_currentAge" data-symbol="{{ __('saving-goals.current_age_unit') }}" data-thousands="," data-decimal="." min="0" max="100" value="10" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.study_start_age') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_startInvestmentAge" min="0" max="100" value="18">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_startInvestmentAge" data-symbol="{{ __('saving-goals.study_start_age_unit') }}" data-thousands="," data-decimal="." min="0" max="100" value="18" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.graduation_age') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_endInvestmentAge" min="0" max="100" value="22">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_endInvestmentAge" data-symbol="{{ __('saving-goals.graduation_age_unit') }}" data-thousands="," data-decimal="." min="0" max="100" value="22" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.current_savings') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_currentSavings" min="0" max="1.00E+11" value="0">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_currentSavings" data-symbol="{{ __('saving-goals.savings_unit') }}" data-thousands="," data-decimal="." min="0" max="1.00E+11" value="0" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.annual_interest_rate') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_savingsInterestRate" min="0" max="100" value="14">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_savingsInterestRate" data-symbol="{{ __('saving-goals.annual_interest_rate_unit') }}" data-thousands="," data-decimal="." min="0" max="100" value="14" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.inflation_rate') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_inflationRate" min="0" max="100" value="4">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_inflationRate" data-symbol="{{ __('saving-goals.inflation_rate_unit') }}" data-thousands="," data-decimal="." min="0" max="100" value="4" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.annual_expense') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_annualExpense" min="0" max="1.00E+11" value="897000000">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_annualExpense" data-symbol="{{ __('saving-goals.savings_unit') }}" data-thousands="," data-decimal="." min="0" max="1.00E+11" value="897000000" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="item">
                                                        <p>{{ __('saving-goals.startup_balance') }}</p>
                                                        <div class="form-range">
                                                            <input type="range" id="Child_Slider_startupBalance" min="0" max="1.00E+11" value="0">
                                                        </div>
                                                        <div class="form-input">
                                                            <input type="text" id="Child_Input_startupBalance" data-symbol="{{ __('saving-goals.savings_unit') }}" data-thousands="," data-decimal="." min="0" max="1.00E+11" value="0" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="btn-result">
                                                        <button id="btnChild">{{ __('saving-goals.result_button') }}</button>
                                                        <p></p>
                                                    </div>
                                                </div>
                                                <div id="GoalHR"></div>
                                                <div class="row saving">
                                                    <div class="col-xl-12">
                                                        <div class="saving-percent">
                                                            <div id="result">
                                                                <h1 id="GoalH1"></h1>
                                                                <p id="GoalP"></p>
                                                            </div>
                                                        </div>
                                                        <b id="GoalB"></b>
                                                    </div>
                                                    <div>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="content-tab" style="">
                                                        <div class="range-slider" style="display:none">
                                                            <div class="item">
                                                                <p>{{ __('saving-goals.annual_income_2') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_annualIncome" min="0" max="1000000000" value="720000000">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_annualIncome" data-symbol="VNĐ" data-thousands="," data-decimal="." min="0" max="1000000000" value="720000000" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.income_interest_rate') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_incomesInterestRate" min="0" max="100" value="5">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_incomesInterestRate" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="5" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.current_age_2') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_currentAge" min="0" max="100" value="40">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_currentAge" data-thousands="," data-decimal="." min="0" max="100" value="40" class="form-control" data-symbol="years">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.retirement_age') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_retirementAge" min="0" max="100" value="60">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_retirementAge" data-thousands="," data-decimal="." min="0" max="100" value="60" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{!! __('saving-goals.golden_age') !!}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_goldenAge" min="0" max="100" value="80">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_goldenAge" data-symbol="years" data-thousands="," data-decimal="." min="0" max="100" value="80" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.current_savings_retirement') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_currentSavings" min="0" max="1E+11" value="0">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_currentSavings" data-symbol="VNĐ" data-thousands="," data-decimal="." min="0" max="1E+11" value="0" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.savings_interest_rate') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_savingsInterestRate" min="0" max="100" value="14">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_savingsInterestRate" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="14" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.inflation_rate_2') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_inflationRate" min="0" max="100" value="3">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_inflationRate" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="3" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.living_standard') }}</p>
                                                                <div class="group-checkbox">
                                                                    <div class="form-group">
                                                                        <div class="form-check form-check-inline">
                                                                            <label class="container-radio" for="RetireradioOption_0">{{ __('saving-goals.convenient') }}<input class="form-check-input" name="radio" type="radio" id="RetireradioOption_0" value="0">
                                                                                <span class="checkmark2">
                                                                                </span> </label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <label class="container-radio" for="RetireradioOption_1">{{ __('saving-goals.comfortable') }}<input class="form-check-input" name="radio" type="radio" id="RetireradioOption_1" value="1">
                                                                                <span class="checkmark2">
                                                                                </span> </label>
                                                                        </div>
                                                                        <div class="form-check form-check-inline">
                                                                            <label class="container-radio" for="RetireradioOption_2">{{ __('saving-goals.luxuries') }}<input class="form-check-input" name="radio" type="radio" id="RetireradioOption_2" value="2">
                                                                                <span class="checkmark2">
                                                                                </span> </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.estimated_retirement_amount') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_retirementAmount" min="0" max="1E+11" value="720000000">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_retirementAmount" data-symbol="VNĐ" data-thousands="," data-decimal="." min="0" max="1E+11" value="720000000" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="item">
                                                                <p>{{ __('saving-goals.golden_age_balance') }}</p>
                                                                <div class="form-range">
                                                                    <input type="range" id="Retire_Slider_goldenAgeBalance" min="0" max="1E+11" value="1000000000">
                                                                </div>
                                                                <div class="form-input">
                                                                    <input type="text" id="Retire_Input_goldenAgeBalance" data-symbol="VNĐ" data-thousands="," data-decimal="." min="0" max="1E+11" value="1000000000" class="form-control">
                                                                </div>
                                                            </div>

                                                            <div class="btn-result"><button id="btnRetire">{{ __('saving-goals.view_results') }}</button>
                                                                <p></p>
                                                            </div>
                                                        </div>
                                                        <div id="GoalHR"></div>
                                                        <div class="row saving">
                                                            <div class="col-xl-12">
                                                                <div class="saving-percent">
                                                                    <div id="result">
                                                                        <h1 id="GoalH1"></h1>
                                                                        <p id="GoalP"></p>
                                                                    </div>
                                                                </div>
                                                                <b id="GoalB"></b>
                                                            </div>
                                                            <div>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <div class="content-tab" style="">
                                                                <div class="range-slider" style="display:none">
                                                                    <div class="select-goal">
                                                                        <label>{{ __('saving-goals.goal_label') }}</label>
                                                                        <div class="form-select">
                                                                            <select id="Other_Input_goal" class="form-control">
                                                                                <option value="Lập gia đình">{{ __('saving-goals.goal_marriage') }}</option>
                                                                                <option value="Sinh một (thêm) con">{{ __('saving-goals.goal_child') }}</option>
                                                                                <option value="Mua nhà">{{ __('saving-goals.goal_buy_house') }}</option>
                                                                                <option value="Mua xe">{{ __('saving-goals.goal_buy_car') }}</option>
                                                                                <option value="Khởi nghiệp kinh doanh">{{ __('saving-goals.goal_start_business') }}</option>
                                                                                <option value="Đi du lịch nước ngoài">{{ __('saving-goals.goal_travel') }}</option>
                                                                                <option value="Làm từ thiện">{{ __('saving-goals.goal_charity') }}</option>
                                                                                <option value="Mục tiêu khác">{{ __('saving-goals.goal_other') }}</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                    <div class="item">
                                                                        <p>{{ __('saving-goals.amount_needed_label') }}</p>
                                                                        <div class="form-range">
                                                                            <input type="range" id="Other_Slider_neededAmount" min="0" max="100000000000" value="100000000">
                                                                        </div>
                                                                        <div class="form-input">
                                                                            <input type="text" id="Other_Input_neededAmount" data-symbol="VNĐ" data-thousands="," data-decimal="." min="0" max="100000000000" value="100000000" class="form-control">
                                                                        </div>
                                                                    </div>

                                                                    <div class="item">
                                                                        <p>{{ __('saving-goals.investment_rate_label') }}</p>
                                                                        <div class="form-range">
                                                                            <input type="range" id="Other_Slider_expectedRate" min="0" max="100" value="0">
                                                                        </div>
                                                                        <div class="form-input">
                                                                            <input type="text" id="Other_Input_expectedRate" data-symbol="%" data-thousands="," data-decimal="." min="0" max="100" value="0" class="form-control">
                                                                        </div>
                                                                    </div>

                                                                    <div class="item">
                                                                        <p>{{ __('saving-goals.investment_duration_label') }}</p>
                                                                        <div class="form-range">
                                                                            <input type="range" id="Other_Slider_investmentDuration" min="0" max="100" value="5.5">
                                                                        </div>
                                                                        <div class="form-input">
                                                                            <input type="text" id="Other_Input_investmentDuration" data-symbol="Năm" data-thousands="," data-decimal="." min="0" max="100" value="5.5" class="form-control">
                                                                        </div>
                                                                    </div>

                                                                    <div class="item">
                                                                        <p>{{ __('saving-goals.investment_type_label') }}</p>
                                                                        <div class="group-checkbox">
                                                                            <div class="form-group">
                                                                                <div class="form-check form-check-inline">
                                                                                    <label class="container-radio" for="OtherradioOption_0">{{ __('saving-goals.investment_type_month') }}<input class="form-check-input" name="radio" type="radio" id="OtherradioOption_0" value="0">
                                                                                        <span class="checkmark2"></span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline">
                                                                                    <label class="container-radio" for="OtherradioOption_1">{{ __('saving-goals.investment_type_quarter') }}<input class="form-check-input" name="radio" type="radio" id="OtherradioOption_1" value="1">
                                                                                        <span class="checkmark2"></span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline">
                                                                                    <label class="container-radio" for="OtherradioOption_2">{{ __('saving-goals.investment_type_half_year') }}<input class="form-check-input" name="radio" type="radio" id="OtherradioOption_2" value="2">
                                                                                        <span class="checkmark2"></span>
                                                                                    </label>
                                                                                </div>
                                                                                <div class="form-check form-check-inline">
                                                                                    <label class="container-radio" for="OtherradioOption_3">{{ __('saving-goals.investment_type_year') }}<input class="form-check-input" name="radio" type="radio" id="OtherradioOption_3" value="3">
                                                                                        <span class="checkmark2"></span>
                                                                                    </label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="btn-result">
                                                                        <button id="btnOther">{{ __('saving-goals.view_result_button') }}</button>
                                                                        <p></p>
                                                                    </div>

                                                                </div>
                                                                <div id="GoalHR"></div>
                                                                <div class="row saving">
                                                                    <div class="col-xl-12">
                                                                        <div class="saving-percent">
                                                                            <div id="result">
                                                                                <h1 id="GoalH1"></h1>
                                                                                <p id="GoalP"></p>
                                                                            </div>
                                                                        </div>
                                                                        <b id="GoalB"></b>
                                                                    </div>
                                                                    <div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="block block-block-content block-block-contentd25adefb-115a-4208-986b-4c9bff7ff34a">
                                                            <div class="content">
                                                                <div>
                                                                    <div class="saving toc-link" id="resultLink">
                                                                        <a href="{{$lang}}/learning-to-invest/tools-and-calculators/open-ended-fund-interest-calculator">{{ __('saving-goals.toc_link') }}</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="block block-block-content block-block-contentb2edaaaa-606f-4f13-8751-fd80f1730959">
                                                            <div class="content">
                                                                <div class="content-basic">
                                                                    <div>
                                                                        <hr>
                                                                        <p style="font-size:14px;">
                                                                            <em><strong>{{ __('saving-goals.note_title') }}</strong>{{ __('saving-goals.note_text') }}</em>
                                                                        </p>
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
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
