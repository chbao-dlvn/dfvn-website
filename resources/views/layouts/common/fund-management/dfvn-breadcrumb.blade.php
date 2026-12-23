<div class="group-header">
    <div class="block-region-header">
        <div class="block block-system block-system-breadcrumb-block">
            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ $lang }}/">{{ __('common.breadcrumb.home') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ $lang }}/investment-solutions/managed-accounts/at-a-glance">{{ __('common.breadcrumb.investment_solutions') }}</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/overview">{{ __('common.breadcrumb.fund_management') }}</a>
                    </li>
                    @if($function == "overview")
                    <li class="breadcrumb-item">
                        <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/overview">{{ __('common.breadcrumb.fund_management') }}</a>
                    </li>
                    @else
                        <li class="breadcrumb-item">
                            <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/overview">{{ __('common.breadcrumb.fund_overview_'.$fund) }}</a>
                        </li>
                        @if($function == "fund-performance")
                        <li class="breadcrumb-item">
                            <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/fund-performance">{{ __('common.breadcrumb.fund_performance') }}</a>
                        </li>
                        @elseif($function == "fund-reports")
                        <li class="breadcrumb-item">
                            <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/fund-reports">{{ __('common.breadcrumb.fund_reports') }}</a>
                        </li>
                        @endif
                    @endif
                </ol>
            </nav>
        </div>
    </div>
</div>