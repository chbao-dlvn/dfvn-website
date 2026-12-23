@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/tuyen-dung.scss',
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
            'title' => 'Tuyển dụng', //require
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
    {{--    End banner--}}

    <section class="intro">
        <div class="container">
            <h2 class="h-section text-center">{!! getSettingEdit('tuyendung_sec1_title') !!}</h2>
            <p class="title-section text-center border-0">{!! getSettingEdit('tuyendung_sec1_description') !!}</p>
            <div class="row">
                <div class="col-md-12">
                    <div class="swap-items position-relative">
                        <div class="item">
                            @include('frontend.partials.svg.c')
                            <div class="behide-text">
                                {!! getSettingEdit('tuyendung_sec1_item1_note') !!}
                            </div>
                            <div class="note">
                                <p>{!! getSettingEdit('tuyendung_sec1_item1_title') !!}</p>
                            </div>
                        </div>
                        <div class="item">
                            @include('frontend.partials.svg.a')
                            <div class="behide-text">
                                {!! getSettingEdit('tuyendung_sec1_item2_note') !!}
                            </div>
                            <div class="note">
                                <p>{!! getSettingEdit('tuyendung_sec1_item2_title') !!}</p>
                            </div>
                        </div>
                        <div class="item">
                            @include('frontend.partials.svg.r')
                            <div class="behide-text">
                                {!! getSettingEdit('tuyendung_sec1_item3_note') !!}
                            </div>
                            <div class="note">
                                <p>{!! getSettingEdit('tuyendung_sec1_item3_title') !!}</p>
                            </div>
                        </div>
                        <div class="item">
                            @include('frontend.partials.svg.e')
                            <div class="behide-text">
                                {!! getSettingEdit('tuyendung_sec1_item4_note') !!}
                            </div>
                            <div class="note">
                                <p>{!! getSettingEdit('tuyendung_sec1_item4_title') !!}</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <section class="sec-16-year">
        <div class="container">
            <p class="title-section text-center border-0">{!! getSettingEdit('tuyendung_sec2_title') !!}</p>
            <h2 class="h-section text-center">{!! getSettingEdit('tuyendung_sec2_desc') !!}</h2>
            <div class="row">
                <div class="col-md-10 m-auto">
                    <div class="swap-items swap-desk d-none d-md-block position-relative">
                        <div class="swap-items__swap num-1">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-53-location-pin-on-round-map.json') }}"
                                               trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('tuyendung_sec2_item1_title') !!}</p>
                                <p class="description">{!! getSettingEdit('tuyendung_sec2_item1_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-2">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-269-avatar-female.json') }}"
                                               trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('tuyendung_sec2_item2_title') !!}</p>
                                <p class="description">{!! getSettingEdit('tuyendung_sec2_item2_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-3">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-277-male-female.json') }}"
                                               trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('tuyendung_sec2_item3_title') !!}</p>
                                <p class="description">{!! getSettingEdit('tuyendung_sec2_item3_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-4">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-694-intern-male.json') }}"
                                               trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('tuyendung_sec2_item4_title') !!}</p>
                                <p class="description">{!! getSettingEdit('tuyendung_sec2_item4_desc') !!}</p>
                            </div>
                        </div>
                        <div class="swap-items__swap num-5">
                            <div class="swap-items__swap__content">
                                <div class="image">
                                    <lord-icon src="{{ url('vendor/lordicon/wired-outline-484-two-buildings.json') }}"
                                               trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                               colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                    </lord-icon>
                                </div>
                                <p class="title">{!! getSettingEdit('tuyendung_sec2_item5_title') !!}</p>
                                <p class="description">{!! getSettingEdit('tuyendung_sec2_item5_desc') !!}</p>
                            </div>
                        </div>
                    </div>
                    <div class="swap-items swap-mobile d-block d-md-none position-relative">
                        <div class="swiper slide-intro">
                            <div class="swiper-wrapper">

                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-53-location-pin-on-round-map.json') }}"
                                                       trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('tuyendung_sec2_item1_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('tuyendung_sec2_item1_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-269-avatar-female.json') }}"
                                                       trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('tuyendung_sec2_item2_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('tuyendung_sec2_item2_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-277-male-female.json') }}"
                                                       trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('tuyendung_sec2_item3_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('tuyendung_sec2_item3_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-694-intern-male.json') }}"
                                                       trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('tuyendung_sec2_item4_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('tuyendung_sec2_item4_desc') !!}</p>
                                    </div>
                                </div>
                                <div class="swap-items__swap swiper-slide">
                                    <div class="swap-items__swap__content">
                                        <div class="image">
                                            <lord-icon src="{{ url('vendor/lordicon/wired-outline-484-two-buildings.json') }}"
                                                       trigger="hover" target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                       colors-hover="primary:#ffffff,secondary:#ffffff" style="width:44px;height:44px">
                                            </lord-icon>
                                        </div>
                                        <p class="title">{!! getSettingEdit('tuyendung_sec2_item5_title') !!}</p>
                                        <p class="description">{!! getSettingEdit('tuyendung_sec2_item5_desc') !!}</p>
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

    <div class="section-solution">
        <div class="container">
            <div class="swap-content position-relative bg-color-3">
                <h2 class="text-center h-section">{!! getSettingEdit('tuyendung_sec3_title_vieclam') !!}</h2>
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
                                            <div class="swiper-slide radius-24 1">
                                                @include('layouts.common.item-tuyen-dung',['importCssJs' => $k == 0 ? true : false])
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
                                                @include('layouts.common.item-tuyen-dung',['importCssJs' => false])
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
                    <a href="{{ route('frontend.tuyendung_listing', ['tuyendung_listing' => Lang::get('routes.tuyendung_listing')]) }}"
                       class="dai-btn product-overview">
                        Xem tất cả
                    </a>
                </div>
            </div>

        </div>
    </div>

    <div class="section-business">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="h-section text-center">{!! getSettingEdit('tuyendung_sec4_title_hinhanh') !!}</h2>
                </div>
            </div>

            <div class="row r-2">
                <div class="col-12">
                    <div class="slide-news-2">
                        <div class="swiper list-news">
                            <div class="swiper-wrapper">
                                @foreach($tintuyendung as $val)
                                    <div class="swiper-slide radius-24">
                                        @include('layouts.common.item-news-tuyen-dung', ['data' => [
                                                'image' => $val['image'],
                                                'class-image' => '',
                                                'content' => [
                                                    'title-1' => $val['cate_name'],
                                                    'title-2' => $val['name'],
                                                    'publish_at' => $val['published_at']
                                                ],
                                                'link' =>  route('frontend.post_detail', [
                                                            'cateSlug' => $val['cate_alias'],
                                                            'cateId'=> $val['cate_id'],
                                                            'postSlug' => $val['alias'],
                                                            'postId' => $val['id'],
                                                        ])
                                            ],'importCssJs' => true])
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-pagination-add-on-product text-center"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12 text-center align-self-center">
                    <a href="{{
                                    route('frontend.listing', [
                                                            'cateSlug' => $cateNew['alias'],
                                                            'cateId'=> $cateNew['category_id'],
                                                        ]);
                                }}" class="dai-btn">Xem thêm</a>
                </div>
            </div>
        </div>
    </div>


@endsection
@push('scripts')
    @vite([
    'resources/frontend/js/page/tuyen-dung.js',
    ])
@endpush
