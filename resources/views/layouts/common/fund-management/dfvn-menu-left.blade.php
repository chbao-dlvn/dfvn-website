<div class="group-left memberfund">
    <div class="block-region-left">
        <nav role="navigation" aria-labelledby="-menu" class="block block-menu navigation menu--fund-management">
            <div class="fundmanagement">
                <ul class="clearfix">
                    <li><a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/overview" title="{{ __('common.menuleft.overview') }}" @if($function == "overview") class="is-active" @endif>{{ __('common.menuleft.overview') }}</a></li>
                    <li><a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/fund-performance" title="{{ __('common.menuleft.fund-performance') }}" @if($function == "fund-performance") class="is-active" @endif>{{ __('common.menuleft.fund-performance') }}</a></li>
                    @if($fund !== "dfvn-emf")
                    <li>
                        <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/investor-guide/normal-investment" title="{{ __('common.menuleft.investment-guide') }}" >{{ __('common.menuleft.investment-guide') }}</a>
                        <ul>
                            <li>
                                <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/investor-guide/normal-investment" title="{{ __('common.menuleft.normal-investment') }}" @if($function == "normal-investment") class="is-active" @endif>{{ __('common.menuleft.normal-investment') }}</a>
                            </li>
                            <li>
                                <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/investor-guide/trading-guide" title="{{ __('common.menuleft.trading-guide') }}" @if($function == "trading-guide") class="is-active" @endif>{{ __('common.menuleft.trading-guide') }}</a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/sip-scheme" title="{{ __('common.menuleft.sip-scheme') }}" @if($function == "sip-scheme") class="is-active" @endif>{{ __('common.menuleft.sip-scheme') }}</a>
                    </li>
                    @endif
                    <li>
                        <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/fund-documents" title="{{ __('common.menuleft.fund-documents') }}" @if($function == "fund-documents") class="is-active" @endif>{{ __('common.menuleft.fund-documents') }}</a>
                    </li>
                    <li>
                        <a href="{{ $lang }}/investment-solutions/fund-management/{{ $fund }}/fund-reports" title="{{ __('common.menuleft.fund-reports') }}" @if($function == "fund-reports") class="is-active" @endif>{{ __('common.menuleft.fund-reports') }}</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>