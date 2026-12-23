<div class="group-header">
    <div class="block-region-header">
        <div class="block block-system block-system-breadcrumb-block">
            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}">{{ __('information-disclosure-dfvn.breadcrumb.home') }} </a>
                    </li>
                    @if(request()->is('*investor-relations/information-disclosure/dfvn'))
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('information-disclosure-dfvn.breadcrumb.investor_relations') }} </a>
                    </li>
                    @elseif(request()->is('*investor-relations/information-disclosure/dfvn-caf'))
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('information-disclosure-dfvn.breadcrumb.investor_relations') }} </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('information-disclosure-dfvn.breadcrumb.information_disclosure') }} </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn-caf">{{ __('information-disclosure-dfvn.breadcrumb.information_disclosure_caf') }} </a>
                    </li>
                    @elseif(request()->is('*investor-relations/information-disclosure/dfvn-fix'))
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('information-disclosure-dfvn.breadcrumb.investor_relations') }} </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn">{{ __('information-disclosure-dfvn.breadcrumb.information_disclosure') }} </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{$lang}}/investor-relations/information-disclosure/dfvn-fix">{{ __('information-disclosure-dfvn.breadcrumb.information_disclosure_fix') }} </a>
                    </li>
                    @endif
                </ol>
            </nav>
        </div>
    </div>
</div>