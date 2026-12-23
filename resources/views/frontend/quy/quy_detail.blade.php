@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/quy_detail.scss',
    'resources/frontend/sass/page/partials/_custom-select-option.scss',
    'resources/frontend/sass/page/partials/_swiper-pagination.scss'
    ])
@endsection
<?php
    $dateToday = new \DateTime();

    $now = $dateToday->format('Y-m-d 23:59:59');
    $fromDay = $dateToday->format('Y-01-01 00:00:01');
?>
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
            'title' => '...', //require
            'name-route' => 'frontend.info_quy', //require
            'params' => [
                'thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu'),
            ],
            'disable' => false, //require
        ],
        [
            'title' => $page->name??'', //require
            'name-route' => 'frontend.about', //require
            'params' => [
                'about' => Lang::get('routes.about'),
            ],
            'disable' => true, //require
        ]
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

    {{--here--}}

    <section class="info">
        <div class="container">
            <div class="row">
                <div class="col-12 col-md-5 ps-lg-0">
                    <div class="position-relative photo-frame">
                        <picture class="position-relative">
                            <img loading="lazy" title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid img-thong-tin-quy"
                                 alt="{{ config('global.alt_default') }}" src="{{ $dataLayout['layout_quy_detail__sec1_image'] }}">
                        </picture>
                    </div>
                </div>
                <div class="col-12 col-md-7 ps-0 product-quote mt-4 mt-md-0 photo-quote">
                    <div>
                        <p class="product-quote__title block-quote">
                            <q>{{ $dataLayout['layout_quy_detail__sec1_description1'] }}</q></p>
                    </div>
                    <p class="product-quote__desc mb-0 mt-2 mt-lg-3">
                        {{ $dataLayout['layout_quy_detail__sec1_description2'] }}
                    </p>
                </div>
            </div>
        </div>
    </section>
    @if(!empty($dataQuy))
    <section class="cac-quy">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="h-section text-center">{!! getSettingEdit('quy_detail_sec2_title_'.$page->id) !!}</h2>

                    <div class="th-quy {{$page->id !== 36 ? 'w-custom': ''}}">
                        <span class="title-th">{!! getSettingEdit('quy_detail_title1_'.$page->id) !!}</span>
                        <span class="title-th {{ $page->id !== 36 ? 'text-center': '' }}">{!! getSettingEdit('quy_detail_title2_'.$page->id) !!}</span>
                        <span class="title-th">{!! getSettingEdit('quy_detail_title3_'.$page->id) !!}</span>
                    </div>

                    <div class="accordion accordion-flush {{$page->id == 41 ? 'scroll-custom': ''}}" id="accordionCustom">
                        @foreach($dataQuy as $k => $value)
                            @php
                                $number = $value[1]->value??0;

                                $number = str_replace(' ','', $number);
                                $number = str_replace(',','.', $number);

                                if ($number !== '-')
                                    $number = number_format($number, 2, ',', '.');

                                if (isset($value[1]->type) && $value[1]->type === 'percent')
                                    $number .='%';

                                $desc = $value[0]->description;
                                if ($page->id == 36)
                                    $desc = date('d/m/Y', strtotime($value[1]->published_at??''))
                            @endphp
                            <div class="accordion-item border-0">
                                <div class="accordion-header" id="flush-heading{{$k}}">
                                    <button class="accordion-button collapsed {{ $page->id == 36 ? 'yes': ' w-custom' }}" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapse{{$k}}" aria-expanded="false" aria-controls="flush-collapse{{$k}}">
                                        <span class="title-btn title-b">{{ $value[0]->name }}</span>
                                        <span class="title-btn {{ $page->id !== 36 ? 'text-center': '' }}">{{ $number }}</span>
                                        <span class="title-btn">{!! $desc !!}</span>
                                    </button>

                                </div>
                                @if($page->id === 36)
                                    <div id="flush-collapse{{$k}}" class="accordion-collapse collapse cus" aria-labelledby="flush-heading{{$k}}"
                                     data-bs-parent="#accordionFlushExample">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="box-content">
                                                {!!  $value[0]->description  !!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @if($page->id === 41)
                        <p class="note-ls">{!! getSettingEdit('quy_detail_sec2_note_ls1_'.$page->id) !!}</p>
                        <p class="note-ls">{!! getSettingEdit('quy_detail_sec2_note_ls2_'.$page->id) !!}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif
    @if(!empty($dataQuy) && $page->id !== 41)
        <section class="chart">
        <div class="container">
            <div class="row">
                <div class="col-12 mb-5">
                    @if($page->id !== 40)
                        <h2 class="h-section text-center">{!! getSettingEdit('quy_detail_sec3_title_'.$page->id) !!}</h2>
                    @endif
                    <div class="box-chart">
                        <div class="row">
                            <div class="col-12 d-lg-flex">
                                <div class="c-1">
                                    <div class="ten-quy">
                                        <p>{!! getSettingEdit('quy_detail_title1_'.$page->id) !!}</p>
                                    </div>
                                </div>
                                <div class="c-2">
                                    <div class="box-choose-date">
                                        <div class="date-choose">
                                            <div class="position-relative box-input-date">
                                                <input placeholder="Từ ngày" value="<?= $fromDay ?>" class="form-control datetime-picker flatpickr-input" name="dateFrom" type="text">
                                                @include('frontend.partials.svg.arrow-down')
                                            </div>
                                            <div class="position-relative box-input-date">
                                                <input placeholder="Đến ngày" value="<?= $now ?>" class="form-control datetime-picker flatpickr-input" name="dateTo" type="text">
                                                @include('frontend.partials.svg.arrow-down')
                                            </div>
                                        </div>
                                        <div class="option-view">
                                            <span>Chế độ xem</span>
                                            <lord-icon
                                                data-value="chart"
                                                class="icon-method-view active"
                                                src="{{ url('/vendor/lordicon/wired-outline-163-graph-line-chart.json')}}"
                                                trigger="hover"
                                                target=".item"
                                                colors="primary:#121331,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:48px;height:48px">
                                            </lord-icon>
                                            <lord-icon
                                                data-value="table"
                                                class="icon-method-view"
                                                src="{{ url('/vendor/lordicon/wired-outline-995-table-sheet-spreadsheet.json')}}"
                                                trigger="hover"
                                                target=".item"
                                                colors="primary:#121331,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:48px;height:48px">
                                            </lord-icon>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-12 d-flex flex-column flex-lg-row">
                                <div class="c-1 c-1-chart">
                                    <div class="chon-all">
                                        <div class="form-check toggle-custom">
                                            <input checked="checked" class="form-check-input" type="checkbox" name="choose_all" value="" id="choose-all">
                                            <label class="form-check-label" for="choose-all">
                                                Chọn tất cả
                                            </label>
                                        </div>
                                        <div class="collapse-custom">
                                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                                <path d="M32 8C32 3.58172 28.4183 0 24 0H0V32H24C28.4183 32 32 28.4183 32 24V8Z" fill="url(#pattern0)" fill-opacity="0.5"/>
                                                <path d="M32 8C32 3.58172 28.4183 0 24 0H0V32H24C28.4183 32 32 28.4183 32 24V8Z" fill="#D2A143" fill-opacity="0.29"/>
                                                <defs>
                                                    <pattern id="pattern0" patternContentUnits="objectBoundingBox" width="1" height="1">
                                                        <use xlink:href="#image0_6643_27154" transform="scale(0.0208333)"/>
                                                    </pattern>
                                                    <image id="image0_6643_27154" width="48" height="48" xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADAAAAAwCAYAAABXAvmHAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAzUlEQVR4nO2WywrFIAxE/esum6V/nUsXhSJtgnmY9jIHXIk6h1GwNQAA+Bd4GLPz5UCgGjRQDRqoBg1U8/oG+kIBcuQUA/YFApTVECsSEQKUecVYkfAKUPYbYUXCI0ArHjkrElYBetg7NKg0ukOADOeFC5wSswKW8GkCu0Fge4vA/rBO2/fAImFGCm8VkCTCkcLfzWvrr2yrBcbwXoE7iXCk8BECo0Q4UvgogatEONoXN0og7TvdFgqUAIFq0EA1aKAaNFDN5xsAAIA2zQ9OYs5Kc5Wr3AAAAABJRU5ErkJggg=="/>
                                                </defs>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="list-name-quy">
                                        @foreach($dataQuy as $k => $value)
                                            @if($value)
                                            <div class="form-check item">
                                                <input checked="checked" class="form-check-input" type="checkbox" name="quy_value"
                                                       value="{{ $value[0]->id.'__'.$value[2] }}" id="quy_value{{ $k }}">
                                                <label class="form-check-label" for="quy_value{{ $k }}">
                                                    <span style="background: {{ $value[2] }}" class="color"></span>
                                                    {{ $value[0]->name }}
                                                </label>
                                            </div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>

                                <div class="c-2 c-2-chart">
                                    <label class="label-chart">{{ (isset($dataQuy[0][1]) && $dataQuy[0][1]->type === 'percent') ? '%/năm': 'VNĐ' }}</label>
                                    <label class="label-table-dv d-none">{{ (isset($dataQuy[0][1]) && $dataQuy[0][1]->type === 'percent') ? 'Lãi suất (%/năm)': 'Giá (VNĐ)' }}</label>
                                    <label class="label-table-1 d-none">{{ $page->name  }}</label>
                                    <div class="swap-chart {{ count($dataQuy) > 2 ? 'hon': 'it' }}" data-count="{{ count($dataQuy) }}">
                                        <canvas id="chartView"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif
    @if($page->id !== 40 && $page->id !== 41 && !empty($listBC))
        <section class="list-file-bao-cao">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="h-section text-center">{!! getSettingEdit('quy_detail_sec4_title_'.$page->id) !!}</h2>
                    <p class="title-section text-center w-max">{!! getSettingEdit('quy_detail_sec4_desc_'.$page->id) !!}</p>
                    <div class="r-custom slide-bao-cao swiper">
                        <div class="swiper-wrapper">
                            @foreach($listBC as $key => $bc)
                                <div class="swiper-slide">
                                    <div class="year">Năm {{ $key }}</div>
                                    <div class=" item position-relative">
                                        <ul class="text-start">
                                            @foreach($bc as $k => $v)
                                                <li>
                                                    <a target="_blank" href="{{ $v['thumbnail'] }}">{{ $v['name'] }}</a><br>
                                                    <span>(cho năm tài chính kết thúc ngày 31/12/{{ $key }})</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="swiper-pagination-add-on-product text-center"></div>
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
        'resources/frontend/js/page/quy_detail.js',
    ])
@endpush
