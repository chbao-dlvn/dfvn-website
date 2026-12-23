<div class="group-header">
    <div class="block-region-header">
        <div class="block block-system block-system-breadcrumb-block">
            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}">{{ __('investment-consulting-at-a-glance.breadcrumb_home') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('investment-consulting-at-a-glance.breadcrumb_investment_solutions') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/investment-consulting/at-a-glance">{{ __('investment-consulting-at-a-glance.breadcrumb_investment_consulting') }}</a>
                    </li>
                    @if($function == "why-you-need-it")
                    <li class="breadcrumb-item">
                        <a href="/investment-solutions/investment-consulting/why-you-need-it">{{ __('investment-consulting-why-you-need-it.breadcrumb_why_you_need_it') }}</a>
                    </li>
                    @elseif($function == "features-and-benefits")
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/investment-consulting/investment-consulting-features-and-benefits">{{ __('investment-consulting-features-and-benefits.breadcrumb_features_and_benefits') }}</a>
                    </li>
                    @elseif($function == "performance")
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/investment-consulting/performance">{{ __('investment-consulting-performance.breadcrumb_performance') }}</a>
                    </li>
                    @elseif($function == "how-to-apply")
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/investment-consulting/how-to-apply">{{ __('investment-consulting-how-to-apply.breadcrumb_how_to_apply') }}</a>
                    </li>
                    @endif
                    
                </ol>
            </nav>
        </div>
    </div>
</div>