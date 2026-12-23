@extends('layouts.app')
@section('title',  $detail->seo_title ?? $detail->name ?? 'Daiichi Việt Nam' )
@section('description', $detail->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $detail->seo_keywords ?? 'Daiichi Việt Nam')
{{--@section('image', $page->image ? env('APP_URL').$page->image : 'Daiichi Việt Nam')--}}

@section('styles')
    @vite([
    'resources/frontend/sass/page/tuyen-dung-detail.scss',
    'resources/frontend/sass/page/partials/_form-tuyen-dung.scss',
    'resources/frontend/sass/page/partials/_apply-now-btn.scss',
    'resources/frontend/js/page/tuyen-dung-detail.js'
    ])
@endsection

@section('content')

    @if($errors->any())
        @foreach($errors->getMessages() as $k => $error)
            <p style="color: red;">{{$k .' : '.$error[0]}}</p>
        @endforeach
    @endif

    <?php
    $breadcrumb = [
        [
            'title' => 'Về trang chủ', //require
            'name-route' => 'frontend.home', //require
            // 'params' => [], //option
            'disable' => false, //require
        ],
        [
            'title' => $pageMain->name ,//require
            'name-route' => 'frontend.tuyendung_listing_landing_page', //require
            'params' => [
                'tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')
            ],
            'disable' => false //require
        ]
    ];
    ?>
    <div class="container-fluid custom-breadcrumb ">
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
                                <a href="{{ isset($item['params']) ? route($item['name-route'], $item['params']) : route($item['name-route']) }}">{{ $item['title'] }}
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
        @include('layouts.common.apply-now-btn')
        <div class="container">
            <div class="row">
                <div class="col-md-12 m-auto">
                    <div class="main-head-news align-items-center justify-content-between">
                        <div class="title-box col-10">
                            <h1 class="title-news">{{$detail->name}}</h1>
                            <p class="publish_at m-0">
                                @include('frontend/partials/svg/calender')
                                {{ date('d/m/Y', strtotime($detail->published_at)) }}
                            </p>
                        </div>

                        <a href="#form-nop-ho-so" class="dai-btn">Ứng tuyển ngay</a>
                    </div>

                    <div class="content-tuyen-dung position-relative ">
                        <div class="row">
                            <div class="col-md-8">
                                {{--MAIN CONTENT--}}
                                <div class="requirement d-block d-md-none">
                                    <div class="r-1">
                                        <div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-187-contacts.svg')}}"/>
                                            <div class="media-body">
                                                <p class="m-0">Phòng Ban</p>
                                                <p class="m-0">{{isset($option[1]) ? $option[1]['name'] : ''}}</p>
                                            </div>
                                        </div>
                                        <div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-96-groups.svg')}}"/>
                                            <div class="media-body">
                                                <div class="media-body">
                                                    <p class="m-0">Cấp bậc</p>
                                                    <p class="m-0">{{isset($option[2]) ? $option[2]['name'] :''}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-89-location.svg')}}"/>
                                            <div class="media-body">
                                                <div class="media-body">
                                                    <p class="m-0">Địa điểm</p>
                                                    <p class="m-0">{{isset($option[3]) ? $option[3]['name'] : ''}}</p>
                                                </div>
                                            </div>
                                        </div><div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-120-text-snippet.svg')}}"/>
                                            <div class="media-body">
                                                <div class="media-body">
                                                    <p class="m-0">Hình thức</p>
                                                    <p class="m-0">{{isset($option[4]) ? $option[4]['name'] : ''}}</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="r-2">
                                        <p class="date-expire">Hạn chót nộp hồ sơ:<b> {{ date('d/m/Y', strtotime($detail->expired_at)) }}</b></p>
                                    </div>
                                </div>
                                <div class="main-content-tuyen-dung" style="color: #2F3340;
                                        text-align: justify;
                                        line-height: 23px;">
                                    {!!  $detail->description !!}
                                </div>

                                <div class="icon-social-custom">
                                    <p class="m-0">Chia sẻ bài viết:</p>
                                    <div class="d-flex align-items-center justify-content-end c-icon-social">
                                        <a href="https://www.facebook.com/sharer.php?u={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/fb-color')</a>
                                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ url()->current()}}" class="custom-social">@include('frontend/partials/svg/in-color')</a>
                                        <script src="https://sp.zalo.me/plugins/sdk.js"></script>
                                        <div class="mr-2 zalo-share-button cursor-pointer" data-href="{{ url()->current()}}" data-oaid="3066377449309660018" data-layout="2" data-color="blue" data-customize=true>
                                            <a class="custom-social" >@include('frontend/partials/svg/zalo-color')</a>
                                        </div>
                                        <a class="custom-social copy-link position-relative">@include('frontend/partials/svg/link')<span>Đã sao chép</span></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 d-none d-md-block">
                                <div class="requirement">
                                    <div class="r-1">
                                        <div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-187-contacts.svg')}}"/>
                                            <div class="media-body">
                                                <p class="m-0">Phòng Ban</p>
                                                <p class="m-0">{{isset($option[1]) ? $option[1]['name'] : ''}}</p>
                                            </div>
                                        </div>
                                        <div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-96-groups.svg')}}"/>
                                            <div class="media-body">
                                                <div class="media-body">
                                                    <p class="m-0">Cấp bậc</p>
                                                    <p class="m-0">{{isset($option[2]) ? $option[2]['name'] : ''}}</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-89-location.svg')}}"/>
                                            <div class="media-body">
                                                <div class="media-body">
                                                    <p class="m-0">Địa điểm</p>
                                                    <p class="m-0">{{isset($option[3]) ? $option[3]['name'] : ''}}</p>
                                                </div>
                                            </div>
                                        </div><div class="media">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                                 src="{{ url('vendor/lordicon/system-outline-120-text-snippet.svg')}}"/>
                                            <div class="media-body">
                                                <div class="media-body">
                                                    <p class="m-0">Hình thức</p>
                                                    <p class="m-0">{{isset($option[4]) ? $option[4]['name'] : ''}}</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="r-2">
                                        <p class="date-expire">Hạn chót nộp hồ sơ:<b> {{ date('d/m/Y', strtotime($detail->expired_at)) }}</b></p>
                                    </div>
                                </div>
                                <div class="other-job">
                                    <h2 class="h-section mb-3">Cơ hội việc làm khác</h2>
                                    @foreach($otherPage as $k => $v)
                                        <div class="swap-item mb-3">
                                            @include('layouts.common.item-tuyen-dung-landing-page',['importCssJs' => $k == 0 ? true : false])
                                        </div>
                                    @endforeach
                                    <div class="text-center mt-2">
                                        <a href="{{ route('frontend.tuyendung_listing_landing_page', ['tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')]) }}" class="dai-btn m-auto">Xem tất cả</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="row">
                <div class="col-sm-10 col-lg-6 m-auto">
                    @include('layouts.common.form-tuyen-dung', ['title' => $detail->name , 'id' => $detail->id ])
                </div>
            </div>
            <div class="other-job mt-4 d-block d-md-none">
                <p class="h-section mb-3">Cơ hội việc làm khác</p>
                @foreach($otherPage as $k => $v)
                    <div class="swap-item mb-3">
                        @include('layouts.common.item-tuyen-dung-landing-page',['importCssJs' => $k == 0 ? true : false])
                    </div>
                @endforeach
                <div class="text-center mt-2">
                    <a href="{{ route('frontend.tuyendung_listing_landing_page', ['tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')]) }}" class="dai-btn m-auto">Xem tất cả</a>
                </div>

            </div>
        </div>
    </div>

@endsection
