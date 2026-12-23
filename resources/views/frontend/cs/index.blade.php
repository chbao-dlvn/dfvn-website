@extends('layouts.app')
@section('title',  $data->seo_title ??$data->name ?? 'Daiichi Việt Nam' )
@section('description', $data->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $data->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$data->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/cs.scss',
        'resources/frontend/js/page/cs.js',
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
    @include('layouts/common/one-banner', $banner)
    <?php
    $breadcrumb = [
        [
            'title' => 'Về trang chủ', //require
            'name-route' => 'frontend.home', //require
            // 'params' => [], //option
            'disable' => false, //require
        ],
        [
            'title' => $data->name ??'', //require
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
{{--    End banner--}}

    <div class="container section-service section-margin section-margin_lg">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="mb-1">{!! getSettingEdit('cs_sec1_title') !!}</h2>
                <p class="title">{!! getSettingEdit('cs_sec1_description') !!}</p>
            </div>
            <div class="d-none d-lg-grid swap-item mt-2 col-12 col-lg-8">
                <a target="_blank" rel="nofollow" {!!  isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities/policy-payment-la"' !!}class="item effect-hover">
                    <div class="row item_box">
                        <div class="col-2 pt-md-2">
                            <lord-icon
                                target=".block"
                                src="{{ url('vendor/lordicon/credit-card-bank.json')}}"
                                trigger="hover"
                                colors="primary:#de181f,secondary:#121331"
                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                style="width:64px;height:64px">
                            </lord-icon>
                        </div>
                        <div class="note col-10 ps-md-4">
                            <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_1_title') !!}</h3>
                            <div class="desc pe-3">
                                {!! getSettingEdit('cs_sec1_item_1_desc') !!}
                            </div>
                            <p class="item_arrow_2 d-flex mt-md-2 justify-content-end">
                                @include('frontend.partials.svg.cs.circle-arrow')
                             </p>
                        </div>
                    </div>
                </a>
                <a target="_blank" rel="nofollow" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities/claim-guide"' !!}  class="item effect-hover">
                    <div class="row item_box">
                        <div class="col-2 pt-md-2 h-md-25">
                            <lord-icon
                                src="{{ url('vendor/lordicon/refund.json')}}"
                                trigger="hover"
                                target=".item"
                                colors="primary:#121331,secondary:#de181f"
                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                style="width:64px;height:64px">
                            </lord-icon>
                        </div>
                        <div class="note col-10 ps-md-4">
                            <h3 class="m-0 mb-md-1 mt-md-2">{!! getSettingEdit('cs_sec1_item_2_title') !!}</h3>
                            <p class="desc mb-0 pe-3">
                                {!! getSettingEdit('cs_sec1_item_2_desc') !!}
                            </p>
                            <div class="item_arrow item_arrow_2 d-flex justify-content-end">
                                @include('frontend.partials.svg.cs.circle-arrow')
                            </div>
                        </div>
                    </div>
                </a>
                <a target="_blank" {!! isAdmin() ? '' : 'href="/dich-vu-19/danh-sach-bao-lanh-vien-phi-2342"' !!} class="item effect-hover">
                    <div class="row item_box">
                           <div class="col-2 pt-md-2">
                            <lord-icon
                                src="{{ url('vendor/lordicon/invoice.json')}}"
                                trigger="hover"
                                target=".item"
                                colors="primary:#121331,secondary:#de181f"
                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                style="width:64px;height:64px">
                            </lord-icon>
                        </div>
                        <div class="note col-10 ps-md-4">
                            <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_3_title') !!}</h3>
                            <p class="desc mb-0 pe-3">
                                {!! getSettingEdit('cs_sec1_item_3_desc') !!}
                            </p>
                            <p class="item_arrow_2 d-flex mt-md-2 justify-content-end">
                                @include('frontend.partials.svg.cs.circle-arrow')
                            </p>
                        </div>
                    </div>
                </a>
                <a target="_blank" rel="nofollow" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities/policy-trans"' !!} class="item effect-hover">
                    <div class="row item_box">
                           <div class="col-2 pt-md-2">
                            <lord-icon
                                src="{{ url('vendor/lordicon/document-signature-hand.json')}}"
                                trigger="hover"
                                target=".item"
                                colors="primary:#121331,secondary:#DE181F"
                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                style="width:64px;height:64px">
                            </lord-icon>
                        </div>
                        <div class="note col-10 ps-md-4">
                            <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_4_title') !!}</h3>
                            <div class="desc mb-0 pe-3">
                                {!! getSettingEdit('cs_sec1_item_4_desc') !!}
                            </div>
                            <p class="item_arrow_2 d-flex mt-md-2 justify-content-end">
                                @include('frontend.partials.svg.cs.circle-arrow')
                            </p>
                        </div>
                    </div>
                </a>
                <a target="_blank" rel="nofollow" {!!  isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/point"' !!} class="item effect-hover">
                    <div class="row item_box">
                           <div class="col-2 pt-md-2">
                            <lord-icon
                                src="{{ url('vendor/lordicon/nkmsrxys.json')}}"
                                trigger="hover"
                                target=".item"
                                colors="primary:#121331,secondary:#DE181F"
                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                style="width:64px;height:64px">
                            </lord-icon>
                        </div>
                        <div class="note col-10 ps-md-4">
                            <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_5_title') !!}</h3>
                            <p class="desc mb-0 pe-3">
                                {!! getSettingEdit('cs_sec1_item_5_desc') !!}
                            </p>
                            <p class="item_arrow_2 d-flex mt-md-2 justify-content-end">
                                @include('frontend.partials.svg.cs.circle-arrow')
                            </p>
                        </div>
                    </div>
                </a>
                <a target="_blank" rel="nofollow" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities"' !!} class="item item_end effect-hover p-0">
                    <div class="row item_box text-center">
                        <p class="col-12 m-0">
                            <lord-icon
                                src="{{ url('vendor/lordicon/cnnjfbvo.json')}}"
                                trigger="hover"
                                target=".item"
                                colors="primary:#121331,secondary:#DE181F"
                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                style="width:48.12px;height:48.12px">
                            </lord-icon>
                        </p>
                        <h3 class="note col-12">{!! getSettingEdit('cs_sec1_khac') !!}</h3>
                    </div>
                </a>
            </div>
            <div class="d-block d-md-grid d-lg-none swap-item swap-item_3 mt-2 col-12">
                <a target="_blank" rel="nofollow" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities/policy-payment-la"' !!} class="item effect-hover d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <lord-icon
                            target=".block"
                            src="{{ url('vendor/lordicon/credit-card-bank.json')}}"
                            trigger="hover"
                            colors="primary:#de181f,secondary:#121331"
                            colors-hover="primary:#ffffff,secondary:#ffffff"
                            style="width:54px;height:54px">
                        </lord-icon>
                    </div>
                    <div class="note ps-2">
                        <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_1_title') !!}</h3>
                        <div class="desc mb-0 pe-3">
                            {!! getSettingEdit('cs_sec1_item_1_desc') !!}
                        </div>
                    </div>
                    <div>
                        @include('frontend.partials.svg.cs.circle-arrow')
                    </div>
                </a>
                <a target="_blank" rel="nofollow" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities/claim-guide"' !!}  class="item effect-hover d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <lord-icon
                            src="{{ url('vendor/lordicon/refund.json')}}"
                            trigger="hover"
                            target=".item"
                            colors="primary:#121331,secondary:#de181f"
                            colors-hover="primary:#ffffff,secondary:#ffffff"
                            style="width:54px;height:54px">
                        </lord-icon>
                    </div>
                    <div class="note ps-2">
                        <h3 class="m-0 mb-md-1 mt-md-2">{!! getSettingEdit('cs_sec1_item_2_title') !!}</h3>
                        <p class="desc mb-0 pe-3">
                            {!! getSettingEdit('cs_sec1_item_2_desc') !!}
                        </p>
                    </div>
                    <div>
                        @include('frontend.partials.svg.cs.circle-arrow')
                    </div>
                </a>
                <a target="_blank" {!!  isAdmin() ? '' : 'href="/dich-vu-19/danh-sach-bao-lanh-vien-phi-2342"' !!} class="item effect-hover d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <lord-icon
                            src="{{ url('vendor/lordicon/invoice.json')}}"
                            trigger="hover"
                            target=".item"
                            colors="primary:#121331,secondary:#de181f"
                            colors-hover="primary:#ffffff,secondary:#ffffff"
                            style="width:54px;height:54px">
                        </lord-icon>
                    </div>
                    <div class="note ps-2">
                        <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_3_title') !!}</h3>
                        <p class="desc mb-0 pe-3">
                            {!! getSettingEdit('cs_sec1_item_3_desc') !!}
                        </p>
                    </div>
                    <div>
                        @include('frontend.partials.svg.cs.circle-arrow')
                    </div>
                </a>
                <a target="_blank" rel="nofollow" {!!  isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities/policy-trans"' !!} class="item effect-hover d-flex justify-content-between align-items-center mb-3">
                    <div class="">
                        <lord-icon
                            src="{{ url('vendor/lordicon/document-signature-hand.json')}}"
                            trigger="hover"
                            target=".item"
                            colors="primary:#121331,secondary:#DE181F"
                            colors-hover="primary:#ffffff,secondary:#ffffff"
                            style="width:54px;height:54px">
                        </lord-icon>
                    </div>
                    <div class="note ps-2">
                        <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_4_title') !!}</h3>
                        <div class="desc mb-0 pe-3">
                            {!! getSettingEdit('cs_sec1_item_4_desc') !!}
                        </div>
                    </div>
                    <div>
                        @include('frontend.partials.svg.cs.circle-arrow')
                    </div>
                </a>
                <a target="_blank" rel="nofollow" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/point"' !!} class="item effect-hover d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <lord-icon
                            src="{{ url('vendor/lordicon/nkmsrxys.json')}}"
                            trigger="hover"
                            target=".item"
                            colors="primary:#121331,secondary:#DE181F"
                            colors-hover="primary:#ffffff,secondary:#ffffff"
                            style="width:54px;height:54px">
                        </lord-icon>
                    </div>
                    <div class="note ps-2">
                        <h3 class="m-0 mb-1">{!! getSettingEdit('cs_sec1_item_5_title') !!}</h3>
                        <p class="desc mb-0 pe-3">
                            {!! getSettingEdit('cs_sec1_item_5_desc') !!}
                        </p>
                    </div>
                    <div>
                        @include('frontend.partials.svg.cs.circle-arrow')
                    </div>
                </a>
                <div  class="item item_end effect-hover p-0">
                    <a target="_blank" rel="nofollow" {!!  isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/utilities"' !!}  class="row item_box text-center">
                        <p class="col-12 m-0">
                            <lord-icon
                                src="{{ url('vendor/lordicon/cnnjfbvo.json')}}"
                                trigger="hover"
                                target=".item"
                                colors="primary:#121331,secondary:#DE181F"
                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                style="width:48.12px;height:48.12px">
                            </lord-icon>
                        </p>
                            <h3 class="note col-12">{!! getSettingEdit('cs_sec1_khac') !!}</h3>
                    </a>
                </div>
            </div>
            <div class="swap-item swap-item_2 col-12 col-lg-4 mt-4 mt-lg-0">
                <div class="block-application row m-0 mt-md-2">
                    <h3 class="block-application_title mb-0 text-md-center">
                        <a target="_blank" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/"' !!} >
                            {!! getSettingEdit('cs_sec1_ung_dung') !!}
                        </a>
                    </h3>
                    <a target="_blank" {!!  isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/"' !!} class="col-12 text-center col-md-6 p-0 d-md-flex">
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="block-application_phone d-none d-md-block img-fluid mx-sm-auto me-md-0" src="{{ Vite::asset('resources/frontend/images/cs/iphone-mobile.png') }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="block-application_phone d-block d-md-none img-fluid mx-auto" src="{{ Vite::asset('resources/frontend/images/cs/iphone-mobile.png') }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                    </a>
                    <a target="_blank" {!! isAdmin() ? '' : 'href="https://kh.daiichilife.com.vn/"' !!} class="d-grid justify-content-center justify-content-md-between  col-12 col-md-6 mt-0 mt-md-4 p-0 ps-md-5 ps-lg-3">
                        <ul class="p-0">
                            <li>{!! getSettingEdit('cs_sec1_list_point_1') !!}</li>
                            <li>{!! getSettingEdit('cs_sec1_list_point_2') !!}</li>
                            <li>{!! getSettingEdit('cs_sec1_list_point_3') !!}</li>
                            <li>{!! getSettingEdit('cs_sec1_list_point_4') !!}</li>
                            <li>{!! getSettingEdit('cs_sec1_list_point_5') !!}</li>
                        </ul>
                        <div class="block-application_qrcode text-center text-md-start mb-4 mb-md-0">
                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid" src="{{ Vite::asset('resources/frontend/images/cs/qrcode.svg') }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                        </div>
                    </a>
                    <div class="col-12 mb-5">
                        <div class="mt-lg-4 d-flex justify-content-center">
                            <div>
                                <a rel="nofollow" target="_blank" href="https://play.google.com/store/apps/details?id=com.dlvn.mcustomerportal">
                                    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="application_app img-fluid" src="{{ Vite::asset('resources/frontend/images/cs/google-play.png') }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                                </a>
                            </div>
                            <div class="ms-4">
                                <a rel="nofollow" target="_blank" href="https://apps.apple.com/us/app/dai-ichi-connect/id1435474783">
                                    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="application_app img-fluid" src="{{ Vite::asset('resources/frontend/images/cs/apple-store.png') }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container section-cs section-margin">
        <div class="row">
            <div class="col-lg-9">
                <p class="title ps-2 mb-2 mb-md-1">{!! getSettingEdit('cs_sec2_desc') !!}</p>
                <h2>{!! getSettingEdit('cs_sec2_title') !!}</h2>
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
                            <a {!!  isAdmin() ? '' : 'href="tel:'.getSetting('global_phone',['value' => '(028) 3810 0888']).'" ' !!}>
                                {!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}
                            </a><br/>
                            <a {!!  isAdmin() ? '' : 'href="tel:'.getSetting('global_phone_b',['value' => '(028) 7308 8880']).'" ' !!}>
                                {!! getSetting('global_phone_b',['value' => '(028) 7308 8880']) !!}
                            </a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="section-cs_box col-md-6 col-lg-4 mb-5 mb-md-0">
                <a {!! isAdmin() ? '' : 'href="mailto:'.getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']).'"' !!}  class="d-flex border-cs py-3 my-4 my-md-0  my-lg-0">
                    <div class="block-icon d-flex justify-content-center align-items-center me-3">
                        @include('frontend.partials.svg.cs.email')
                    </div>
                    <div>
                        <p class="hotline m-0 my-1 my-md-2">{!! getSettingEdit('cs_sec2_email') !!}</p>
                        <p class="phone">{!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}</p>
                    </div>
                </a>
            </div>
            <div class="section-cs_box col-lg-4 mt-md-3 mt-lg-0">
                <a {!! isAdmin() ? '' : 'href="'. route('frontend.contact', ['contact' => Lang::get('routes.contact')]).'#mang-luoi"' !!}  class="d-flex border-cs py-3">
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

    {{-- Contact form --}}
    <div class="section-space section-margin">
        @include('layouts.common.support-form',[
                'call' => false,
                'i_am' => true
           ])
    </div>

@endsection
@push('scripts')
    @vite(['resources/frontend/js/page/partials/custom-select-option.js',])

@endpush
