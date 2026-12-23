@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/report.scss',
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

    <div class="section-list {{ $currentPage > 1 ? 'mt-3 mt-lg-4 mb-3 mb-lg-4' : '' }} ">
        <div class="container">
            <div class="row">

                <p class="title-section text-center"> {!! getSettingEdit('report_listing_sec1_description') !!}</p>
                <h2 class="h-section text-center">{!! getSettingEdit('report_listing_sec1_title') !!}</h2>
                <div class="col-12">
                    <div class="swap-content">
                        <?php
                            $temp = [];
                            foreach($data as $k => $news){
                                $temp[date('Y', strtotime($news->published_at??''))][] = [$news->name, $news->thumbnail_product,$news->id];
                            }

                        ?>
                        @if(!empty($temp))
                            @foreach($temp as $k => $value)
                                <div>
                                    <div class="year">Năm {{ $k }}</div>
                                    <div class="item">
                                        <ul class="text-start">
                                            @if(!empty($value))
                                                @foreach($value as $i => $j)
                                                    <li>
						    	                        <?php $ext = \File::extension($j[1]); ?>
                                                        <a target="_blank" href="{{ $ext == 'pdf' ? '/view-file/' . $j[2] : $j[1] }}">
                                                            {{ $j[0] }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 text-center align-self-center">
        @include('layouts/common/pagination')
    </div>

@endsection
