@push('styles')
    @vite([
        "resources/frontend/sass/page/partials/_slide-banner.scss",
    ])
@endpush
<div class="slide-banner swiper">
    <div class="swiper-wrapper">
        @foreach($data as $value)
            <div class="swiper-slide">
                <div onclick='window.location="{{ $value['link']??'#' }}"' class="one-banner cursor-pointer home position-relative" style="background-image: url('{{$value['image']['image-bg']}}')">
                    <?php $classImg = isset($value['image']['class']) ? $value['image']['class']:''?>
                    <div class="one-banner__img-wrapper  h-100 m-auto">
                        <picture class="d-flex flex-row justify-content-end align-items-end h-100">
                            @if(isset($value['image']['src-mobile']))
                                <source media="(min-width: 768px)" srcset="{{ $value['image']['src'] }}" />
                            @endif
                            <img width="auto" height="auto" class="img-fluid {{ $classImg }}" src="{{ isset($value['image']['src-mobile']) ? $value['image']['src-mobile'] : $value['image']['src'] }}" alt="">
                        </picture>
                    </div>
                    <div class="content">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-12">
                                    @if(isset($value['content']['title-1']))
                                        <p class="title-1">{{ $value['content']['title-1'] }}</p>
                                    @endif

                                    @if(isset($value['content']['title-2']))
                                        @if(isset($value['h1']) && $value['h1'] )
                                            <h1 class="title-2">{!!  $value['content']['title-2']  !!}</h1>
                                        @else
                                            <p class="title-2">{!! $value['content']['title-2']  !!}</p>
                                        @endif
                                    @endif

                                    @if(isset($value['content']['desc']))
                                        <p class="desc">{{ $value['content']['desc'] }}</p>
                                    @endif

                                    @if(isset($value['link']))
                                        <a href="{{ $value['link'] }}">
                                            @include('frontend/partials/svg/long-arrow-right')
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="swiper-pagination-banner"></div>
</div>

@push('scripts')
    @vite([
        "resources/frontend/js/page/partials/slide-banner.js"
    ])
@endpush
