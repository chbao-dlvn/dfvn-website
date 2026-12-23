@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/news.scss',
    'resources/frontend/js/page/news.js'
    ])
@endsection

@section('content')

    @if($errors->any())
        @foreach($errors->getMessages() as $k => $error)
            <p style="color: red;">{{$k .' : '.$error[0]}}</p>
        @endforeach
    @endif

    {{--    Banner--}}
    @include('layouts/common/banner-basic', $listBanner??[])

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
            'title' => 'Tin tức',//require
            'name-route' => 'frontend.post', //require
            'params' => [
                'cateSlug' => 'tin-tuc'
            ],
            'disable' => false //require
        ],
        [
            'title' => $page->name??'tin tức', //require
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
    <div class="section-hot-news mb-3 mb-lg-5">
            <div class="container">
                @if(count($hotNews) > 0)
                    <div class="row r-2">
                        <div class="col-md-5 c-1">
                            @include('layouts/common/item-news', ['data' => [
                                'image' => $hotNews[0]->image??'',
                                'class-image' => '',
                                'content' => [
                                    'title-1' => $hotNews[0]->cate_name??'',
                                    'title-2' => $hotNews[0]->name??'',
                                    'publish_at' => date('d/m/Y', strtotime($hotNews[0]->published_at??''))
                                ],
                                'link' => route('frontend.post_detail', [
                                    'cateSlug' => $hotNews[0]->cate_alias,
                                    'cateId'=> $hotNews[0]->cate_id,
                                    'postSlug' => $hotNews[0]->alias,
                                    'postId' => $hotNews[0]->id
                                    ])
                        ],'importCssJs' => true])
                        </div>
                        @if(count($hotNews) > 1)
                            <div class="col-md-7 c-2">
                                @for($i = 1; $i <= 4; $i++)
                                    @if(isset($hotNews[$i]))
                                        @include('layouts/common/item-news-horizontal',['data' => [
                                        'image' => $hotNews[$i]->image??'',
                                        'class-image' => '',
                                        'content' => [
                                            'title-1' => $hotNews[$i]->cate_name??'',
                                            'title-2' => $hotNews[$i]->name??'',
                                            'publish_at' => date('d/m/Y', strtotime($hotNews[$i]->published_at??''))
                                        ],
                                        'link' => route('frontend.post_detail', [
                                            'cateSlug' => $hotNews[$i]->cate_alias,
                                            'cateId'=> $hotNews[$i]->cate_id,
                                            'postSlug' => $hotNews[$i]->alias,
                                            'postId' => $hotNews[$i]->id
                                            ])
                                    ],'importCssJs' => $i == 1 ? true : false])
                                    @endif
                                @endfor

                            </div>
                        @endif

                    </div>
                @endif
            </div>
        </div>

    <div class="section-notification section-margin" id="tab">
        <div class="tab-container d-flex justify-content-center mb-3">
            <ul class="nav" id="tabbar" role="tablist">
                <li class="nav__item">
                    <a class="tab-title {{ ($tab === null || $tab === 'all' ) ? 'active' : '' }}" id="all-tab" href="/thong-bao-17#tab">Tất cả</a>
                </li>
                @if(count($listCateChildD) > 0)
                    @foreach($listCateChildD as $value)
                        <li class="nav__item">
                            <a class="tab-title {{ ((int)$tab === (int)$value[0]) ? 'active' : '' }}" id="{{ formatUrl($value[1]) }}-tab" href="/thong-bao-17?tab={{ $value[0] }}#tab">{{ $value[1] }}</a>
                        </li>
                    @endforeach
                @endif
            </ul>
        </div>

        {{-- Content tab --}}

        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="all-tab-pane">
                <div class="section-list {{ $currentPage > 1 ? 'mt-3 mt-lg-4 mb-3 mb-lg-4' : '' }} ">
                    <div class="container">
                        <div class="row">
                            @foreach($data as $k => $news)
                                <div class="col-12 col-sm-4 col-lg-3 mb-3 mb-lg-5">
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
                                    ],'importCssJs' => ($currentPage >= 2 && $k == 0)? true : false])
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-12 text-center align-self-center">
                    @include('layouts/common/pagination')
                </div>
            </div>
        </div>
    </div>

@endsection
