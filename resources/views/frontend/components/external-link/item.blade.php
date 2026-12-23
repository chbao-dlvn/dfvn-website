<a rel="nofollow" target="_blank" href="{{ $link }}" class="external-link-item be-pattern d-flex flex-row justify-content-between align-items-center {{ $class }}">
    <div class="d-flex flex-row align-items-center">
        <div class="external-link-item__leading-icon rounded-circle bg-white p-1 d-flex justify-content-center align-items-center">
{{--           @include($icon)--}}
            @include($icon)
        </div>
        <div class="">{{ __($title) }}</div>
    </div>
    <div class="external-link-item__circle-arrow rounded-circle d-flex align-items-center justify-content-center">
        @include('frontend.partials.svg.right-arrow')
    </div>
</a>


