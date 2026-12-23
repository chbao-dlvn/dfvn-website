@extends('layouts.app')
@section('title',  $cate->seo_title ?? $cate->name ?? 'Daiichi Việt Nam' )
@section('description', $cate->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $cate->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$cate->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/news.scss',
    'resources/frontend/js/page/news.js',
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
    @include('layouts/common/banner-basic', $listBanner)

    @include('layouts/common/search',['filter' => $cate->name])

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
            'title' => $cate->name??'', //require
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

    <div class="section-hot-news">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <h2 class="h-section">{!! getSettingEdit('news_sec1_title') !!}</h2>
                </div>
            </div>

            @if(isset($listHotNews) && count($listHotNews) > 0 && count($listHotNews) >= 1)
                <div class="row r-2">
                <div class="col-md-5 c-1">
                    @include('layouts/common/item-news', ['data' => [
                        'image' => $listHotNews[0]->image??'',
                        'class-image' => '',
                        'content' => [
                            'title-1' => $listHotNews[0]->cate_name??'',
                            'title-2' => $listHotNews[0]->name??'',
                            'publish_at' => date('d/m/Y', strtotime($listHotNews[0]->published_at??''))
                        ],
                        'link' => route('frontend.post_detail', [
                            'cateSlug' => $listHotNews[0]->cate_alias,
                            'cateId'=> $listHotNews[0]->cate_id,
                            'postSlug' => $listHotNews[0]->alias,
                            'postId' => $listHotNews[0]->id
                            ])
                ],'importCssJs' => true])
                </div>
                <div class="col-md-7 c-2">
                    @foreach($listHotNews as $k => $news)
                        @if($k >= 1)
                            @include('layouts/common/item-news-horizontal',['data' => [
                                'image' => $news->image??'',
                                'class-image' => '',
                                'content' => [
                                    'title-1' => $news->cate_name??'',
                                    'title-2' => $news->name??'',
                                    'publish_at' => date('d/m/Y', strtotime($news->published_at??''))
                                ],
                                'link' => route('frontend.post_detail', [
                                    'cateSlug' => $news->cate_alias,
                                    'cateId'=> $news->cate_id,
                                    'postSlug' => $news->alias,
                                    'postId' => $news->id
                                    ])
                            ],'importCssJs' => $k == 1 ? true : false])
                        @endif
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    @if(isset($cateChild) && count($cateChild) === 4)
        @foreach($cateChild as $k => $child)
            @if($k === 0 || $k === 1)
                <div class="section-business">
                    <div class="container">
                        <div class="row">
                            <div class="col-sm-9">
                                <h2 class="h-section">{!! $child->name??'' !!}</h2>
                            </div>
                            <div class="col-sm-3 text-end align-self-center d-none d-lg-block">
                                <a href="{{ route('frontend.listing', ['cateSlug' => $child->alias??'', 'cateId' => $child->id]) }}" class="dai-btn">Xem tất cả</a>
                            </div>
                        </div>

                        <div class="row r-2">
                            <div class="col-12">
                                <div class="slide-news-2">
                                    <div class="swiper list-news">
                                        <div class="swiper-wrapper">

                                            @if(isset($productCate[$k]) and count($productCate[$k]) === 4)
                                                @foreach($productCate[$k] as $i => $j)
                                                    <div class="swiper-slide radius-24">
                                                        @include('layouts/common/item-news', ['data' => [
                                                            'image' => $j->image??'',
                                                            'class-image' => '',
                                                            'content' => [
                                                                'title-1' => $j->cate_name??'',
                                                                'title-2' => $j->name??'',
                                                                'publish_at' => date('d/m/Y', strtotime($j->published_at??''))
                                                            ],
                                                            'link' => route('frontend.post_detail', [
                                                                'cateSlug' => $j->cate_alias,
                                                                'cateId'=> $j->cate_id,
                                                                'postSlug' => $j->alias,
                                                                'postId' => $j->id
                                                            ])
                                                        ],'importCssJs' => false])
                                                    </div>
                                                @endforeach
                                            @endif

                                        </div>
                                        <div class="swiper-pagination-add-on-product text-center d-block d-lg-none"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 text-center align-self-center d-block d-lg-none">
                                <a href="{{ route('frontend.listing', ['cateSlug' => $child->alias??'', 'cateId' => $child->id]) }}" class="dai-btn">Xem tất cả</a>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif($k === 2)
                <div class="section-notification section-margin">
                    <div class="container">
                        <div class="swap-content position-relative bg-color-3">
                            <h2 class="text-center h-section">{!! $child->name??'' !!}</h2>
                            <div class="tab-container d-flex justify-content-center">
                                <ul class="nav" id="tabbar" role="tablist">
                                    <li class="nav__item">
                                        <a class="tab-title active" id="all-tab" data-bs-toggle="tab" href="#all-tab-pane"
                                           role="tab" aria-controls="all-tab-pane" aria-selected="true">Tất cả</a>
                                    </li>
                                    @if(count($listCateChildD) > 0)
                                        @foreach($listCateChildD as $value)
                                            <li class="nav__item">
                                                <a class="tab-title" id="{{ formatUrl($value[1]) }}-tab" data-bs-toggle="tab" href="#{{ formatUrl($value[1]) }}-tab-pane"
                                                   role="tab" aria-controls="{{ formatUrl($value[1]) }}-tab-pane" aria-selected="false">{{ $value[1] }}</a>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>

                            {{-- Content tab --}}

                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="all-tab-pane" role="tabpanel" aria-labelledby="all-tab"
                                     tabindex="0">
                                    <div class="small-screen-slice">
                                        <div class="swiper giai-phap-bao-hiem">
                                            <div class="swiper-wrapper justify-content-center">

                                                @foreach($productCate[$k] as $slide)
                                                    @if(isset($slide[0]))
                                                        <div class="swiper-slide be-pattern radius-24 ">
                                                            @include('layouts/common/item-product', [
                                                                'data' => [
                                                                    'image' => $slide[0]->image,
                                                                    'class-image' => 'w-100',
                                                                    'content' => [
                                                                        'title-1' => $slide[0]->cate_name??'',
                                                                        'title-2' => $slide[0]->name ?? ''
                                                                    ],
                                                                    'link' => route('frontend.post_detail', [
                                                                        'cateSlug' => $slide[0]->cate_alias,
                                                                        'cateId'=> $slide[0]->cate_id,
                                                                        'postSlug' => $slide[0]->alias,
                                                                        'postId' => $slide[0]->id
                                                                    ])
                                                                ],
                                                                'importCssJs' => true, // item đầu tiên phải true
                                                            ])
                                                        </div>
                                                    @endif
                                                @endforeach

                                            </div>
                                            <div class="swiper-pagination-add-on-product text-center d-block d-lg-none"></div>
                                        </div>
                                    </div>
                                </div>
                                @if(count($listCateChildD) > 0)
                                    @foreach($listCateChildD as $key => $value)
                                        <div class="tab-pane fade" id="{{ formatUrl($value[1]) }}-tab-pane" role="tabpanel" aria-labelledby="{{ formatUrl($value[1]) }}-tab"
                                             tabindex="0">

                                            <div class="small-screen-slice">
                                                <div class="swiper giai-phap-bao-hiem">
                                                    <div class="swiper-wrapper">

                                                        @if(isset($productCate[$k][$value[0]]) and count($productCate[$k][$value[0]]) <= 3)
                                                            @foreach($productCate[$k][$value[0]] as $i => $j)
                                                                <div class="swiper-slide be-pattern radius-24">
                                                                    @include('layouts/common/item-product', [
                                                                        'data' => [
                                                                            'image' => $j->image,
                                                                            'class-image' => 'w-100',
                                                                            'content' => [
                                                                                'title-1' => $j->cate_name,
                                                                                'title-2' => $j->name??'',
                                                                            ],
                                                                            'link' => route('frontend.post_detail', [
                                                                                'cateSlug' => $j->cate_alias,
                                                                                'cateId'=> $j->cate_id,
                                                                                'postSlug' => $j->alias,
                                                                                'postId' => $j->id
                                                                            ])
                                                                        ],
                                                                        'importCssJs' => false, // item đầu tiên phải true
                                                                    ])
                                                                </div>
                                                            @endforeach
                                                        @endif

                                                    </div>
                                                    <div class="swiper-pagination-add-on-product text-center d-block d-lg-none"></div>
                                                </div>
                                            </div>

                                        </div>
                                    @endforeach
                                @endif

                            </div>

                            <div class="text-center mt-4 mt-sm-0">
                                <a href="{{ route('frontend.listing', ['cateSlug' => $child->alias??'','cateId' => $child->id]) }}" class="dai-btn product-overview">Xem thêm các thông báo khác</a>
                            </div>
                        </div>

                    </div>
                </div>
            @else
                <div class="section-customer">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-9">
                                <h2 class="h-section">{!! $child->name??'' !!}</h2>
                            </div>
                            <div class="col-lg-3 text-end align-self-center  d-none d-lg-block">
                                <a href="{{ route('frontend.listing', ['cateSlug' => $child->alias??'','cateId' => $child->id]) }}" class="dai-btn">Xem tất cả</a>
                            </div>
                        </div>

                        <div class="row r-2">
                            @if(isset($productCate[$k]) and count($productCate[$k]) === 4)
                                @foreach($productCate[$k] as $i => $j)
                                    <div class="col-6 col-sm-6">
                                        @include('layouts/common/item-news-horizontal',['data' => [
                                            'image' => $j->image??'',
                                            'class-image' => '',
                                            'content' => [
                                                'title-1' => $j->cate_name??'',
                                                'title-2' => $j->name??'',
                                                'publish_at' => date('d/m/Y', strtotime($j->published_at??''))
                                            ],
                                            'link' => route('frontend.post_detail', [
                                                'cateSlug' => $j->cate_alias,
                                                'cateId'=> $j->cate_id,
                                                'postSlug' => $j->alias,
                                                'postId' => $j->id
                                            ])
                                        ],'importCssJs' => $i == 0 ? true : false])
                                    </div>
                                @endforeach
                            @endif
                            <div class="col-12 text-center align-self-center d-block d-lg-none">
                                <a href="{{ route('frontend.listing', ['cateSlug' => $child->alias??'','cateId' => $child->id]) }}" class="dai-btn">Xem tất cả</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif

@endsection
