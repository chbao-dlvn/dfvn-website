@extends('layouts.app')
@section('title',  $page->seo_title ??$page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', $page->image ? env('APP_URL').$page->image : 'Daiichi Việt Nam')


@section('styles')
    @vite([
        'resources/frontend/sass/page/partials/_swiper-pagination.scss',
        'resources/frontend/sass/page/partials/_section-header.scss',
        'resources/frontend/sass/page/partials/_section-space.scss',
        'resources/frontend/sass/page/quy-dau-tu-mo-dfvn.scss',
        'resources/frontend/sass/page/partials/_news-block.scss',
        'resources/frontend/sass/page/partials/_item-news.scss',
        'resources/frontend/sass/page/partials/_bubble-active-slider.scss',
        'resources/frontend/sass/page/partials/_apply-now-btn.scss',
        'resources/frontend/sass/page/partials/_form-tuyen-dung.scss',
        'resources/frontend/sass/page/partials/_custom-select-option.scss',
        'resources/frontend/sass/page/tuyen-dung.scss',
    ])
@endsection

@section('content')

<div class="quy-dau-tu-mo-dfvn">

    <div>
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
                'title' => 'Quỹ đầu tư mở DFVN', //require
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

    </div>

    {{-- Pading 110/2 => 55 horizontal --}}
    <div class="container fund-management section-top">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center align-items-lg-start">
            <img src="{{ Vite::asset('resources/frontend/images/temp/quy-dau-tu-mo-dfvn.png') }}" class="img-fluid dfvn-logo" />
            <div class="d-flex flex-column fund-management__info">
                <p class="fund-management__msg m-0">
                    <q>{!! getSettingEdit('quy_dfvn_sec1_title') !!}</q>
                </p>
                <p class="fund-management__desc m-0">
                    {!! getSettingEdit('quy_dfvn_sec1_desc') !!}
                </p>
            </div>
        </div>
    </div>

    <div class="container itrust-info-wrapper section-top">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-center itrust-info-block">
            <div class="d-flex flex-column itrust-info-block__content">
                <h2 class="itrust-info-block__content__title m-0">{!! getSettingEdit('quy_dfvn_sec2_h2') !!}</h2>
                <p class="itrust-info-block__content__desc">{!! getSettingEdit('quy_dfvn_sec2_desc') !!}</p>
                <a class="itrust-info-block__content__view-detail" target="_blank" href="https://itrust.dfvn.com.vn/home">
                    Xem chi tiết
                    <div class="itrust-info-block__content__view-detail__icon">
                        @include('frontend.partials.svg.right-arrow')
                    </div>
                </a>
            </div>
            <div class="d-flex flex-column align-items-end itrust-info-block__photo align-self-end">
                <img src="{{ Vite::asset('resources/frontend/images/temp/dfvn-itrust-app.png') }}" class="" />
            </div>
        </div>
    </div>


      {{-- Ưu điểm nổi bật --}}
      <div class="container section-top reset-container-mobile">
        <div class="advantages-wrapper radius-24 position-relative bg-color-3">

            <div class="section-header text-center">
                <p class="section-header__subtitle mb-1 border-left">{!! getSettingEdit('quy_dau_tu_mo_sec3_desc') !!}</p>
                <h2 class="section-header__title mb-0">{!! getSettingEdit('quy_dau_tu_mo_sec3_title') !!}</h2>
            </div>
            <div class="outstanding-advantages__slider">
                <div class="swiper advantagesSwiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/loan')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('quy_dau_tu_mo_sec3_block_1_title') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('quy_dau_tu_mo_sec3_block_1_desc') !!}
                                </p>
                            </div>
                        </div>
                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/shield')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('quy_dau_tu_mo_sec3_block_2_title') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('quy_dau_tu_mo_sec3_block_2_desc') !!}
                                </p>
                            </div>
                        </div>
                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/bribery')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('quy_dau_tu_mo_sec3_block_3_title') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('quy_dau_tu_mo_sec3_block_3_desc') !!}
                                </p>
                            </div>
                        </div>

                        <div class="swiper-slide be-pattern h-100">
                            <div class="advantages-item d-flex flex-column justify-content-between align-items-center h-100 border border-white text-center">
                                <div class="advantages-item__icon d-flex flex-column justify-content-center align-items-center">
                                    @include('frontend/partials/lord-icon/arrow-1-rounded')
                                </div>
                                <p class="advantages-item__title">{!! getSettingEdit('quy_dau_tu_mo_sec3_block_4_title') !!}</p>
                                <p class="advantages-item__desc flex-grow-1">
                                    {!! getSettingEdit('quy_dau_tu_mo_sec3_block_4_desc') !!}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-pagination-add-on-product chance-experiment text-center d-xl-none"></div>
                </div>
            </div>

            <div class="extra-links">
                <a class="extra-links__item" href="">
                    <div class="extra-links__item__first-icon svg-all-white">
                        @include('frontend/partials/lord-icon/document')
                    </div>
                    <span>{!! getSettingEdit('quy_dfvn_extra_links_title1') !!}</span>
                    <div class="extra-links__item__last-icon">
                        @include('frontend.partials.svg.angles-right')
                    </div>
                </a>

                <a class="extra-links__item" href="">
                    <div  class="extra-links__item__first-icon svg-all-white">
                        @include('frontend/partials/lord-icon/doc-ok')
                    </div>
                    <span>{!! getSettingEdit('quy_dfvn_extra_links_title2') !!}</span>
                    <div  class="extra-links__item__last-icon">
                        @include('frontend.partials.svg.angles-right')
                    </div>
                </a>

            </div>

            <div class="d-flex justify-content-center text-center view-more-btn-wrapper">
                <a href="/an-toan-va-tich-luy-tai-chinh-5" class="dai-btn dfvn rounded-pil">
                    {!! getSettingEdit('quy_dfvn_extra_links_other') !!}
                </a>
            </div>

        </div>
    </div>

    <div class="container istrust-wrapper section-top">

        <div class="section-header text-center">
            <p class="section-header__subtitle mb-1 border-left">{!! getSettingEdit('quy_dfvn_istrust_title') !!}</p>
            <h2 class="section-header__title m-0">{!! getSettingEdit('quy_dfvn_istrust_h2') !!}</h2>
        </div>

        <div class="d-flex flex-column flex-md-row itrust-app-block">

            <div class="d-flex flex-column align-items-center itrust-app-block__feature order-2 order-md-1">
                <ul class="app-feature">
                    {!! getSettingEdit('quy_dfvn_istrust_list_note') !!}
                </ul>

                <img src="{{ Vite::asset('resources/frontend/images/cs/iTRUSTQR.gif') }}" class="img-fluid" width="78" />

                <div class="store-block">
                    <a href="" target="_blank">
                        <img src="{{ Vite::asset('resources/frontend/images/common/google-play.png') }}" class="img-fluid" width="100"/>
                    </a>
                    <a href="" target="_blank">
                        <img src="{{ Vite::asset('resources/frontend/images/common/apple-store.png') }}" class="img-fluid" width="100" />
                    </a>
                </div>
            </div>

            <div class="d-flex flex-column align-items-center justify-content-center flex-grow-1 order-1 order-md-2">
                <img src="{{ Vite::asset('resources/frontend/images/temp/dfvn-itrust-screenshot.png') }}" class="img-fluid app-screenshot" />
            </div>

        </div>
    </div>

    {{-- Contact form --}}
    <div class="section-top">
        @include('layouts.common.support-form', ['i_am' => true])
    </div>
</div>

@endsection

@push('scripts')

    @vite([
        'resources/frontend/js/page/partials/custom-select-option.js',
        'resources/frontend/js/page/quy-dau-tu-mo-dfvn.js',
        //'resources/frontend/js/page/tuyen-dung.js',
        //'resources/frontend/js/page/tuyen-dung-detail.js'
    ])

@endpush
