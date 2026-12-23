@extends('layouts.app')
@section('title',  $data->seo_title ??$data->name ?? 'Daiichi Việt Nam' )
@section('description', $data->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $data->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$data->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/partials/_distribute-channel-slider.scss',
        'resources/frontend/sass/page/about.scss',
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
    @include('layouts/common/one-banner', $banner)

    <?php
    $breadcrumb = [
        [
            'title' => 'Về trang chủ', //require
            'name-route' => 'frontend.home', //require
            // 'params' => [], //option
            'disable' => false, //require
        ],
        [
            'title' => 'Về chúng tôi', //require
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
{{--    End banner--}}

    <div class="section-philosophy">
        <div class="container">
            @mobile
                <h2 class="h-section d-block d-md-none">{!! getSettingEdit('about_sec1_title') !!}</h2>
            @endmobile
            <div class="row">
                <div class="col-md-5">
                    <div class="swap-img position-relative">
                        <div class="img-swap">
                            <img loading="lazy" title="{!! config('global.title_img_default') !!}" width="auto" height="auto" alt="{{ config('global.alt_default') }}" class="img-fluid d-none d-sm-block" src="{{ Vite::asset('resources/frontend/images/about/sec-desk.png') }}">
                            <img loading="lazy" title="{!! config('global.title_img_default') !!}" width="auto" height="auto" alt="{{ config('global.alt_default') }}" class="img-fluid d-block d-sm-none" src="{{ Vite::asset('resources/frontend/images/about/sec-2.png') }}">
                            <div class="note position-absolute">
                                <p>{!! getSettingEdit('about_sec1_top') !!}</p>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-md-7 pe-lg-0">
                    <h2 class="h-section d-none d-md-block">{!! getSettingEdit('about_sec1_title') !!}</h2>
                    <p class="desc">
                        {!! getSettingEdit('about_sec1_mota') !!}
                    </p>

                    <div class="logo-about">
                        <div class="d-flex item align-items-center">
                            <div class="flex-shrink-0">
                                @include('frontend.components.lazay.image',[
                                    'class' => 'img-fluid logo-1',
                                    'src' => Vite::asset('resources/frontend/images/about/news-logo.png'),
                                    'alt' => 'logo-about'
                                ])
                            </div>
                            <div class="flex-grow-1 ms-2 ms-lg-4 top-c">
                                <h3><a href="{{ route('frontend.tap_doan', ['tap_doan' => Lang::get('routes.tap_doan')]) }}">{!! getSettingEdit('about_sec1_tapdoan') !!} @include('frontend/partials/svg/circle-arrow')</a></h3>
                            </div>
                        </div>
                        <div class="d-flex item item-2 align-items-center">
                            <div class="flex-shrink-0">
                                @include('frontend.components.lazay.image',[
                                    'class' => 'img-fluid logo-2',
                                    'src' => Vite::asset('resources/frontend/images/about/logo-about-1.png'),
                                    'alt' => 'logo-about'
                                ])
                            </div>
                            <div class="flex-grow-1 ms-2 ms-lg-4 top-c">
                                <h3><a class="row-2 bg-color-1" href="{{ route('frontend.about', ['about'=> Lang::get('routes.about')]) }}">{!! getSettingEdit('about_sec1_daiichi') !!}</a></h3>
                            </div>
                        </div>
                        <div class=" d-flex align-items-center item-child child-1">
                            <div class="flex-shrink-0">
                                @include('frontend.components.lazay.image',[
                                    'class' => 'img-fluid logo-3',
                                    'src' => Vite::asset('resources/frontend/images/about/logo-about-2.png'),
                                    'alt' => 'logo-about-2'
                                ])
                            </div>
                            <div class="flex-grow-1 ms-2 ms-lg-3">
                                <h4><a href="{{ route('frontend.dfvn', ['dfvn' => Lang::get('routes.dfvn')]) }}">{!! getSettingEdit('about_sec1_dfvn') !!} @include('frontend/partials/svg/circle-arrow')</a></h4>
                            </div>
                        </div>
                        <div class=" d-flex align-items-center item-child child-2">
                            <div class="flex-shrink-0">
                                @include('frontend.components.lazay.image',[
                                    'class' => 'img-fluid logo-4',
                                    'src' => Vite::asset('resources/frontend/images/about/logo-about-3.png'),
                                    'alt' => 'logo-about-2'
                                ])
                            </div>
                            <div class="flex-grow-1 ms-2 ms-lg-3">
                                <h4><a href="{{ route('frontend.quy_vi_cuoc_song_tuoi_dep', ['quy_vi_cuoc_song_tuoi_dep'=> Lang::get('routes.quy_vi_cuoc_song_tuoi_dep')]) }}">{!! getSettingEdit('about_sec1_quy') !!} @include('frontend/partials/svg/circle-arrow')</a></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-prize">
        <div class="container">
            <div class="row">
                <div class="col-md-7 order-2 order-md-1">
                    <p class="title-section d-none d-md-block">{!! getSettingEdit('about_sec2_description') !!}</p>
                    <h2 class="h-section d-none d-md-block">{!! getSettingEdit('about_sec2_title') !!}</h2>

                    <ul class="list-prize">
                        {!! getSettingEdit('about_sec2_list_thanhtuu') !!}
                    </ul>
                    <div class="w-100 text-center text-lg-start">
                        <a href="{{ route('frontend.thanh_tuu', ['thanh_tuu' => Lang::get('routes.thanh_tuu')]) }}" class="dai-btn">Xem tất cả</a>
                    </div>

                </div>
                <div class="col-md-5 position-relative order-1 order-md-2">
                    @mobile
                        <p class="title-section d-block d-md-none">{!! getSettingEdit('about_sec2_description') !!}</p>
                        <h2 class="h-section d-block d-md-none">{!! getSettingEdit('about_sec2_title') !!}</h2>
                    @endmobile
                    @if(!empty($slide))
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" alt="{{ config('global.alt_default') }}" class="cup d-none d-md-block position-absolute" src="{{ Vite::asset('resources/frontend/images/about/cup.webp') }}">
                        <div class="swiper slide-prize">
                            <div class="swiper-wrapper">
                                @foreach($slide as $value)
                                    <div class="swiper-slide">
                                        <img loading="lazy" title="{!! config('global.title_img_default') !!}" width="auto" height="auto" alt="{{ config('global.alt_default') }}"
                                             src="{{ $value->image }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="swiper-pagination-prize text-center"></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <section class="sec-16-year">
        <div class="container">
            <h2 class="h-section text-center">{!! getSettingEdit('about_secnew16_desc') !!}</h2>
            <p class="title-section text-center border-0">{!! getSettingEdit('about_secnew16_title') !!}</p>
            <div class="row">
                <div class="col-md-10 m-auto">
                    <div class="swap-items swap-desk d-none d-md-block position-relative">
                        <div class="swap-items__swap num-1">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('/vendor/lordicon/wired-outline-53-location-pin-on-round-map.json') }}"
                                               trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('about_secnew16_item1_title') !!}</p>
                                <p class="description">{!! getSettingEdit('about_secnew16_item1_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-2">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-269-avatar-female.json') }}"
                                               trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('about_secnew16_item2_title') !!}</p>
                                <p class="description">{!! getSettingEdit('about_secnew16_item2_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-3">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-277-male-female.json') }}"
                                               trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('about_secnew16_item3_title') !!}</p>
                                <p class="description">{!! getSettingEdit('about_secnew16_item3_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-4">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-694-intern-male.json') }}"
                                               trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('about_secnew16_item4_title') !!}</p>
                                <p class="description">{!! getSettingEdit('about_secnew16_item4_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-5">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-484-two-buildings.json') }}"
                                               trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('about_secnew16_item5_title') !!}</p>
                                <p class="description">{!! getSettingEdit('about_secnew16_item5_desc') !!}</p>
                            </div>
                        </div>
                    </div>
                    <div class="swap-items swap-mobile d-block d-md-none position-relative">
                        <div class="swiper slide-intro">
                            <div class="swiper-wrapper">

                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-1010-department.json') }}"
                                                       trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('about_secnew16_item1_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('about_secnew16_item1_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-269-avatar-female.json') }}"
                                                       trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('about_secnew16_item2_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('about_secnew16_item2_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-277-male-female.json') }}"
                                                       trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('about_secnew16_item3_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('about_secnew16_item3_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-694-intern-male.json') }}"
                                                       trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('about_secnew16_item4_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('about_secnew16_item4_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-484-two-buildings.json') }}"
                                                       trigger="hover" target=".swap-items__swap__content" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('about_secnew16_item5_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('about_secnew16_item5_desc') !!}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-pagination-add-on-product text-center d-block d-md-none"></div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <section class="sec-hoi-dong">
        <div class="container">
            <h2 class="h-section text-center">{!! getSettingEdit('about_sec_hoidong_title') !!}</h2>
            <p class="title-section text-center border-0">{!! getSettingEdit('about_sec_hoidong_desc') !!}</p>
            <div class="row">
                <div class="col-md-12">
                    <div class="swap-hoi-dong d-none d-lg-grid">
                        <div class="item">
                            {!! getSettingEdit('about_sec_hoidong_item1_hoi_dong',['alt'=> 'hoi-dong-1' ,'class' => 'img-fluid img-hoidong']) !!}
                            <div class="item-content">
                                <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item1_chucvu') !!}</p>
                                <p class="name">{!! getSettingEdit('about_sec_hoidong_item1_name') !!}</p>
                                <ul>
                                    {!! getSettingEdit('about_sec_hoidong_item1_list') !!}
                                </ul>
                            </div>
                        </div>
                        <div class="item">
                            {!! getSettingEdit('about_sec_hoidong_item2_hoi_dong',['alt'=> 'hoi-dong-2' ,'class' => 'img-fluid img-hoidong']) !!}
                            <div class="item-content">
                                <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item2_chucvu') !!}</p>
                                <p class="name">{!! getSettingEdit('about_sec_hoidong_item2_name') !!}</p>
                                <ul>
                                    {!! getSettingEdit('about_sec_hoidong_item2_list') !!}
                                </ul>
                            </div>
                        </div>
                        <div class="item">
                            {!! getSettingEdit('about_sec_hoidong_item3_hoi_dong',['alt'=> 'hoi-dong-3' ,'class' => 'img-fluid img-hoidong']) !!}
                            <div class="item-content">
                                <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item3_chucvu') !!}</p>
                                <p class="name">{!! getSettingEdit('about_sec_hoidong_item3_name') !!}</p>
                                <ul>
                                    {!! getSettingEdit('about_sec_hoidong_item3_list') !!}
                                </ul>
                            </div>
                        </div>
                        <div class="item">
                            {!! getSettingEdit('about_sec_hoidong_item4_hoi_dong',['alt'=> 'hoi-dong-4' ,'class' => 'img-fluid img-hoidong']) !!}
                            <div class="item-content">
                                <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item4_chucvu') !!}</p>
                                <p class="name">{!! getSettingEdit('about_sec_hoidong_item4_name') !!}</p>
                                <ul>
                                    {!! getSettingEdit('about_sec_hoidong_item4_list') !!}
                                </ul>
                            </div>
                        </div>
                        <div class="item">
                            {!! getSettingEdit('about_sec_hoidong_item5_hoi_dong',['alt'=> 'hoi-dong-5' ,'class' => 'img-fluid img-hoidong']) !!}
                            <div class="item-content">
                                <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item5_chucvu') !!}</p>
                                <p class="name">{!! getSettingEdit('about_sec_hoidong_item5_name') !!}</p>
                                <ul>
                                    {!! getSettingEdit('about_sec_hoidong_item5_list') !!}
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="swap-hoi-dong-slide swiper d-block d-lg-none">
                        <div class="swiper-wrapper">
                            <div class="item swiper-slide">
                                {!! getSettingEdit('about_sec_hoidong_item1_hoi_dong',['alt'=> 'hoi-dong-1' ,'class' => 'img-fluid img-hoidong']) !!}
                                <div class="item-content">
                                    <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item1_chucvu') !!}</p>
                                    <p class="name">{!! getSettingEdit('about_sec_hoidong_item1_name') !!}</p>
                                    <ul>
                                        {!! getSettingEdit('about_sec_hoidong_item1_list') !!}
                                    </ul>
                                </div>
                            </div>
                            <div class="item swiper-slide">
                                {!! getSettingEdit('about_sec_hoidong_item2_hoi_dong',['alt'=> 'hoi-dong-2' ,'class' => 'img-fluid img-hoidong']) !!}
                                <div class="item-content">
                                    <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item2_chucvu') !!}</p>
                                    <p class="name">{!! getSettingEdit('about_sec_hoidong_item2_name') !!}</p>
                                    <ul>
                                        {!! getSettingEdit('about_sec_hoidong_item2_list') !!}
                                    </ul>
                                </div>
                            </div>
                            <div class="item swiper-slide">
                                {!! getSettingEdit('about_sec_hoidong_item3_hoi_dong',['alt'=> 'hoi-dong-3' ,'class' => 'img-fluid img-hoidong']) !!}
                                <div class="item-content">
                                    <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item3_chucvu') !!}</p>
                                    <p class="name">{!! getSettingEdit('about_sec_hoidong_item3_name') !!}</p>
                                    <ul>
                                        {!! getSettingEdit('about_sec_hoidong_item3_list') !!}
                                    </ul>
                                </div>
                            </div>
                            <div class="item swiper-slide">
                                {!! getSettingEdit('about_sec_hoidong_item4_hoi_dong',['alt'=> 'hoi-dong-4' ,'class' => 'img-fluid img-hoidong']) !!}
                                <div class="item-content">
                                    <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item4_chucvu') !!}</p>
                                    <p class="name">{!! getSettingEdit('about_sec_hoidong_item4_name') !!}</p>
                                    <ul>
                                        {!! getSettingEdit('about_sec_hoidong_item4_list') !!}
                                    </ul>
                                </div>
                            </div>
                            <div class="item swiper-slide">
                                {!! getSettingEdit('about_sec_hoidong_item5_hoi_dong',['alt'=> 'hoi-dong-5' ,'class' => 'img-fluid img-hoidong']) !!}
                                <div class="item-content">
                                    <p class="chuc-vu">{!! getSettingEdit('about_sec_hoidong_item5_chucvu') !!}</p>
                                    <p class="name">{!! getSettingEdit('about_sec_hoidong_item5_name') !!}</p>
                                    <ul>
                                        {!! getSettingEdit('about_sec_hoidong_item5_list') !!}
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-pagination-add-on-product text-center d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if(!empty($listBC))
        <div class="section-finance ">
            <div class="container text-center">
                <h2 class="h-section">{!! getSettingEdit('about_sec3_title') !!}</h2>
                <p class="title-section">{!! getSettingEdit('about_sec3_desscription') !!}</p>
                <div class="row r-custom">
                    @foreach($listBC as $k => $bc)
                        <div class="col-md-4">
                            <div class="item position-relative">
                                <div class="year position-absolute">Năm {{ $k }}</div>
                                <ul class="text-start">
                                    @foreach($bc as $m)
                                        <li><a target="_blank" href="{{ env('APP_URL'). '/'. $m['thumbnail'] }}">{{ $m['name'] }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('frontend.listing', [
                        'cateSlug' => 'bao-cao-tai-chinh',
                        'cateId'=> 32
                    ]) }}" class="dai-btn">Xem tất cả</a>
            </div>
        </div>
    @endif

    <div class="section-commitment">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <p class="title-section">{!! getSettingEdit('about_sec4_desscription') !!}</p>
                    <p class="h-section">{!! getSettingEdit('about_sec4_title') !!}</p>
                </div>
                <div class="col-lg-3 text-end align-self-center d-none d-lg-block">
                    <a href="{{ route('frontend.post', ['cateSlug' => 'tin-tuc']) }}" class="dai-btn">Xem tất cả</a>
                </div>
            </div>

            <div class="row r-2">
                <div class="col-lg-12">
                    <div class="d-md-flex justify-content-between box-swap">
                        <div class="c-quy swap cursor-pointer" onclick='window.location="{{ isAdmin() ? '#'  : route('frontend.quy_vi_cuoc_song_tuoi_dep', ['quy_vi_cuoc_song_tuoi_dep'=> Lang::get('routes.quy_vi_cuoc_song_tuoi_dep')]) }}"'>
                            @include('frontend.components.lazay.image',[
                                'class' => 'img-fluid img-tim',
                                'src' => Vite::asset('resources/frontend/images/home/tim.png')
                            ])
                            <p class="c-title">{!! getSettingEdit('about_sec4_item1_title') !!}</p>
                            <p class="c-desc">{!! getSettingEdit('about_sec4_item1_description') !!}</p>
                            <a href="{{ route('frontend.quy_vi_cuoc_song_tuoi_dep', ['quy_vi_cuoc_song_tuoi_dep'=> Lang::get('routes.quy_vi_cuoc_song_tuoi_dep')]) }}" class="btn-link">Xem chi tiết
                                @include('frontend/partials/svg/circle-arrow-big')
                            </a>
                        </div>
                        @if(!empty(get2News2Cate()))
                            @foreach(get2News2Cate() as $k => $news)
                                <div class="swap news">
                                    @include('layouts/common/item-news', ['data' => [
                                        'image' => $news->image,
                                        'class-image' => '',
                                        'content' => [
                                            'title-1' => $news->cate_name,
                                            'title-2' => $news->name,
                                            'publish_at' => date('d/m/Y', strtotime($news->published_at??''))
                                        ],
                                        'link' => route('frontend.post_detail', [
                                            'cateSlug' => $news->cate_alias,
                                            'cateId'=> $news->cate_id,
                                            'postSlug' => $news->alias,
                                            'postId' => $news->id
                                        ])
                                    ],'importCssJs' => $k === 0 ? true : false])
                                </div>
                            @endforeach
                        @endif
                    </div>

                </div>
                <div class="col-lg-3 text-center align-self-center d-block d-lg-none">
                    <a href="{{ route('frontend.post', ['cateSlug' => 'tin-tuc']) }}" class="dai-btn">Xem tất cả</a>
                </div>
            </div>
        </div>
    </div>

    <div class="section-distribution">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    @include('layouts.common.distribute-channel-slider',[
                        'title'=> 'about_sec5_title',
                        'description' => 'about_sec5_description',
                        'dataSlide' => getListDoiTac()
                    ])
                </div>
            </div>
        </div>
    </div>


@endsection
@push('scripts')
    @vite([
        'resources/frontend/js/page/about.js',
    ])
@endpush
