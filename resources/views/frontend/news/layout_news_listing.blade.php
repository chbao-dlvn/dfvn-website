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
    @if($currentPage == 1)
        <div class="section-hot-news mb-3 mb-lg-5">
            <div class="container">
                @if(count($data) > 0)
                    <div class="row r-2">
                        <div class="col-md-5 c-1">
                            @include('layouts/common/item-news', ['data' => [
                                'image' => $data[0]->image??'',
                                'class-image' => '',
                                'content' => [
                                    'title-1' => $data[0]->cate_name??'',
                                    'title-2' => $data[0]->name??'',
                                    'publish_at' => date('d/m/Y', strtotime($data[0]->published_at??''))
                                ],
                                'link' => route('frontend.post_detail', [
                                    'cateSlug' => $data[0]->cate_alias,
                                    'cateId'=> $data[0]->cate_id,
                                    'postSlug' => $data[0]->alias,
                                    'postId' => $data[0]->id
                                    ])
                        ],'importCssJs' => true])
                        </div>
                        @if(count($data) > 1)
                            <div class="col-md-7 c-2">
                                @for($i = 1; $i <= 4; $i++)
                                    @if(isset($data[$i]))
                                        @include('layouts/common/item-news-horizontal',['data' => [
                                        'image' => $data[$i]->image??'',
                                        'class-image' => '',
                                        'content' => [
                                            'title-1' => $data[$i]->cate_name??'',
                                            'title-2' => $data[$i]->name??'',
                                            'publish_at' => date('d/m/Y', strtotime($data[$i]->published_at??''))
                                        ],
                                        'link' => route('frontend.post_detail', [
                                            'cateSlug' => $data[$i]->cate_alias,
                                            'cateId'=> $data[$i]->cate_id,
                                            'postSlug' => $data[$i]->alias,
                                            'postId' => $data[$i]->id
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
    @endif

    @if($currentPage == 1)
        @if(count($data) >= 5)
            <div class="section-list {{ $currentPage > 1 ? 'mt-3 mt-lg-4 mb-3 mb-lg-4' : '' }} ">
                <div class="container">
                    <div class="row">
                        @foreach($data as $k => $news)
                            @if($currentPage == 1)
                                @if($k >= 5)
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
                                @endif
                            @else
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
                            @endif
                        @endforeach


                    </div>
                </div>
            </div>
        @endif
    @else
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
    @endif
    <div class="col-12 text-center align-self-center">
        @include('layouts/common/pagination')
    </div>

@endsection
