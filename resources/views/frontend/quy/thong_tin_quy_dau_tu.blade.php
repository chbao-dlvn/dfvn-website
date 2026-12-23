@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/quy.scss',
    'resources/frontend/sass/page/partials/_custom-select-option.scss',
    'resources/frontend/sass/page/partials/_swiper-pagination.scss'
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
            'title' => $page->name??'', //require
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

    <section class="info">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-5 ps-lg-0">
                    <div class="position-relative photo-frame">
                        <picture class="position-relative">
                            {!! getSettingEdit('thong_tin_quy_dau_tu_sec1_image',['alt'=> 'thong tin quy' ,'class' => 'img-fluid img-thong-tin-quy']) !!}
                        </picture>
                    </div>
                </div>
                <div class="col-12 col-md-7 ps-0 product-quote mt-4 mt-md-0 photo-quote">
                    <div>
                        <p class="product-quote__title block-quote">
                            <q>{!! getSettingEdit('thong_tin_quy_dau_tu_sec1_title') !!}</q></p>
                    </div>
                    <p class="product-quote__desc mb-0 mt-2 mt-lg-3">
                        {!! getSettingEdit('thong_tin_quy_dau_tu_sec1_info') !!}
                    </p>
                </div>
            </div>
        </div>
    </section>

    @if(!empty($cateList))
    <section class="list-quy">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <p class="title-section text-center w-max">{!! getSettingEdit('thong_tin_quy_dau_tu_sec2_desc') !!}</p>
                    <h2 class="h-section text-center">{!! getSettingEdit('thong_tin_quy_dau_tu_sec2_title') !!}</h2>
                    <div class="swap">
                        <div class="swiper listquy-slide">
                            <div class="swiper-wrapper ">
                                @foreach($cateList as $k => $value)
                                    @php
                                    $route = [
                                        'route' => 'frontend.listing',
                                        'params' => [
                                            'cateSlug' => $value->alias,
                                            'cateId' => $value->id
                                        ]
                                    ];


                                    if ($value->id == 39){
                                        $route = [
                                            'route' => 'frontend.dfvn_quy',
                                            'params' => [
                                                'dfvn_quy' => \Illuminate\Support\Facades\Lang::get('routes.dfvn_quy')
                                            ]
                                        ];
                                    }

                                    @endphp
                                    <div class="swiper-slide">
                                    @include('layouts/common/item-product', [
                                    'data' => [
                                        'image' => $value->image,
                                        'class-image' => 'w-100',
                                        'content' => [
                                            'title-2' => $value->name,
                                            'desc' => $value->short_description,
                                        ],
                                        'link' => route($route['route'], $route['params']),
                                    ],
                                    'importCssJs' => $k == 0? true :false,
                                    'is_quy' => true
                                ])
                                </div>
                                @endforeach
                            </div>
                            <div class="swiper-pagination-add-on-product text-center"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Contact form --}}
    <div class="section-support">
        @include('layouts.common.support-form', ['i_am' => true])
    </div>


@endsection
@push('scripts')
    @vite([
        'resources/frontend/js/page/partials/custom-select-option.js',
        'resources/frontend/js/page/quy.js'
    ])

@endpush
