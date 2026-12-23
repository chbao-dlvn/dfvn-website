<div class="text-center">
    <h2 class="section-header__title m-0">{!!  isset($title) ? getSettingEdit($title) : 'Hình ảnh nổi bật'  !!}</h2>
    <p class="section-header__subtitle m-0">{!! isset($subtitle) ? getSettingEdit($subtitle) : 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.'  !!}</p>
    <div class="swiper slide-up-active-center-slider">
        <div class="swiper-wrapper">
            @foreach ($slides as $slide)
            <div class="swiper-slide">
                <img loading="lazy" title="{!! config('global.title_img_default') !!}" alt="{{ config('global.alt_default') }}" width="auto" height="auto"
                     src="{{ $slide }}" class="img-fluid" />
            </div>
            @endforeach
        </div>
        {{-- <div class="text-center swiper-pagination-product"></div> --}}
        <div class="center-navigation-arrow">
            <div class="swiper-button-prev me-3">
                {{-- @include('frontend.partials.svg.qvcstd-arrow-left') --}}
            </div>
            <div class="swiper-button-next ms-3">
                {{-- @include('frontend.partials.svg.qvcstd-arrow-right') --}}
            </div>
        </div>
      </div>
</div>


