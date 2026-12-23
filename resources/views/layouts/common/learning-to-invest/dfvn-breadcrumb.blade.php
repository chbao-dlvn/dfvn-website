<div class="block block-system block-system-breadcrumb-block">
    <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{$lang}}">{{ __('knowledge-funds.breadcrumb_home') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('knowledge-funds.breadcrumb_investment_knowledge') }}</a>
            </li>
            @if($function == "what-is-open-ended-fund")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('knowledge-funds.breadcrumb_open_ended_fund_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/what-is-open-ended-fund">{{ __('knowledge-funds.breadcrumb_what_is_open_ended_fund') }}</a>
            </li>
            @elseif($function == "what-is-benefits-of-open-ended-fund")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('knowledge-funds.breadcrumb_open_ended_fund_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/what-is-benefits-of-open-ended-fund">{{ __('knowledge-funds.breadcrumb_what_is_benefits_of_open_ended_fund') }}</a>
            </li>
            @elseif($function == "who-is-the-open-ended-fund-suitable-for")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('knowledge-funds.breadcrumb_open_ended_fund_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/who-is-the-open-ended-fund-suitable-for">{{ __('knowledge-funds.breadcrumb_who_is_the_open_ended_fund_suitable_for') }}</a>
            </li>
            @elseif($function == "how-is-a-potentinal-open-ended-fund-growth")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('knowledge-funds.breadcrumb_open_ended_fund_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/how-is-a-potentinal-open-ended-fund-growth">{{ __('knowledge-funds.breadcrumb_how_is_a_potentinal_open_ended_fund_growth') }}</a>
            </li>
            @elseif($function == "how-to-invest-in-the-open-ended-fund")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics">{{ __('knowledge-funds.breadcrumb_open_ended_fund_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/open-ended-fund-basics/how-to-invest-in-the-open-ended-fund">{{ __('knowledge-funds.breadcrumb_how_to_invest_in_the_open_ended_fund') }}</a>
            </li>


            @elseif($function == "financial-basics")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('knowledge-funds.breadcrumb_financial_basics') }}</a>
            </li>
            @elseif($function == "what-is-persional-financial-plan")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('knowledge-funds.breadcrumb_financial_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics/what-is-persional-financial-plan">{{ __('knowledge-funds.breadcrumb_what_is_persional_financial_plan') }}</a>
            </li>
            @elseif($function == "why-personal-financial-planning")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('knowledge-funds.breadcrumb_financial_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics/why-personal-financial-planning">{{ __('knowledge-funds.breadcrumb_why_personal_financial_planning') }}</a>
            </li>
            @elseif($function == "steps-for-personal-financial-planning")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('knowledge-funds.breadcrumb_financial_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics/steps-for-personal-financial-planning">{{ __('knowledge-funds.breadcrumb_steps_for_personal_financial_planning') }}</a>
            </li>
            @elseif($function == "tools-to-implement-personal-financial-planning-from-DFVN")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('knowledge-funds.breadcrumb_financial_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics/tools-to-implement-personal-financial-planning-from-DFVN">{{ __('knowledge-funds.breadcrumb_tools_to_implement_personal_financial_planning_from_DFVN') }}</a>
            </li>
            @elseif($function == "the-magic-of-compound-interest")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('knowledge-funds.breadcrumb_financial_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics/the-magic-of-compound-interest">{{ __('knowledge-funds.breadcrumb_the_magic_of_compound_interest') }}</a>
            </li>
            @elseif($function == "events-and-the-stock-market")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics">{{ __('knowledge-funds.breadcrumb_financial_basics') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/financial-basics/events-and-the-stock-market">{{ __('knowledge-funds.breadcrumb_events_and_the_stock_market') }}</a>
            </li>
            @elseif($function == "tools-of-calculator")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            @elseif($function == "family-budget")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-and-calculators/family-budget">{{ __('knowledge-funds.breadcrumb_family_budget') }}</a>
            </li>
            @elseif($function == "financial-strength")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-and-calculators/financial-strength">{{ __('knowledge-funds.breadcrumb_financial_strength') }}</a>
            </li>
            @elseif($function == "investment-value")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-and-calculators/investment-value">{{ __('knowledge-funds.breadcrumb_investment_value') }}</a>
            </li>
            @elseif($function == "investment-value")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-and-calculators/investment-value">{{ __('knowledge-funds.breadcrumb_investment_value') }}</a>
            </li>
            @elseif($function == "saving-goals")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-and-calculators/saving-goals">{{ __('knowledge-funds.breadcrumb_saving_goals') }}</a>
            </li>
            @elseif($function == "risk-assessment")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-and-calculators/risk-assessment">{{ __('knowledge-funds.breadcrumb_risk_assessment') }}</a>
            </li>
            @elseif($function == "open-ended-fund-interest-calculator")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-of-calculator">{{ __('knowledge-funds.breadcrumb_tools_of_calculator') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/tools-and-calculators/open-ended-fund-interest-calculator">{{ __('knowledge-funds.breadcrumb_open_ended_fund_interest_calculator') }}</a>
            </li>
            @elseif($function == "glossary-of-terms")
            <li class="breadcrumb-item">
                <a href="{{$lang}}/learning-to-invest/glossary-of-terms">{{ __('knowledge-funds.breadcrumb_glossary_of_terms') }}</a>
            </li>
            @endif
        </ol>
    </nav>
</div>