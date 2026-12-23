@extends('layouts.app')
@section('title',  $page->seo_title ??$page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/thanh-tuu.scss',
        'resources/frontend/js/page/thanh-tuu.js',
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
                <div class="col-12 col-md-5 ps-lg-0">
                    <div class="position-relative photo-frame">
                        <picture class="position-relative">
                            {!! getSettingEdit('thanh_tuu_sec_info_image_logo',['alt'=> '' ,'class' => 'img-fluid img-thanh-tuu']) !!}
                        </picture>
                    </div>
                </div>
                <div class="col-12 col-md-7 ps-0 product-quote mt-4 mt-md-0 photo-quote">
                    <p class="title-section">{!! getSettingEdit('thanh_tuu_sec_info_desc') !!}</p>
                    <h2 class="h-section">{!! getSettingEdit('thanh_tuu_sec_info_title') !!}</h2>

                    <p class="text-info-thanh-tuu">{!! getSettingEdit('thanh_tuu_sec_info_dfvn') !!}</p>

                </div>
            </div>
        </div>
    </section>

    @if(!empty($listNews))
    <section class="detail">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <p class="title-section text-center">{!! getSettingEdit('thanh_tuu_sec_detail_desc') !!}</p>
                    <h2 class="h-section text-center">{!! getSettingEdit('thanh_tuu_sec_detail_title') !!}</h2>

                    <div class="timeline bg-color-3">
                        <div thumbsSlider="" class="swiper mySwiper">
                            <div class="swiper-wrapper">
                                @php
                                    $i = 0;
                                @endphp
                                @foreach($listNews as $k => $v)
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
                                @foreach($listNews as $k => $v)
                                    <div class="swiper-slide">
                                        <div class="swiper slide-intro">
                                            <div class="swiper-wrapper">
                                                @if(!empty($v))
                                                    @foreach($v as $m => $n)
                                                        <div class="swiper-slide radius-24">
                                                            @include('layouts/common/item-news', ['data' => [
                                                                'image' => $n->image,
                                                                'class-image' => '',
                                                                'content' => [
                                                                    'title-1' => $n->cate_name,
                                                                    'title-2' => $n->name,
                                                                    'publish_at' => date('d/m/Y', strtotime($n->published_at??''))
                                                                ],
                                                                'link' => route('frontend.post_detail', [
                                                                    'cateSlug' => $n->cate_alias,
                                                                    'cateId'=> $n->cate_id,
                                                                    'postSlug' => $n->alias,
                                                                    'postId' => $n->id
                                                                ])
                                                            ],'importCssJs' => $m ==0 ?true: false])
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                            <div class="swiper-pagination-add-on-product text-center"></div>
                                        </div>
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
