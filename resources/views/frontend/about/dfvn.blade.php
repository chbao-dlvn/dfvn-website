@extends('layouts.app')
@section('title',  $page->seo_title ??$page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/dfvn.scss'
    ])
@endsection

@section('content')

    @if($errors->any())
        @foreach($errors->getMessages() as $k => $error)
            <p style="color: red;">{{$k .' : '.$error[0]}}</p>
        @endforeach
    @endif

    {{--  Banner --}}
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
            'title' => 'DFVN', //require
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

    <section class="info">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    {!! getSettingEdit('dfvn_sec_info_image_logo',['alt'=> 'logo-dfvn' ,'class' => 'img-fluid img-dfvn']) !!}

                </div>
                <div class="col-md-7 text-left">
                    <p class="title-section">{!! getSettingEdit('dfvn_sec_info_desc') !!}</p>
                    <h2 class="h-section">{!! getSettingEdit('dfvn_sec_info_title') !!}</h2>

                    <p class="text-info-dfvn">{!! getSettingEdit('dfvn_sec_info_dfvn') !!}</p>

                    <a target="_blank" rel="nofollow" href="https://www.dfvn.com.vn/" class="btn-link">Xem chi tiết
                        @include('frontend/partials/svg/circle-arrow')
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
