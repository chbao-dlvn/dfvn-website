@extends('layouts.app')
@section('title',  $page->name ? $page->name.': '.$tagName : 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/tag_page.scss'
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
            'title' => $tagName??'', //require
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

    <section class="content-tags">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="swap-items">
                        @for($i = 0; $i < 12; $i++)
                            @include('layouts/common/item-news', ['data' => [
                                'image' => '/storage/photos/1/news/demo-img-news.png',
                                'class-image' => '',
                                'content' => [
                                    'title-1' => 'Hoạt động kinh doanh',
                                    'title-2' => 'Trao thưởng xe Mercedes cho Khách hàng tham gia bảo hiểm với Daiichi Life Việt Nam tại Sacombank',
                                    'publish_at' => '20/03/2023'
                                ],
                                'link' => '#'
                            ],'importCssJs' => $i == 0 ? true : false])
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="col-12 text-center align-self-center">
        @include('layouts/common/pagination')
    </div>

@endsection
