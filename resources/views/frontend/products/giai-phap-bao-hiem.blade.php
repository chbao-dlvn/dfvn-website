@extends('layouts.app')
@section('title',  $data->seo_title ??$data->name ?? 'Daiichi Việt Nam' )
@section('description', $data->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $data->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$data->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
        'resources/frontend/sass/page/partials/_swiper-pagination.scss',
        'resources/frontend/sass/page/partials/_section-header.scss',
        'resources/frontend/sass/page/partials/_section-space.scss',
        'resources/frontend/sass/page/giai-phap-bao-hiem.scss',
        'resources/frontend/sass/page/partials/_external-link.scss',
        'resources/frontend/sass/page/product.scss',
        'resources/frontend/sass/page/partials/_custom-select-option.scss',
    ])
    <style>
        /*for temporary style on dev*/
    </style>
@endsection

@section('content')

    @include('layouts.common.one-banner', $banner)

    {{--    End banner --}}

    @include('layouts.common.search', ['filter' => $data->name])

    <?php
        $breadcrumb = [
                [
                    'title' => 'Về trang chủ', //require
                    'name-route' => 'frontend.home', //require
                    // 'params' => [], //option
                    'disable' => false, //require
                ],
                [
                    'title' => 'Giải pháp bảo hiểm', //require
                    'name-route' => 'frontend.about', //require
                    'params' => [
                        'about' => Lang::get('routes.about'),
                    ],
                    'disable' => true, //require
                ],
        ];
    ?>

    <div class="container custom-breadcrumb for-gpbh d-block d-lg-none">
        <div class="row">
            <div class="col-12">
                <ul class="breadcrumb mb-0 mobile d-flex align-items-center">
                    @foreach($breadcrumb as $k => $item)
                        <li class="breadcrumb-item d-flex {{ $item['disable'] ? 'active':'' }}">
                            @if ($k === 0)
                                @include('frontend/partials/svg/circle-arrow-left')
                            @endif

                            @if ($item['disable'])
                                {{ $item['title'] }}
                                @if ($k <= count($breadcrumb)-2)
                                    /
                                @endif
                            @else
                                <a href="{{ isset($item['params']) ? route($item['name-route'], $item['params']) : route($item['name-route']) }}">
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

     @php
     $listKey = [];
     foreach ($listProduct as $k => $v){
         array_push($listKey, $k);
     }
    
    
   

     @endphp
    {{--  Sản phẩm bổ trợ--}}
    <div class="section-top">

        @include('layouts.common.product-package-slider',[
            'title' => 'gpbh_atvtltc_title',
            'desc' => 'gpbh_atvtltc_desc',
            'swiper_class' => 'an-toan-tai-chinh',
            'pagination_class' => 'swiper-pagination-an-toan-tai-chinh',
            'hide_view_more' => false,
            'tab_id'=> 1,
            'slide' => $listProduct[$listKey[0]??'']??[],
            'key' => $listKey[0]??''
        ])
    </div>

    {{--  Sản phẩm bổ trợ--}}
    @php
         $listProduct = moveProductToTop($listProduct, 'bao-ve-va-cham-soc-suc-khoe_6', 'Tất cả', 'Chăm Sóc Sức Khoẻ Toàn Cầu 24/7');
         $listProduct = moveProductToTop($listProduct, 'bao-ve-va-cham-soc-suc-khoe_6', 'Chi phí y tế', 'Chăm Sóc Sức Khoẻ Toàn Cầu 24/7');
   
    @endphp
    <div class="section-top">
        @include('layouts.common.product-package-slider',[
            'title' => 'gpbh_bvcssk_title',
            'desc' => 'gpbh_bvcssk_desc',
            'swiper_class' => 'bao-ve-cham-soc-suc-khoe',
            'pagination_class' => 'swiper-pagination-bao-ve-cham-soc-suc-khoe',
            'hide_view_more' => false,
            'tab_id'=> 2,
            'slide' => $listProduct[$listKey[1]??'']??[],
            'key' => $listKey[1]??''
        ])
    </div>

    {{--  Sản phẩm bổ trợ padding-bottom-26 --}}
    <div class="section-top">
        @include('layouts.common.product-package-slider',[
            'title' => 'gpbh_plnvdn_title',
            'desc' => 'gpbh_plnvdn_desc',
            'swiper_class' => 'phuc-loi-nhan-vien-doanh-nghiep',
            'pagination_class' => 'swiper-pagination-phuc-loi-nhan-vien-doanh-nghiep swiper-pagination-height-0',
            'hide_view_more' => false,
            'tab_id'=> 3,
            'slide' => $listProduct[$listKey[2]??'']??[],
            'key' => $listKey[2]??''
        ])
    </div>

    {{-- Công cụ tính phí --}}
    @include('layouts.common.tool-cal-fee',[])

    {{-- External block --}}
    {{-- <div class="container section-space below-absolute-el"> --}}
        <div class="container d-flex flex-column flex-lg-row justify-content-center align-items-center section-top add-more-20 px-4 px-xl-0">

            @include('frontend.components.external-link.item',
            [
                'title' => 'Mua bảo hiểm trực tuyến',
                'class' => '',
                'icon' => 'frontend/partials/lord-icon/invoice',
                'link' => 'https://e.daiichilife.com.vn/?lang=vi'
            ])
            @include('frontend.components.external-link.item',
            [
                'title' => 'Chương trình ưu tiên tuyển sinh',
                'class' => ' mt-3 mt-lg-0 item-center',
                'icon' => 'frontend/partials/lord-icon/graduation',
                'link' => route('frontend.tuyensinh', ['tuyensinh' => Lang::get('routes.tuyensinh')])
            ])

            @include('frontend.components.external-link.item',
            [
                'title' => 'Thông tin lãi suất và giá sản phẩm',
                'class' => ' mt-3 mt-lg-0',
                'icon' => 'frontend/partials/lord-icon/receipt',
                'link' => route('frontend.info_quy', ['thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu')])
            ])

        </div>
    {{-- </div> --}}

    {{-- Contact form --}}
    <div class="section-top">
        @include('layouts.common.support-form',[

           ])
    </div>


@endsection

@push('scripts')

    @vite([
        'resources/frontend/js/page/giai-phap-bao-hiem.js',
        'resources/frontend/js/page/partials/custom-select-option.js',
    ])

@endpush
