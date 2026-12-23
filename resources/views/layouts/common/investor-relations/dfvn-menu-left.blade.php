<div class="group-left memberfund">
    <div class="block-region-left">
        <nav role="navigation" class="block block-menu navigation menu--information-disclosure">
            <div class="information-disclosure-menu">
                <ul class="clearfix">
                    <li>
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn" class="{{ request()->is('*investor-relations/information-disclosure/dfvn') ? 'is-active' : '' }}">{{ __('information-disclosure-dfvn.dfvn') }}</a>
                    </li>
                    <li>
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn-caf" class="{{ request()->is('*investor-relations/information-disclosure/dfvn-caf') ? 'is-active' : '' }}">{{ __('information-disclosure-dfvn.dfvn_caf') }}</a>
                    </li>
                    <li>
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn-fix" class="{{ request()->is('*investor-relations/information-disclosure/dfvn-fix') ? 'is-active' : '' }}">{{ __('information-disclosure-dfvn.dfvn_fix') }}</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>