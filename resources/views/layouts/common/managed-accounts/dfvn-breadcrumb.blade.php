<div class="group-header">
    <div class="block-region-header">
        <div class="block block-system block-system-breadcrumb-block">
            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}">{{ __('managed-accounts-at-a-glance.breadcrumb_home') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('managed-accounts-at-a-glance.breadcrumb_investment_solutions') }}</a>
                    </li>
                    @if($function == "why-you-need-it")
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/managed-accounts/why-you-need-it">{{ __('managed-accounts-why-you-need-it.why_you_need_it') }}</a>
                    </li>
                    @elseif($function == "features-and-benefits")
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/managed-accounts/features-and-benefits">{!! __('managed-accounts-features-and-benefits.breadcrumb_features_benefits') !!}</a>
                    </li>
                    @elseif($function == "fund-performance")
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/managed-accounts/fund-performance">{{ __('managed-accounts-fund-performance.breadcrumb_fund_performance') }}</a>
                    </li>
                    @elseif($function == "how-to-apply")
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investment-solutions/managed-accounts/how-to-apply">{{ __('managed-accounts-how-to-apply.how_to_apply') }}</a>
                    </li>
                    @endif
                </ol>
            </nav>
        </div>
    </div>
</div>