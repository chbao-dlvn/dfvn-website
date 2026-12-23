@extends('layouts.app')
@section('title', $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam')
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL') . $page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/contact.scss',
        'resources/frontend/sass/page/partials/_custom-select-option.scss',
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
    {{-- End banner--}}
    {{-- Contact form --}}
    <div class="section-support">
        @include('layouts.common.support-form', ['i_am' => true])
    </div>
    <div class="container section-cs">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2 class="h-section">{!! getSettingEdit('contact_sec2_title') !!}</h2>
                <p class="title-section w-max">{!! getSettingEdit('contact_sec2_desc') !!}</p>
            </div>
        </div>
        <div class="row section-margin">
            <div class="section-cs_box col-md-6 col-lg-4">
                <div class="d-flex border-cs py-3">
                    <div class="block-icon d-flex justify-content-center align-items-center me-3">
                        @include('frontend.partials.svg.cs.phone')
                    </div>
                    <div>
                        <p class="hotline m-0 my-1 my-md-2">{!! getSettingEdit('cs_sec2_hotline') !!}</p>
                        <p class="phone">
                            <a href="tel:{!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}">
                                {!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}
                            </a><br>
                            <a href="tel:{!! getSetting('global_phone_b',['value' => '(028) 7308 8880']) !!}">
                                {!! getSetting('global_phone_b',['value' => '(028) 7308 8880']) !!}
                            </a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="section-cs_box col-md-6 col-lg-4 mb-5 mb-md-0">
                <a href="mailto:{!! getSetting('global_email', ['value' => 'customer.services@daiichilife.com.vn']) !!}"
                    class="d-flex border-cs py-3 my-4 my-md-0  my-lg-0">
                    <div class="block-icon d-flex justify-content-center align-items-center me-3">
                        @include('frontend.partials.svg.cs.email')
                    </div>
                    <div>
                        <p class="hotline m-0 my-1 my-md-2">{!! getSettingEdit('cs_sec2_email') !!}</p>
                        <p class="phone">
                            {!! getSetting('global_email', ['value' => 'customer.services@daiichilife.com.vn']) !!}</p>
                    </div>
                </a>
            </div>
            <div class="section-cs_box col-lg-4 mt-md-3 mt-lg-0">
                <a href="#mang-luoi" class="d-flex border-cs py-3">
                    <div class="block-icon d-flex justify-content-center align-items-center me-3 me">
                        @include('frontend.partials.svg.cs.mangluoi')
                    </div>
                    <div>
                        <p class="hotline m-0 my-1 my-md-2">{!! getSettingEdit('cs_sec2_office') !!}</p>
                        <div class="network phone m-0">{!! getSettingEdit('cs_sec2_text_office') !!}</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <section class="section-maps" id="mang-luoi">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="h-section">{!! getSettingEdit('contact_sec3_title') !!}</h2>
                    <p class="title-section w-max">{!! getSettingEdit('contact_sec3_desc') !!}</p>
                </div>
            </div>
            <div class="row maps-swap">
                <div class="col-md-6 ps-lg-0">
                    <div class="list-daily">
                        <div class="select-filter d-flex">
                            @include('layouts.common.custom-select-option', [
                                'name' => 'khu-vuc',
                                'data' => getArea(getCurrentLangId())
                            ])
                            @include('layouts.common.custom-select-option', [
                                'name' => 'tinh-thanh',
                                'data' => []
                            ])
                        </div>
                        <div class="list-dai-ly">

                        </div>
                    </div>
                </div>
                <div class="col-md-6 pe-lg-0">
                    <?php
                        $initialMarkers = $agentList?? [];

                    ?>
                    <div class="dataMaps" data-key="{{ env("GG_MAPS_KEY") }}"
                         data-value="{{json_encode($initialMarkers)}}"></div>
                    <div class="swap-maps" id="map"></div>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('scripts')
    @vite([
        'resources/frontend/js/page/contact.js',
        'resources/frontend/js/page/partials/custom-select-option.js'
    ])

@endpush
