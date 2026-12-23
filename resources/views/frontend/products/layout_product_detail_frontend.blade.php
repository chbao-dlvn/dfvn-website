@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite([
    'resources/frontend/sass/page/partials/_swiper-pagination.scss',
    'resources/frontend/sass/page/product.scss',
    'resources/frontend/sass/page/partials/_distribute-channel-slider.scss',
    'resources/frontend/sass/page/partials/_section-header.scss',
    'resources/frontend/sass/page/partials/_section-space.scss',
    'resources/frontend/sass/page/partials/_external-link.scss',
    'resources/frontend/sass/page/partials/cal-fee-box.scss',
    'resources/frontend/sass/page/partials/_custom-select-option.scss',
    'resources/frontend/sass/page/partials/_apply-now-btn.scss',
    ])

@endsection

@section('content')
    @include('layouts.common.group-btn-product')
    @include('layouts.common.one-banner', $listBanner)
{{--    @include('layouts.common.search')--}}

    @if(request()->query('flow') === 'nav')
        <div class="container section-top product-detail-page">
            <div class="accordion accordion-flush" id="accordionCustom">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                            {!! getSettingEdit('product_detail_sec1_collapse') !!}
                        </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse cus" aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                        <div class="row">
                            <div class="col-12 col-md-5 ps-lg-0">
                                <div class="position-relative photo-frame">
                                    <picture class="position-relative">
                                        <img title="{!! config('global.title_img_default') !!}" class="img-fluid" width="auto" height="auto"
                                             src="{{ env('APP_URL').$dataLayout['layout_product_detail__sec1_image']??'' }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                                    </picture>
                                </div>
                            </div>
                            <div class="col-12 col-md-7 product-quote mt-4 mt-md-0 photo-quote">
                                <div>
                                    <p class="product-quote__title block-quote">
                                        <q>{{ $dataLayout['layout_product_detail__sec1_text1']??'' }}</q></p>
                                </div>
                                <p class="product-quote__desc mb-0 mt-4 mt-lg-5">
                                    {{ $dataLayout['layout_product_detail__sec1_text2']??'' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="flush-headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                            {!! getSettingEdit('product_detail_sec2_collapse') !!}
                        </button>
                    </h2>
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                        @if(isset($dataLayout['layout_product_detail__sec2_promotion']) && $dataLayout['layout_product_detail__sec2_promotion'] !== null)
                            <div class="promotion-wrapper">
                                <div class="d-flex flex-column justify-content-center">
                                    <picture class="">
                                        <source media="(min-width: 768px)"
                                                srcset="{{ env('APP_URL').$dataLayout['layout_product_detail__sec2_promotion'] }}" />
                                        <img title="{!! config('global.title_img_default') !!}" class="img-fluid" width="auto" height="auto"
                                             src="{{ isset($dataLayout['layout_product_detail__sec2_promotion_mobile']) ? env('APP_URL').$dataLayout['layout_product_detail__sec2_promotion_mobile']:env('APP_URL').$dataLayout['layout_product_detail__sec2_promotion'] }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                                    </picture>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    @else

        {{-- Quote --}}
        {{--    TODO remove margin,add banner--}}
        <div class="container section-top">

            <div class="row">
                <div class="col-12 col-md-5 ps-lg-0">
                    <div class="position-relative photo-frame">
                        <picture class="position-relative">
                            <img title="{!! config('global.title_img_default') !!}" class="img-fluid" width="auto" height="auto"
                                 src="{{ env('APP_URL').$dataLayout['layout_product_detail__sec1_image']??'' }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                        </picture>
                    </div>
                </div>
                <div class="col-12 col-md-7 product-quote mt-4 mt-md-0 photo-quote">
                    <div>
                        <p class="product-quote__title block-quote">
                            <q>{{ $dataLayout['layout_product_detail__sec1_text1']??'' }}</q></p>
                    </div>
                    <p class="product-quote__desc mb-0 mt-4 mt-lg-5">
                        {{ $dataLayout['layout_product_detail__sec1_text2']??'' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Promotion banner block  promotion-top --}}
        @if(isset($dataLayout['layout_product_detail__sec2_promotion']) && $dataLayout['layout_product_detail__sec2_promotion'] !== null)
        <div class="container section-top">
            <div class="promotion-wrapper">
                <div class="d-flex flex-column justify-content-center">
                    <picture class="">
                        <source media="(min-width: 768px)"
                                srcset="{{ env('APP_URL').$dataLayout['layout_product_detail__sec2_promotion'] }}" />
                        <img title="{!! config('global.title_img_default') !!}" class="img-fluid" width="auto" height="auto"
                             src="{{ isset($dataLayout['layout_product_detail__sec2_promotion_mobile']) ? env('APP_URL').$dataLayout['layout_product_detail__sec2_promotion_mobile']:env('APP_URL').$dataLayout['layout_product_detail__sec2_promotion'] }}" loading="lazy" alt="{{ config('global.alt_default') }}">
                    </picture>
                </div>
            </div>
        </div>
        @endif
    @endif

    {{-- Ưu điểm nổi bật --}}
    <div class="container section-top reset-container-mobile product-detail-page">
        <div class="advantages-wrapper radius-24 position-relative bg-color-3">

            <div class="section-header text-center">
                <p class="section-header__subtitle m-0">{{ $dataLayout['layout_product_detail__sec3_description'] }}</p>
                <h2 class="section-header__title m-0">{{ $dataLayout['layout_product_detail__sec3_title'] }}</h2>
            </div>
            <div class="outstanding-advantages__slider">
                <div class="swiper advantagesSwiper">
                    <div class="swiper-wrapper
                        {{ (isset($dataLayout['layout_product_detail__sec3_item4_title']) && $dataLayout['layout_product_detail__sec3_item4_title'] !== "") ? '': 'justify-content-center' }}">
                        @for($i = 1; $i <= 6; $i++)
                            @if(isset($dataLayout['layout_product_detail__sec3_item'.$i.'_title'])
                                 && $dataLayout['layout_product_detail__sec3_item'.$i.'_title'] !== "")

                                @php
                                    $list = [
                                        'icon' => 'layout_product_detail__sec3_item'.$i.'_icon',
                                        'title' => 'layout_product_detail__sec3_item'.$i.'_title',
                                        'desc' => 'layout_product_detail__sec3_item'.$i.'_description',
                                    ]
                                @endphp
                                <div class="swiper-slide be-pattern {{ $i > 1 ? 'mt-4 mt-md-0':'' }} ">
                                    <div class="advantages-item d-block h-100 border border-white text-center">
                                        <div class="advantages-item__icon mx-auto">
                                            <lord-icon
                                                src="{{ url($dataLayout[$list['icon']])}}"
                                                trigger="hover"
                                                target=".advantages-item"
                                                colors="primary:#de181f,secondary:#121330"
                                                style="width:{{ $width??48 }}px;height:{{ $height??48 }}px">
                                            </lord-icon>
                                        </div>
                                        <p class="advantages-item__title flex-grow-1">{{ $dataLayout[$list['title']] }}</p>
                                        <p class="advantages-item__desc">
                                            {{ $dataLayout[$list['desc']] }}
                                        </p>
                                    </div>
                                </div>

                            @endif
                        @endfor
                    </div>
                    <div class="swiper-pagination-add-on-product text-center"></div>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-center">
                @if($dataLayout['layout_product_detail__sec3_link1'] !== "")
                    <a target="{{ strpos( $dataLayout['layout_product_detail__sec3_linkto1'], '.pdf') === false ? '' : '_blank' }}" href="{{ $dataLayout['layout_product_detail__sec3_linkto1'] }}" class="advantages-wrapper__more-link d-flex flex-row align-items-center  svg-all-white">
                        @include('frontend.partials.svg.department')
                        <h3>{{ $dataLayout['layout_product_detail__sec3_link1'] }}</h3>
                        @include('frontend.partials.svg.angles-right')
                    </a>
                @endif
                @if($dataLayout['layout_product_detail__sec3_link2'] !== "")
                    <a target="{{ strpos($dataLayout['layout_product_detail__sec3_linkto2'], '.pdf') === false ? '' : '_blank' }}" href="{{ $dataLayout['layout_product_detail__sec3_linkto2'] }}" class="advantages-wrapper__more-link item-center smaller-svg d-flex flex-row align-items-center  svg-all-white">
                        @include('frontend.partials.svg.privacy-policy')
                        <h3>{{ $dataLayout['layout_product_detail__sec3_link2'] }}</h3>
                        @include('frontend.partials.svg.angles-right')
                    </a>
                @endif
                @if($dataLayout['layout_product_detail__sec3_link3'] !== "")
                    <a target="{{ strpos($dataLayout['layout_product_detail__sec3_linkto3'], '.pdf') === false ? '' : '_blank' }}" href="{{ $dataLayout['layout_product_detail__sec3_linkto3'] }}" class="advantages-wrapper__more-link d-flex flex-row align-items-center  svg-all-white">
                        @include('frontend.partials.svg.invoice-receipt-validating-ticket')
                        <h3>{{ $dataLayout['layout_product_detail__sec3_link3'] }}</h3>
                        @include('frontend.partials.svg.angles-right')
                    </a>
                @endif
            </div>

            <div class="d-flex justify-content-center view-more-btn-wrapper">
                <a href="{{ route('frontend.GPBH_index',['giai_phap_bao_hiem' => \Illuminate\Support\Facades\Lang::get('routes.giai_phap_bao_hiem')]) }}" class="dai-btn uu-diem-noi-bat rounded-pil">
                    Xem thêm các giải pháp khác
                </a>
            </div>
        </div>
    </div>

    @if(!empty($listRelated))
        <div class="section-top">
            {{--    Sản phẩm bổ trợ--}}
            @php
            $listRelated = moveItemToFirstPosition($listRelated,'bao-hiem-cham-soc-suc-khoe-toan-cau-24-7');
          
               
                
            @endphp
            @include('layouts.common.product-package-slider',[
                'title' => $dataLayout['layout_product_detail__sec4_title']??'text',
                'desc' => $dataLayout['layout_product_detail__sec4_description']??'text',
                'swiper_class' => 'san-pham-bo-tro',
                'pagination_class' => 'swiper-pagination-san-pham-bo-tro',
                'hide_view_more' => false,
                'tab_id'=> 4,
                'slide' => $listRelated,
                'key' => null
            ])
        </div>
    @endif

    {{-- Công cụ tính phí --}}

    @include('layouts.common.tool-cal-fee',[])

    {{-- External block --}}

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


    @if(Auth::check())

        @php
            $has_permission = canPreviewPost(true);
            $can_action = false;

            if($has_permission && $page->status == 0){
                $can_action = true;
            }

            $route = 'admin.products.edit';

        @endphp

        @if($can_action)
            <div style="position:fixed;top: 30%;right: 10px;z-index:9999;" class="d-flex flex-column align-items-end justify-content-end">
                <button onclick="event.preventDefault();confirmPublish();" style="border: 0;padding: 7px 20px;border-radius: 7px;background-color: #de191e;color: #FFF;">Publish</button>
                <a href="{{ route($route, $page->id ) }}" class="mt-2" style="border: 0;padding: 7px 20px;border-radius: 7px;background-color: #D2A143;color: #FFF;">Edit</a>
            </div>
            @push('scripts')
                <script>
                    function confirmPublish(){
                        //document.getElementById('publish_news').submit();
                        fetch(`{{ route('admin.products.destroy', $page->id) }}`,{
                            method: "DELETE",
                            credentials: "same-origin",
                            body: JSON.stringify({typeLog: 'publish', name: 'status', id: '{{ $page->id }}', '_token':'{{ csrf_token() }}'}),
                            headers: {
                                "Content-Type": "application/json",
                                "X-Csrf-Token": '{{ csrf_token() }}'
                            },
                        })
                            .then(response => response.json())
                            .then(response => {
                                console.log(response);
                                alert('Publish successful');
                                window.location.href = '';
                            })
                    }
                </script>
            @endpush

        @endif
    @endif



    {{-- Contact form --}}
    <div class="section-top">
        @include('layouts.common.support-form',['product' => 1, "product_name" => $page->name])
    </div>

    @if(!empty($kenhPP))
        {{-- Kênh phân phối --}}
        <div class="container section-top">
            @include('layouts.common.distribute-channel-slider',[
                'title'=> 'product_detail_kenhphanphoi',
                'class' => 'title-40',
                'dataSlide' => $kenhPP ?? []
            ])
        </div>
    @endif
@endsection

@push('scripts')

    @vite([
    'resources/frontend/js/page/product.js',
    'resources/frontend/js/page/partials/custom-select-option.js',
    ])

@endpush

