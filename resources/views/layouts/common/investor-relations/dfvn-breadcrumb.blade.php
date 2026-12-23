<div class="block block-system block-system-breadcrumb-block">
    <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{$lang}}">{{ __('investment-consulting.breadcrumb_home') }}</a>
            </li>
            @if(request()->is('*investor-relations/investment-consulting'))
            <li class="breadcrumb-item">
                <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('investment-consulting.breadcrumb_investor_relations') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/investor-relations/investment-consulting">{{ __('investment-consulting.breadcrumb_open_account') }}</a>
            </li>
            @elseif(request()->is('*investor-relations/trading-schedule'))
            <li class="breadcrumb-item">
                <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('trading-schedule.breadcrumb_investor_relations') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/investor-relations/trading-schedule">{{ __('trading-schedule.breadcrumb_trading_schedule') }}</a>
            </li>
            @elseif(request()->is('*investor-relations/frequent-asked-questions'))
            <li class="breadcrumb-item">
                <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('frequent-asked-questions.breadcrumb_investor_relations') }}</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{$lang}}/investor-relations/frequent-asked-questions">{{ __('frequent-asked-questions.breadcrumb_faq') }}</a>
            </li>
            @elseif(request()->is('*form-literature'))
            <li class="breadcrumb-item">
                <a href="{{$lang}}/form-literature">{{ __('form-literature.breadcrumb_form') }} </a>
            </li>
            @endif
        </ol>
    </nav>
</div>