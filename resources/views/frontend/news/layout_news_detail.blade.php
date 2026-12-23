@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? $page->thumbnail ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/news-detail.scss',
    'resources/frontend/js/page/news-detail.js',
    'resources/frontend/sass/page/partials/_share-btn.scss',
    ])
@endsection

@section('content')

    @if($errors->any())
        @foreach($errors->getMessages() as $k => $error)
            <p style="color: red;">{{$k .' : '.$error[0]}}</p>
        @endforeach
    @endif

    <?php
    if($page->parent_id == 0 || $page->type === 5){
        $breadcrumb = [
            [
                'title' => 'Về trang chủ', //require
                'name-route' => 'frontend.home', //require
                // 'params' => [], //option
                'disable' => false, //require
            ],
            [
                'title' => $page->cate_name??'', //require
                'name-route' => 'frontend.listing', //require
                'params' => [
                    'cateSlug' => $page->cate_alias??'',
                    'cateId' => $page->cate_id??'',
                ],
                'disable' => false, //require
            ],
        ];
    }else{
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
                'title' => $page->cate_name??'', //require
                'name-route' => 'frontend.listing', //require
                'params' => [
                    'cateSlug' => $page->cate_alias??'',
                    'cateId' => $page->cate_id??'',
                ],
                'disable' => false, //require
            ],
        ];
    }

    ?>
    <div class="container-fluid custom-breadcrumb check-position">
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
                                    @if ($k < count($breadcrumb)-1)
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

    <div class="section-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 m-auto">
                    <div class="main-head-news">
                        <h1 class="title-news">{{ $page->name??'' }}</h1>
                        <div class="d-flex align-items-center justify-content-between r-social">
                            <p class="publish_at m-0 calender-svg-icon d-flex justify-content-start align-items-baseline">
                                @include('frontend/partials/svg/calender')
                                {{ date('d/m/Y', strtotime($page->published_at??'')) }}
                            </p>
                            <div class="d-flex align-items-center justify-content-end c-icon-social">
                                <span class="title-share">Chia sẻ bài viết:</span>
                                <a href="https://www.facebook.com/sharer.php?u={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/fb-color')</a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/in-color')</a>
                                <script src="https://sp.zalo.me/plugins/sdk.js"></script>
                                <div class="zalo-share-button cursor-pointer" data-href="{{ url()->current()}}" data-oaid="3066377449309660018" data-layout="2" data-color="blue" data-customize=true>
                                    <a class="custom-social">@include('frontend/partials/svg/zalo-color')</a>
                                </div>
                                <a class="custom-social copy-link position-relative">@include('frontend/partials/svg/link')<span>Đã sao chép</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="main-content-news position-relative">
                        <div class="swap-icon-social-custom">
                            <div class="icon-social-custom1" data-toggle="tooltip" title="Chia sẻ bài viết">
                                <a href="https://www.facebook.com/sharer.php?u={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/fb-color')</a>
                                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/in-color')</a>
                                <div class="zalo-share-button cursor-pointer" data-href="{{ url()->current()}}" data-oaid="3066377449309660018" data-layout="2" data-color="blue" data-customize=true>
                                    <a class="custom-social">@include('frontend/partials/svg/zalo-color')</a>
                                </div>
                                <a class="custom-social copy-link position-relative">@include('frontend/partials/svg/link')<span>Đã sao chép</span></a>
                            </div>
                        </div>

                        {{--MAIN CONTENT--}}

                        <p class="sapo">{!! $page->sapo ??'' !!}</p>
                        {!! $page->description??'' !!}


                    </div>
                    @include('layouts.common.share-btn')
                    @if(isset($tags) && count($tags) > 0)
                        <div class="d-block d-md-flex align-items-center justify-content-start pb-4 r-tag">
                            <p class="tag m-0">Chủ đề: </p>
                            @foreach($tags as $tag)
                                <a class="tag-item" href="{{ route('frontend.search').'?search='.$tag['detail'][0]['name']??'' }}">{{ $tag['detail'][0]['name']??'' }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div id="detect-scroll"></div>
    </div>

    @if(isset($related) && count($related) > 0)
    <div class="section-related">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="h-section">Các bài viết liên quan</h2>
                </div>
            </div>
            <div class="row r-2">
                <div class="col-12">
                    <div class="swiper-related position-relative">
                        <div class="swiper-wrapper">
                            @foreach($related as $k => $news)
                                <div class="swiper-slide">
                                    @include('layouts/common/item-news', ['data' => [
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
                                    ],'importCssJs' => $k == 0 ? true: false])
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

@endsection

@if(Auth::check())

    @php

        $has_permission = canPreviewPost(true);
        $can_action = false;

        if($has_permission && $page->status == 0){
            $can_action = true;
        }

        // if((str_contains($role_name, 'super admin') || str_contains($role_name, 'moderator') || str_contains($role_name, 'approver')) && $page->status == 0){
        //     $can_action = true;
        // }

        $route = 'admin.news.edit';
        if($page->cate_id == 29){
            $route = 'admin.news-career.edit';
        }

    @endphp

    @if($can_action)
        <div style="position:fixed;top: 30%;right: 10px;z-index:9999;" class="d-flex flex-column align-items-end justify-content-end">
            <button onclick="event.preventDefault();confirmPublish();" style="border: 0;padding: 7px 20px;border-radius: 7px;background-color: #de191e;color: #FFF;">Publish</button>
            <a href="{{ route($route, $page->id ) }}" class="mt-2" style="border: 0;padding: 7px 20px;border-radius: 7px;background-color: #D2A143;color: #FFF;">Edit</a>
        </div>
        @push('scripts')
            <script>
                function confirmPublish(){
                    //document.getElementById('publish_news').submit();
                    fetch(`{{ route('admin.news.destroy', $page->id) }}`,{
                        method: "DELETE",
                        credentials: "same-origin",
                        body: JSON.stringify({typeLog: 'publish', name: 'status', id: '{{ $page->id }}', '_token':'{{ csrf_token() }}'}),
                        headers: {
                            "Content-Type": "application/json",
                            "X-Csrf-Token": '{{ csrf_token() }}'
                        },
                    })
                        .then(response => response.json())
                        .then(response => {
                            console.log(response);
                            alert('Publish successful');
                            window.location.href = '';
                        })
                }
            </script>
        @endpush

    @endif
@endif

