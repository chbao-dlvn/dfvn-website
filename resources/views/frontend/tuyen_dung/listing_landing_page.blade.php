@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/tuyen-dung-listing.scss',
    'resources/frontend/js/page/tuyen-dung-listing.js',
    'resources/frontend/sass/page/partials/_custom-select-option.scss',
    'resources/frontend/js/page/partials/custom-select-option.js',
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

    @include('layouts/common/search',['filter' => 'việc làm	landing page'??''])
    {{--    End banner--}}

    <div class="container custom-breadcrumb for-product-overview d-block d-lg-none">
        <div class="row">
            <div class="col-12">

                <ul class="breadcrumb mb-0 mobile d-flex align-items-center">
                    @if(isset($listBanner['breadcrumb']))
                        @foreach ($listBanner['breadcrumb'] as $k => $item)
                            <li class="breadcrumb-item d-flex {{ $item['disable'] ? 'active' : '' }}">
                                @if ($k === 0)
                                    @include('frontend/partials/svg/circle-arrow-left')
                                @endif

                                @if ($item['disable'])
                                    {{ $item['title'] }}
                                    @if ($k <= count($listBanner['breadcrumb']) - 2)
                                        /
                                    @endif
                                @else
                                    <a
                                        href="{{ isset($item['params']) ? route($item['name-route'], $item['params']) : route($item['name-route']) }}">
                                        {{ $item['title'] }}
                                        @if ($k < count($listBanner['breadcrumb']))
                                            /
                                        @endif
                                    </a>
                                @endif

                            </li>
                        @endforeach
                    @endif
                </ul>
            </div>
        </div>
    </div>

    <section class="sec-tuyen-dung">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="tab-container d-flex justify-content-center">
                        <ul class="nav" id="tabbar" role="tablist">
                            <li class="nav__item">
                                <a class="tab-title {{ $idActive == '' ? 'active'  : ''}}"  href="{{route('frontend.tuyendung_listing_landing_page', ['tuyendung_listing_landing_page' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_listing_landing_page')])}}"
                                   >Tất cả</a>
                            </li>
                            @foreach($option as $val)
                                <li class="nav__item">
                                    <a class="tab-title {{ $idActive == $val['id']  ? 'active'  : ''}}" href="{{route('frontend.tuyendung_listing_landing_page', ['id'=> $val['id'] ,'tuyendung_listing_landing_page' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_listing_landing_page')])}}" >{{$val['detail'][0]['name']}}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Content tab --}}

                    <div class="tab-content" id="myTabContent">
                        <div class="filter">
                            <h2 class="h-section-custom">Tất cả</h2>

                            <div class="d-sm-flex m-flex">
                                <div class="custom-select">
                                    @include('layouts.common.custom-select-option-tuyen-dung-landing-page', [
                                        'label' => $optionPhongBan[$phongban] ?? 'Phòng ban',
                                        'name' => 'phong-ban',
                                        'otherName' => 'location',
                                        'otherValue' => $diadiem,
                                        'page' => $currentPage,
                                        'filter' => true,
                                        'data' => $optionPhongBan
                                    ])
                                </div>
                                <div class="custom-select">
                                    @include('layouts.common.custom-select-option-tuyen-dung-landing-page', [
                                        'label' => $optionDiadiem[$diadiem] ?? 'Địa điểm',
                                        'name' => 'location',
                                        'otherName' => 'phong-ban',
                                        'otherValue' => $phongban,
                                         'page' => $currentPage,
                                        'filter' => true,
                                        'data' => $optionDiadiem
                                    ])
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade show active mt-4" id="all-tab-pane" role="tabpanel" aria-labelledby="all-tab"
                             tabindex="0">
                            <div class="small-screen-slice">
                                {{-- prev class: giai-phap-bao-hiem --}}
                                <div class="grid" style="--bs-gap: 1.125rem;">
                                    @foreach($optionAll as $k => $v)
                                        {{-- prev class: swiper-slide --}}
                                        <div class="g-col-12 g-col-md-6 radius-24">
                                            @include('layouts.common.item-tuyen-dung-landing-page',['importCssJs' => $k == 0 ? true : false])
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-12 text-center align-self-center mt-5">
                                    {!! $optionAll->links('layouts.common.pagination', ['data'=> $optionAll,'linkLimit'=> $linkLimit]) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



{{--    <div class="col-12 text-center align-self-center">--}}
{{--        <nav aria-label="Page navigation">--}}

{{--            @if ($data->lastPage() >= 1)--}}
{{--                <ul class="pagination d-sm-flex justify-content-center">--}}
{{--                    <li class="page-item">--}}
{{--                        @if($data->currentPage() == 1)--}}
{{--                            <a class="page-link" >&lt;</a>--}}
{{--                        @else--}}
{{--                            <a class="page-link" href="{{ $data->url($data->currentPage()-1) }}">&lt;</a>--}}
{{--                        @endif--}}

{{--                    </li>--}}
{{--                    @for ($i = 1; $i <= $data->lastPage(); $i++)--}}
{{--                        <li class="page-item {{ ($data->currentPage() == $i) ? ' active' : '' }}">--}}
{{--                            <a class="page-link" href="{{ $data->url($i) }}">{{ $i }}</a>--}}
{{--                        </li>--}}
{{--                    @endfor--}}
{{--                    <li class="page-item">--}}
{{--                        @if($data->currentPage() < $data->lastPage())--}}
{{--                            <a class="page-link" href="{{ $data->url($data->currentPage()+1) }}" >&gt;</a>--}}
{{--                        @else--}}
{{--                            <a class="page-link" >&gt;</a>--}}
{{--                        @endif--}}

{{--                    </li>--}}
{{--                </ul>--}}
{{--            @endif--}}
{{--        </nav>--}}
{{--    </div>--}}

@endsection
