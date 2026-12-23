@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/tuyen-sinh.scss',
        'resources/frontend/sass/page/partials/_custom-select-option.scss',
    ])
@endsection

@section('content')

    {{--    Banner--}}
    @include('layouts.common.one-banner', $listBanner)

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
                            {!! getSettingEdit('tuyen_sinh_sec1_image',['alt'=> 'thong tin quy' ,'class' => 'img-fluid img-thong-tin-quy']) !!}
                        </picture>
                    </div>
                </div>
                <div class="col-12 col-md-7 ps-0 product-quote mt-4 mt-md-0 photo-quote">
                    <div>
                        <p class="product-quote__title block-quote">
                            <q>{!! getSettingEdit('tuyen_sinh_sec1_title') !!}</q>
                        </p>
                    </div>

                    <h2 class="product-quote__title_desc mb-0 mt-2 mt-lg-4 h-section">
                        {!! getSettingEdit('tuyen_sinh_sec1_title_info') !!}
                    </h2>

                    <p class="product-quote__desc mb-0 mt-2 mt-lg-3">
                        {!! getSettingEdit('tuyen_sinh_sec1_info') !!}
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section class="cac-quy">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="h-section text-center">{!! getSettingEdit('tuyen_sinh_sec-quyen-loi-list_main_title') !!}</h2>

                    <div class="accordion accordion-flush" id="accordionCustom">
                        <div class="accordion-item border-0">
                            <div class="accordion-header" id="flush-heading1">
                                <button class="accordion-button yes" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse1" aria-expanded="true" aria-controls="flush-collapse1">
                                    <span class="title-btn title-b">{!! getSettingEdit('tuyen_sinh_sec-quyen-loi-list_title1') !!}</span>
                                </button>
                            </div>
                            <div id="flush-collapse1" class="accordion-collapse cus collapse show" aria-labelledby="flush-heading1"
                                 data-bs-parent="#accordionFlushExample">
                                <div class="box-content">
                                    <ul class="list-content">
                                        {!! getSettingEdit('tuyen_sinh_sec-quyen-loi-list_desc1') !!}
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item border-0">
                            <div class="accordion-header" id="flush-heading2">
                                <button class="accordion-button collapsed yes" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse2" aria-expanded="false" aria-controls="flush-collapse2">
                                    <span class="title-btn title-b">{!! getSettingEdit('tuyen_sinh_sec-quyen-loi-list_title2') !!}</span>
                                </button>
                            </div>
                            <div id="flush-collapse2" class="accordion-collapse collapse cus" aria-labelledby="flush-heading2"
                                 data-bs-parent="#accordionFlushExample">
                                <div class="box-content">
                                    <ul class="list-content">
                                        {!! getSettingEdit('tuyen_sinh_sec-quyen-loi-list_desc2') !!}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="r-btn mt-3 mt-lg-4">
                        <a href="/chuong-trinh-uu-tien-tuyen-sinh#formSupport" class="dai-btn text-center w-max m-auto">Liên hệ để biết thông tin</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="dai-hoc" id="list-dai-hoc">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="h-section text-center">{!! getSettingEdit('tuyen_sinh_sec-dai-hoc_main_title') !!}</h2>

                    <p class="desc">
                        {!! getSettingEdit('tuyen_sinh_sec-dai-hoc_main_desc') !!}
                    </p>
{{--                    <div class="r-btn mt-3 mt-lg-4">--}}
{{--                        <a target="_blank" href="https://www.laureate.net/" class="dai-btn text-center w-max m-auto">Tìm hiểu thêm</a>--}}
{{--                    </div>--}}
                </div>
            </div>
        </div>
    </section>

    @if(!empty($listUniversity))
    <section class="list-dai-hoc">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="h-section text-center">{!! getSettingEdit('tuyen_sinh_seclist-dai-hoc_main_title') !!}</h2>
                </div>
            </div>
            @foreach($listUniversity as $k => $uni)
                <div class="row mb-3 mb-lg-5">
                    @if($k % 2 === 0)
                    <div class="col-12 col-md-5 ps-lg-0 ">
                        <div class="position-relative photo-frame">
                            <picture class="position-relative">
                                <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                     src="{{ $uni->image }}"/>
                            </picture>
                        </div>
                    </div>
                    @endif
                    <div class="col-12 col-md-7 ps-0 product-quote {{ ($k % 2 === 0) ? 'photo-quote-left': 'photo-quote-right order-2 order-md-1' }} mt-4 mt-md-0 photo-quote">
                        <h3 class="product-quote__title_desc mb-0 mt-2 mt-lg-4">
                            {!! $uni->title !!}
                        </h3>

                        <p class="product-quote__desc mb-0 mt-2 mt-lg-3">
                            {!! $uni->description !!}
                        </p>
                        <div class="r-btn mt-3 mt-lg-4  mb-4 mb-lg-0">
                            @if($uni->linkto)
                                <a target="_blank" href="{{ $uni->linkto }}" class="dai-btn text-center w-max">Tìm hiểu thêm</a>
                            @endif
                        </div>
                    </div>
                    @if($k % 2 !== 0)
                        <div class="col-12 col-md-5 ps-lg-0 order-1 order-md-2">
                            <div class="position-relative photo-frame">
                                <picture class="position-relative">
                                    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid mr-3"  loading="lazy" alt="{{ config('global.alt_default') }}"
                                         src="{{ $uni->image }}"/>
                                </picture>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- Contact form --}}
    <div class="section-support">
        @include('layouts.common.support-form')
    </div>

@endsection
@push('scripts')

    @vite([
        'resources/frontend/js/page/partials/custom-select-option.js',
    ])

@endpush
