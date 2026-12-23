@extends('layouts.app')
@section('title', $data->seo_title ?? $data->name ?? 'Daiichi Việt Nam')
@section('description', $data->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $data->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL') . $data?->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/partials/_swiper-pagination.scss',
        'resources/frontend/sass/page/partials/_section-header.scss',
        'resources/frontend/sass/page/partials/_section-space.scss',
        'resources/frontend/sass/page/quy-vi-cuoc-song-tuoi-dep.scss',
        'resources/frontend/sass/page/partials/_custom-select-option.scss',
        'resources/frontend/sass/page/partials/_news-block.scss',
        'resources/frontend/sass/page/partials/_bubble-active-slider.scss',
        'resources/frontend/sass/page/partials/_item-news.scss',
        'resources/frontend/sass/page/about.scss',
    ])

   <style>
    /*for temporary style on dev*/
    </style>

@endsection

@section('content')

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
            'title' => 'Quỹ vì cuộc sống tươi đẹp', //require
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

    <div class="container section-top qvcstd">

        <div class="section-wrapper">
            {{-- <div class="row">
                <div class="col-12 col-md-5 ps-lg-0">
                    <div class="">
                        <picture class="">
                            <img class="img-fluid"
                                 src="{{ Vite::asset('resources/frontend/images/temp/qvcstd-feature.png') }}" alt="">
                        </picture>
                    </div>
                </div>
                <div class="col-12 col-md-7 ps-0 mt-4 mt-md-0">
                    <p class="m-0 first-paragraph">
                        <img class="img-fluid"
                                 src="{{ Vite::asset('resources/frontend/images/temp/qvcstd-feature.png') }}" alt="">
                        Được thành lập vào ngày 6/4/2016 và chính thức đi vào hoạt động từ ngày 10/8/2016, Quỹ Trách nhiệm Xã hội “Vì Cuộc Sống Tươi Đẹp” của Dai-ichi Life Việt Nam là một tổ chức nhân đạo phi lợi nhuận với sứ mệnh mang lại một cuộc sống tốt đẹp hơn cho đất nước và người dân Việt Nam, thông qua các chương trình hỗ trợ cộng đồng dài hạn và thường kỳ với quy mô toàn quốc trên các lĩnh vực: giáo dục, sức khỏe y tế, môi trường và các hoạt động từ thiện xã hội khác.
                    </p>
                    <p class="section-top mb-0 first-paragraph">
                        Với tổng tài sản ban đầu trị giá hơn 20 tỷ đồng, Quỹ “Vì Cuộc Sống Tươi Đẹp” cũng chủ trương kêu gọi sự chia sẻ và đóng góp hoàn toàn tự nguyện từ các nguồn vận động tài trợ và đóng góp của các tổ chức, cá nhân trong và ngoài nước để cùng chung tay tạo nên những thay đổi tích cực cho cộng đồng và hướng đến phát triển bền vững xã hội.
                    </p>
                </div>
            </div> --}}
            <div class="d-flex flex-column flex-lg-row">
                <div class="d-flex flex-column qvcstd-feature-block">
                    {!! getSettingEdit('qvcstd_sec1_image',['alt'=> '' ,'class' => 'qvcstd-feature-picture']) !!}
                    <p>
                        {!! getSettingEdit('qvcstd_sec1_image_note') !!}
                    </p>
                </div>

                <div class="qvcstd-feature-paragraph">
                    <p class="m-0 first-paragraph top-description">
                        {!! getSettingEdit('qvcstd_sec1_desc1') !!}
                    </p>
                    <p class="section-top mb-0 first-paragraph top-description">
                        {!! getSettingEdit('qvcstd_sec1_desc2') !!}
                    </p>
                </div>
            </div>
            {{-- m-0 mt-4  --}}
            <p class="second-paragraph top-description">
                {!! getSettingEdit('qvcstd_sec1_desc3') !!}
            </p>
        </div>

    </div>

    @if(!empty($listSlideAlbum))
        <div class="container section-top qvcstd">
            <div class="section-wrapper">
                @include('layouts.common.bubble-active-slider',[
                    "slides" => $listSlideAlbum,
                    'title'=> 'qvcstd_sec0_title',
                    'subtitle'=> 'qvcstd_sec0_subtitle',
                ])
            </div>
        </div>
    @endif

    @if(!empty($listBC))
        <div class="section-top qvcstd">
            <div class="section-finance ">
                <div class="container text-center">
                    <h2 class="h-section">{!! getSettingEdit('qvcstd_sec2_title3') !!}</h2>
                    <p class="title-section">{!! getSettingEdit('qvcstd_sec2_desc3') !!}</p>
                    <div class="row for-finance r-custom">
                        @foreach($listBC as $k => $bc)
                            <div class="col-md-4">
                                <div class="item qvcstd position-relative">
                                    <div class="year position-absolute">Năm {{ $k }}</div>
                                    <ul class="text-start">
                                        @foreach($bc as $m)
                                            <li><a target="_blank" href="{{ env('APP_URL'). $m['thumbnail'] }}">{{ $m['name'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('frontend.listing', ['cateSlug' => 'bao-cao-quy-vi-cuoc-song-tuoi-dep','cateId' => 31]) }}" class="dai-btn">Xem tất cả</a>
                </div>
            </div>
        </div>
    @endif

    <div class="section-top qvcstd">
        @include('layouts.common.news-block',[
            'title' => 'quy_vi_cuoc_song_tuoi_dep_title_news_block',
            'desc' => 'quy_vi_cuoc_song_tuoi_dep_subtitle_news_block',
            'data' => $listNews
        ])
    </div>

{{--    <div class="section-top">--}}
{{--        --}}{{-- Contact form --}}
{{--        <div class="section-top">--}}
{{--            @include('layouts.common.support-form',[--}}

{{--            ])--}}
{{--        </div>--}}
{{--    </div>--}}

@endsection

@push('scripts')

    @vite([
        'resources/frontend/js/page/partials/custom-select-option.js',
        'resources/frontend/js/page/quy-vi-cuoc-song-tuoi-dep.js',
    ])

@endpush
