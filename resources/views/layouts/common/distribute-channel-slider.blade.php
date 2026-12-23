
{{--######################--}}
{{--Inlude CSS and JS of the slider in the view contain this slider--}}
{{--######################--}}
@if(!empty(getListDoiTac()))
<div class="distribute-channel be-pattern">
    <div class="distribute-channel__header">
        @if(isset($title))
            <h2 class="h-section text-center {{ $class??'' }}">{!! getSettingEdit($title) !!}</h2>
        @endif

        @if(isset($description))
            <p class="title-section text-center desc">{!! getSettingEdit($description) !!}</p>
        @endif
    </div>

    <div class="distribute-channel__slider position-relative bg-white radius-24">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                @foreach($dataSlide as $value)
                    @if($value !== "")
                        <div class="swiper-slide">
                            <img loading="lazy" title="{!! config('global.title_img_default') !!}" alt="{{ config('global.alt_default') }}" width="auto" height="auto"
                                 src="{{ $value }}">
                        </div>
                    @endif
                @endforeach
            </div>

        </div>
        <div class="swiper-pagination"></div>
    </div>
</div>
@endif
