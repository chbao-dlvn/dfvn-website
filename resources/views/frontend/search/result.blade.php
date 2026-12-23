@extends('layouts.app')
@section('title',  $data->name. " : ". $keywordOrgin ?? 'Daiichi Việt Nam' )
@section('description', $data->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $data->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$data?->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/search.scss',
    ])
    <style>
        /*for temporary style on dev*/
    </style>

@endsection

@section('content')

    @php $request = request(); @endphp

    <div class="d-flex flex-column justify-content-start justify-content-lg-center align-items-center banner-search">

        <div class="banner-search__wrapper position-absolute top-100 translate-middle-y" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearchAdvance" aria-controls="offcanvasTop">
            @include('layouts.common.search-clone')
        </div>

        <p class="banner-search__title text-center m-0">Tìm kiếm</p>

    </div>

    <div class="container">
        <div class="search-header text-center">
            <p class="search-header__count">Có <span>@if(request('result') == 'empty') 0 @else {{$count[$type]}} @endif</span> kết quả</p>
            <p class="search-header__keyword m-0">Cho từ khoá <b>"{{$keywordOrgin}}"</b></p>
        </div>
    </div>

    <div class="container reset-container-x-padding" x-data="{ tab: 'tab1' }">

        <div class="search-result__tabs d-flex flex-row justify-content-start justify-content-lg-center">
            <a href="{{route('frontend.search', [
            'key'=> $keyword,
            'type'=> 0 ,
            ])}}" class="search-result__tabs__item {{ $type == 0 ? 'active' : '' }}">Tất cả <span class="search-result__tabs__count">({{$count[0]}})</span></a>
            <a href="{{route('frontend.search', [
            'key'=> $keyword,
            'type'=> 1,
            ])}}" class="search-result__tabs__item {{ $type == 1 ? 'active' : '' }}">Giải pháp bảo hiểm <span class="search-result__tabs__count">({{$count[1]}})</span></a>
            <a href="{{route('frontend.search', [
            'key'=> $keyword,
            'type'=> 2,
            ])}}" class="search-result__tabs__item {{ $type == 2 ? 'active' : '' }}">Dịch vụ <span class="search-result__tabs__count">({{$count[2]}})</span></a>
            <a href="{{route('frontend.search', [
            'key'=> $keyword,
            'type'=> 4,
            ])}}" class="search-result__tabs__item {{ $type == 4 ? 'active' : '' }}">Tuyển dụng <span class="search-result__tabs__count">({{$count[4]}})</span></a>
            <a href="{{route('frontend.search', [
            'key'=> $keyword,
            'type'=> 3,
            ])}}" class="search-result__tabs__item {{ $type == 3 ? 'active' : '' }}">Tin tức <span class="search-result__tabs__count">({{$count[3]}})</span></a>
        </div>


        <div class="search-result bg-color-3">

            @if($dataResult->total() == 0)

                <div class="result-empty">
                    <div class="text-center">
                        <img src="{{ Vite::asset('resources/frontend/images/temp/search-empty.png') }}" class="img-fluid empty-img" />
                    </div>

                    <div>
                        <div class="suggest-keyword empty-screen">
                            <p class="suggest-keyword__title m-0">Từ khoá gợi ý:</p>

                            <div class="suggest-keyword__grid">
                                @foreach($recommend as $val)

                                    <a href="{{ route('frontend.search', [
                                                                'key' => $val,
                                                                'type'=> $type,
                                                            ])
                                        }}">
                                        <div class="suggest-keyword__grid__item {{ trim($keywordOrgin) == trim($val) ? "suggest-keyword__grid__item__active" : '' }}">
                                            {{$val}}
                                        </div>
                                    </a>
                                @endforeach
                            </div>

                        </div>

                        <div class="recent-keyword">
                            <p class="recent-keyword__title m-0">Tìm kiếm của bạn gần đây</p>
                            <ul class="recent-keyword__list p-0">
                                @foreach(array_slice(getSearchSession(request()), 0 , 5) as $key => $val)
                                    <li><a href="{{
                                            route('frontend.search', [
                                                                'key' => $val,
                                                                'type'=> $type,
                                                            ])
                                        }}">{{$val}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

            @else
                <div x-show="tab === 'tab1'" class="search-result__results">

                    <div class="row">

                        <div class="col-12 col-lg-6 offset-0 offset-lg-1">

                            @foreach($dataResult as $k => $v)
                                @include('frontend.partials.search.search-item')
                            @endforeach

                            <div class="col-12 text-center align-self-center mt-5">
                                {!! $dataResult ? $dataResult->links('layouts.common.pagination', ['data'=> $dataResult,'linkLimit'=> $linkLimit]) : '' !!}
                            </div>
                        </div>

                        <div class="col-12 col-lg-4 offset-0 offset-lg-1">
                            @include('frontend.partials.search.suggest-keyword',[])
                            @include('frontend.partials.search.recent-keyword',[])
                        </div>

                    </div>

                </div>

            @endif

        </div>
    </div>

@endsection

