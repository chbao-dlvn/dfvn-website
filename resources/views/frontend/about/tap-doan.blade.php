@extends('layouts.app')
@section('title',  $page->seo_title ??$page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/tap-doan.scss',
    'resources/frontend/js/page/tap-doan.js',
    'resources/frontend/sass/page/partials/_swiper-pagination.scss',
    ])
@endsection

@section('content')

    @if($errors->any())
        @foreach($errors->getMessages() as $k => $error)
            <p style="color: red;">{{$k .' : '.$error[0]}}</p>
        @endforeach
    @endif

    {{--    Banner--}}
    @include('layouts/common/one-banner', $listBanner??[])

    {{--    End banner--}}
    <?php
    $breadcrumb = [
        [
            'title' => 'Về trang chủ', //require
            'name-route' => 'frontend.home', //require
            // 'params' => [], //option
            'disable' => false, //require
        ],
        [
            'title' => $page->name ?? 'Daiichi Việt Nam', //require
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
                                @include('frontend/partials/svg/circle-arrow-left')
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

    <section class="info">
        <div class="container">
            <div class="row">
                <p class="title-section-1">{!! getSettingEdit('tap_doan_sec1_info_desc1') !!}</p>

                <div class="col-12 col-md-5">
                    <div class="swap-img position-relative">
                        <div class="img-swap">
                            <img loading="lazy" title="{!! config('global.title_img_default') !!}" alt="{{ config('global.alt_default') }}" width="auto" height="auto" class="img-fluid d-none d-sm-block" src="{{ Vite::asset('resources/frontend/images/about/tap-doan-sec1.png') }}">
                            <img loading="lazy" title="{!! config('global.title_img_default') !!}" alt="{{ config('global.alt_default') }}" width="auto" height="auto" class="img-fluid d-block d-sm-none" src="{{ Vite::asset('resources/frontend/images/about/tap-doan-sec1.png') }}">
                            <div class="note position-absolute">
                                <p>{!! getSettingEdit('tap_doan_sec1_top') !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-7 product-quote mt-4 mt-md-0 photo-quote">
                    <h2 class="h-section title1">{!! getSettingEdit('tap_doan_sec1_info_title1') !!}</h2>

                    <p class="text-info-thanh-tuu">{!! getSettingEdit('tap_doan_sec1_info_tap_doan') !!}</p>

                    <h2 class="h-section title2">{!! getSettingEdit('tap_doan_sec1_info_title2') !!}</h2>
                    <div class="swap-items">
                        <div class="swap-items__swap num-1">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-299-coins-dollar.json') }}"
                                               trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('tap-doan_secnew16_item1_title') !!}</p>
                                <p class="description">{!! getSettingEdit('tap-doan_secnew16_item1_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-2">
                            <div class="swap-items__swap__content">
                                <div class="image">

                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-1010-department.json') }}"
                                               trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('tap-doan_secnew16_item2_title') !!}</p>
                                <p class="description">{!! getSettingEdit('tap-doan_secnew16_item2_desc') !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @if(!empty($listQuocGia))
        <section class="quoc-gia">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <p class="title-section">{!! getSettingEdit('tap_doan_sec2_desc') !!}</p>
                    <h2 class="h-section">{!! getSettingEdit('tap_doan_sec2_info_title') !!}</h2>
                </div>
            </div>
            <div class="row section-margin">
                <div class="col-lg-12">
                    <div class="swiper slide-quoc-gia">
                        <div class="swiper-wrapper">
                            @foreach($listQuocGia as $value)
                                <div class="swiper-slide">
                                <div class="item">
                                    <div class="flat">
                                        <img loading="lazy" title="{!! config('global.title_img_default') !!}" alt="{{ config('global.alt_default') }}" width="auto"
                                             height="auto" src="{{ $value->image }}">
                                    </div>
                                    <div class="content">
                                        <p class="title">{!! $value->title !!}</p>
                                        <p class="desc">{!! $value->description !!}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination-add-on-product"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    @if(!empty($dataCotMoc))
        <section class="detail">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <p class="title-section text-center">{!! getSettingEdit('tap_doan_sec_detail_desc') !!}</p>
                    <h2 class="h-section text-center">{!! getSettingEdit('tap_doan_sec_detail_title') !!}</h2>

                    <div class="timeline bg-color-3">
                        <div thumbsSlider="" class="swiper mySwiper">
                            <div class="swiper-wrapper">
                                @php
                                    $i = 0;
                                @endphp
                                @foreach($dataCotMoc as $k => $v)
                                    <div class="swiper-slide" data-slide-index="{{ $i }}">
                                        <p>{{ $k }}</p>
                                    </div>
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach
                            </div>
                        </div>
                        <div class="swiper mySwiper2">
                            <div class="swiper-wrapper">
                                @foreach($dataCotMoc as $k => $v)
                                    <div class="swiper-slide">
                                        @if(!empty($v))
                                            @foreach($v as $m => $n)
                                                <div class="item">
                                                    <div class="flat">
                                                        <img loading="lazy" title="{!! config('global.title_img_default') !!}" alt="{{ config('global.alt_default') }}" width="auto" height="auto"
                                                             src="{{ $n->image}}">
                                                    </div>
                                                    <div class="content">
                                                        <p class="desc">{!! $n->description !!}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="nav-swiper">
                                <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

@endsection
