@extends('layouts.app')
@section('title',  $data->seo_title ?? $data->name ?? 'Daiichi Việt Nam' )
@section('description', $data->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $data->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$data?->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/partials/_swiper-pagination.scss',
        'resources/frontend/sass/page/partials/_section-header.scss',
        'resources/frontend/sass/page/partials/_section-space.scss',
        'resources/frontend/sass/page/landing-page-tuyen-dung.scss',
        //'resources/frontend/sass/page/partials/_custom-select-option.scss',
        'resources/frontend/sass/page/partials/_news-block.scss',
        'resources/frontend/sass/page/partials/_item-news.scss',
        'resources/frontend/sass/page/partials/_bubble-active-slider.scss',
        'resources/frontend/sass/page/partials/_apply-now-btn.scss',
        'resources/frontend/sass/page/partials/_form-tuyen-dung.scss',
        'resources/frontend/sass/page/tuyen-dung.scss',
    ])

    <style>
    /*for temporary style on dev*/
    </style>

@endsection

@section('content')

<div class="ldp-tuyen-dung-banner">

    @include('layouts.common.one-banner', $banner)

    <?php
    $breadcrumb = [
        [
            'title' => 'Về trang chủ', //require
            'name-route' => 'frontend.home', //require
            // 'params' => [], //option
            'disable' => false, //require
        ],
        [
            'title' => 'Chương trình “Quản Trị Viên” tài năng 2023', //require
            'name-route' => 'frontend.about', //require
            'params' => [
                'about' => Lang::get('routes.about'),
            ],
            'disable' => true, //require
        ],
    ];
    ?>

    <div class="container custom-breadcrumb for-product-overview d-block d-lg-none">
        <div class="row">
            <div class="col-12">
                <ul class="breadcrumb mb-0 mobile d-flex align-items-center">
                    @foreach ($breadcrumb as $k => $item)
                        <li class="breadcrumb-item d-flex {{ $item['disable'] ? 'active' : '' }}">
                            @if ($k === 0)
                                @include('frontend.partials.svg.circle-arrow-left')
                            @endif

                            @if ($item['disable'])
                                {{ $item['title'] }}
                                @if ($k <= count($breadcrumb) - 2)
                                    /
                                @endif
                            @else
                                <a
                                    href="{{ isset($item['params']) ? route($item['name-route'], $item['params']) : route($item['name-route']) }}">
                                    {{ $item['title'] }}
                                    @if ($k < count($breadcrumb))
                                        /
                                    @endif
                                </a>
                            @endif

                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    {{-- Ưu điểm nổi bật --}}
    <div class="container section-top reset-container-mobile">
        <div class="advantages-wrapper bg-color-3 radius-24 position-relative">

            <div class="section-header text-center">
                <h2 class="section-header__title m-0">{!! getSettingEdit('ldp_tuyen_dung_sec1_title') !!}</h2>
                <p class="section-header__subtitle m-0">{!! getSettingEdit('ldp_tuyen_dung_sec1_desc') !!}</p>
            </div>
            <div class="outstanding-advantages__slider">
                <div class="swiper advantagesSwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/downtown')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('ldp_tuyen_dung_sec1_moi_truong') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('ldp_tuyen_dung_sec1_moi_truong_desc') !!}
                                </p>
                            </div>
                        </div>
                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/rocket')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('ldp_tuyen_dung_sec1_phat_trien') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('ldp_tuyen_dung_sec1_phat_trien_desc') !!}
                                </p>
                            </div>
                        </div>
                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/internship')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('ldp_tuyen_dung_sec1_viec_lam') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('ldp_tuyen_dung_sec1_viec_lam_desc') !!}
                                </p>
                            </div>
                        </div>

                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/loan')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('ldp_tuyen_dung_sec1_muc_luong') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('ldp_tuyen_dung_sec1_muc_luong_desc') !!}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination-add-on-product chance-experiment text-center d-xl-none"></div>
                </div>
            </div>

        </div>
    </div>

    <div class="container section-top text-center">
        <picture class="">
            {!! getSettingEdit('ldp_tuyen_dung_secpromotion_image_banner',['alt'=> 'promotion' ,'class' => 'img-fluid promotion-banner']) !!}
        </picture>

    </div>

    <div class="section-solution">
        <div class="container">
            <div class="swap-content position-relative">
                <h2 class="text-center h-section">{!! getSettingEdit('ldp_tuyen_dung_sec2_title') !!}</h2>
                <div class="tab-container d-flex justify-content-center">
                    <ul class="nav" id="tabbar" role="tablist">
                        <li class="nav__item">
                            <a class="tab-title active" id="all-tab" data-bs-toggle="tab" href="#all-tab-pane"
                            role="tab" aria-controls="all-tab-pane" aria-selected="true">Tất cả</a>
                        </li>
                        @foreach($option as $val)
                            <li class="nav__item">
                                <a class="tab-title" id="js-{{$val['detail'][0]['options_id']}}-tab" data-bs-toggle="tab" href="#js-{{$val['detail'][0]['options_id']}}-tab-pane"
                                   role="tab" aria-controls="js-{{$val['detail'][0]['options_id']}}-tab-pane" aria-selected="false">{{$val['detail'][0]['name']}}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Content tab --}}

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="all-tab-pane" role="tabpanel" aria-labelledby="all-tab"
                        tabindex="0">
                        <div class="small-screen-slice">
                            <div class="swiper giai-phap-bao-hiem">
                                <div class="swiper-wrapper">

                                    @foreach($optionAll as $k => $v)
                                        <div class="swiper-slide radius-24">
                                            @include('layouts.common.item-tuyen-dung-landing-page',['importCssJs' => $k == 0 ? true : false])
                                        </div>
                                    @endforeach

                                </div>

                                <div class="swiper-pagination-add-on-product text-center d-block d-md-none"></div>

                            </div>
                        </div>
                    </div>
                    @foreach($option as $val)
                        <div class="tab-pane fade" id="js-{{$val['detail'][0]['options_id']}}-tab-pane" role="tabpanel" aria-labelledby="js-{{$val['detail'][0]['options_id']}}-tab"
                             tabindex="0">

                            <div class="small-screen-slice">
                                <div class="swiper giai-phap-bao-hiem">
                                    <div class="swiper-wrapper">
                                        @foreach($val['list'] as $v)
                                            <div class="swiper-slide radius-24">
                                                @include('layouts.common.item-tuyen-dung-landing-page',['importCssJs' => false])
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="swiper-pagination-add-on-product text-center d-block d-md-none"></div>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4 mt-sm-0">
                    <a href="{{ route('frontend.tuyendung_listing_landing_page', ['tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')]) }}"
                    class="dai-btn product-overview">
                        Xem tất cả
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container section-top quy-trinh-tuyen-dung">
        <div class="section-header text-center">
            <h2 class="section-header__title m-0">{!! getSettingEdit('ldp_tuyen_dung_sec3_title') !!}</h2>
            <p class="section-header__subtitle m-0">{!! getSettingEdit('ldp_tuyen_dung_sec3_desc') !!}</p>
        </div>
        <div class="text-center quy-trinh-tuyen-dung__banner">
            {!! getSettingEdit('ldp_tuyen_dung_sec3_image_banner',['alt'=> 'promotion' ,'class' => 'img-fluid']) !!}
        </div>
    </div>

    <div class="container section-top">
        <div class="section-header text-center">
            <h2 class="section-header__title m-0">{!! getSettingEdit('ldp_tuyen_dung_sec4_title') !!}</h2>
            <p class="section-header__subtitle m-0">{!! getSettingEdit('ldp_tuyen_dung_sec4_desc') !!}</p>
        </div>
        <div class="testimonial-slider">
            <div class="swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="d-flex flex-column align-items-center">
                            <div class="testimonial-dialog">
                                <p class="testimonial-dialog__msg">
                                    <q>{!! getSettingEdit('ldp_tuyen_dung_sec4_item1_desc') !!}</q>
                            </p>
                            </div>
                            <div class="d-flex flex-row align-items-center testimonial-owner">
                                {!! getSettingEdit('ldp_tuyen_dung_sec4_item1_image',['alt'=> 'person' ,'class' => 'testimonial-owner__avatar']) !!}
                                <div class="d-flex flex-column">
                                    <p class="testimonial-owner__name">{!! getSettingEdit('ldp_tuyen_dung_sec4_item1_name') !!}</p>
                                    <p class="testimonial-owner__position">{!! getSettingEdit('ldp_tuyen_dung_sec4_item1_position') !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="d-flex flex-column align-items-center">
                            <div class="testimonial-dialog">
                                <p class="testimonial-dialog__msg"><q>{!! getSettingEdit('ldp_tuyen_dung_sec4_item2_desc') !!}</q>
                            </p>
                            </div>
                            <div class="d-flex flex-row align-items-center testimonial-owner">
                                {!! getSettingEdit('ldp_tuyen_dung_sec4_item2_image',['alt'=> 'person' ,'class' => 'testimonial-owner__avatar']) !!}
                                <div class="d-flex flex-column">
                                    <p class="testimonial-owner__name">{!! getSettingEdit('ldp_tuyen_dung_sec4_item2_name') !!}</p>
                                    <p class="testimonial-owner__position">{!! getSettingEdit('ldp_tuyen_dung_sec4_item2_position') !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="d-flex flex-column align-items-center">
                            <div class="testimonial-dialog">
                                <p class="testimonial-dialog__msg">
                                    <q>{!! getSettingEdit('ldp_tuyen_dung_sec4_item3_desc') !!}</q>
                                </p>
                            </div>
                            <div class="d-flex flex-row align-items-center testimonial-owner">
                                {!! getSettingEdit('ldp_tuyen_dung_sec4_item3_image',['alt'=> 'person' ,'class' => 'testimonial-owner__avatar']) !!}
                                <div class="d-flex flex-column">
                                    <p class="testimonial-owner__name">{!! getSettingEdit('ldp_tuyen_dung_sec4_item3_name') !!}</p>
                                    <p class="testimonial-owner__position">{!! getSettingEdit('ldp_tuyen_dung_sec4_item3_position') !!}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-pagination-add-on-product dialog-swiper text-center"></div>

            </div>

        </div>
    </div>

    @if(!empty($listSlideAlbum))
    <div class="container section-top ldp-tuyen-dung-bubble-slider">
        <div class="section-wrapper">
            @include('layouts.common.bubble-active-slider',[
                "slides" => $listSlideAlbum,
                'title' => 'ldp_tuyen_dung_sec5_title',
                'subtitle' => 'ldp_tuyen_dung_sec5_subtitle'
            ])
        </div>
    </div>
    @endif

    <div id="anchor-form-tuyen-dung"></div>

    <div class="section-content">
        <div class="container">
            <div class="">
                <div class="row">
                    <div class="col-sm-10 col-lg-6 m-auto">
                        @include('layouts.common.form-tuyen-dung',[
                            'title' => 'Nộp hồ sơ',
                            'anchor' => 'anchor-form-tuyen-dung'
                        ])
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layouts.common.apply-now-btn', [
    'page_class' => 'landing-page-tuyen-dung'
])

@endsection

@push('scripts')

    @vite([
        'resources/frontend/js/page/partials/custom-select-option.js',
        'resources/frontend/js/page/landing-page-tuyen-dung.js',
        'resources/frontend/js/page/tuyen-dung.js',
        'resources/frontend/js/page/tuyen-dung-detail.js'
    ])

@endpush
