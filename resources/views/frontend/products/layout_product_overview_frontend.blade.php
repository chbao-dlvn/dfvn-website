@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page->image ?? 'Daiichi Việt Nam')

@section('styles')
    @vite(['resources/frontend/sass/page/partials/_swiper-pagination.scss',
    'resources/frontend/sass/page/product-overview.scss',
    'resources/frontend/sass/page/partials/_distribute-channel-slider.scss',
    'resources/frontend/sass/page/partials/_section-space.scss',
    'resources/frontend/sass/page/partials/_external-link.scss',
    'resources/frontend/sass/page/partials/_custom-select-option.scss',
    ])
@endsection

@section('content')
    @if ($errors->any())
        @foreach ($errors->getMessages() as $k => $error)
            <p style="color: red;">{{ $k . ' : ' . $error[0] }}</p>
        @endforeach
    @endif

    {{--    Banner --}}
    @include('layouts/common/one-banner', $listBanner)

    {{--    End banner --}}

    @include('layouts/common/search', ['filter' => 'Giải pháp bảo hiểm'])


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
            'name-route' => 'frontend.about', //require
            'params' => [
                'about' => Lang::get('routes.about'),
            ],
            'disable' => true, //require
        ],
        [
            'title' => $page->name ?? 'Daiichi Việt nam', //require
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


    @if(request()->query('flow') === 'nav')
        <div class="container section-introduce introduce-margin">
            <div class="accordion accordion-flush" id="accordionCustom">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="flush-headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                            {!! getSettingEdit('product_overview_sec1_collapse') !!}
                        </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse cus"
                         aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                        <p class="text-center d-none d-md-block title-desktop"> {!!  $dataLayout['layout_product_overview__sec1_description']??'' !!}</p>
                        <div class="text-center d-md-none title-mobile">{!!  $dataLayout['layout_product_overview__sec1_description']??'' !!}</div>
                        <div class="d-flex flex-column d-md-flex flex-md-row align-items-center justify-content-center">
                            <div class="introduce-card flex-fill">
                                <div class="introduce-card__content">
                                    <div class="image">
                                        <lord-icon src="{{ url($dataLayout['layout_product_overview__sec1_item1_icon']??'/vendor/lordicon/wired-outline-957-team-work.json') }}" trigger="hover"
                                                   target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                   colors-hover="primary:#ffffff,secondary:#ffffff" style="width:48px;height:48px">
                                        </lord-icon>
                                    </div>
                                    <p class="title text-center">{{ $dataLayout['layout_product_overview__sec1_item1_title']??'' }}</p>
                                    <p class="description">{{ $dataLayout['layout_product_overview__sec1_item1_description']??'' }}</p>
                                </div>
                                <div class="introduce-card__background"></div>
                                <div class="introduce-card__border d-none d-lg-block"></div>
                            </div>
                            <div class="introduce-card flex-fill">
                                <div class="introduce-card__content">
                                    <div class="image">
                                        <lord-icon src="{{ url($dataLayout['layout_product_overview__sec1_item2_icon']??'vendor/lordicon/wired-outline-457-shield-security.json') }}" trigger="hover"
                                                   target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                   colors-hover="primary:#ffffff,secondary:#ffffff" style="width:48px;height:48px">
                                        </lord-icon>
                                    </div>
                                    <p class="title text-center">{{ $dataLayout['layout_product_overview__sec1_item2_title']??'' }}</p>
                                    <p class="description">{{ $dataLayout['layout_product_overview__sec1_item2_description']??'' }}</p>
                                </div>
                                <div class="introduce-card__background"></div>
                                <div class="introduce-card__border d-none d-lg-block"></div>
                            </div>
                            <div class="introduce-card flex-fill">
                                <div class="introduce-card__content">
                                    <div class="image">
                                        <lord-icon src="{{ url($dataLayout['layout_product_overview__sec1_item3_icon']??'vendor/lordicon/wired-outline-952-business-network.json') }}" trigger="hover"
                                                   target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                                   colors-hover="primary:#ffffff,secondary:#ffffff" style="width:48px;height:48px">
                                        </lord-icon>
                                    </div>
                                    <p class="title text-center">{{ $dataLayout['layout_product_overview__sec1_item3_title']??'' }}</p>
                                    <p class="description">{{ $dataLayout['layout_product_overview__sec1_item3_description']??'' }}</p>
                                </div>
                                <div class="introduce-card__background"></div>
                                <div class="introduce-card__border d-none d-lg-block"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    @else
        <div class="section-introduce introduce-margin">
            <div class="container">
                <p class="text-center d-none d-md-block title-desktop"> {!!  $dataLayout['layout_product_overview__sec1_description']??'' !!}</p>
                <div class="text-center d-md-none title-mobile">{!!  $dataLayout['layout_product_overview__sec1_description']??'' !!}</div>
                <div class="d-flex flex-column d-md-flex flex-md-row align-items-center justify-content-center">
                    <div class="introduce-card flex-fill">
                        <div class="introduce-card__content">
                            <div class="image">
                                <lord-icon src="{{ url($dataLayout['layout_product_overview__sec1_item1_icon']??'/vendor/lordicon/wired-outline-957-team-work.json') }}" trigger="hover"
                                           target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                           colors-hover="primary:#ffffff,secondary:#ffffff" style="width:48px;height:48px">
                                </lord-icon>
                            </div>
                            <p class="title text-center">{{ $dataLayout['layout_product_overview__sec1_item1_title']??'' }}</p>
                            <p class="description">{{ $dataLayout['layout_product_overview__sec1_item1_description']??'' }}</p>
                        </div>
                        <div class="introduce-card__background"></div>
                        <div class="introduce-card__border d-none d-lg-block"></div>
                    </div>
                    <div class="introduce-card flex-fill">
                        <div class="introduce-card__content">
                            <div class="image">
                                <lord-icon src="{{ url($dataLayout['layout_product_overview__sec1_item2_icon']??'vendor/lordicon/wired-outline-457-shield-security.json') }}" trigger="hover"
                                           target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                           colors-hover="primary:#ffffff,secondary:#ffffff" style="width:48px;height:48px">
                                </lord-icon>
                            </div>
                            <p class="title text-center">{{ $dataLayout['layout_product_overview__sec1_item2_title']??'' }}</p>
                            <p class="description">{{ $dataLayout['layout_product_overview__sec1_item2_description']??'' }}</p>
                        </div>
                        <div class="introduce-card__background"></div>
                        <div class="introduce-card__border d-none d-lg-block"></div>
                    </div>
                    <div class="introduce-card flex-fill">
                        <div class="introduce-card__content">
                            <div class="image">
                                <lord-icon src="{{ url($dataLayout['layout_product_overview__sec1_item3_icon']??'vendor/lordicon/wired-outline-952-business-network.json') }}" trigger="hover"
                                           target=".introduce-card" colors="primary:#121331,secondary:#de181f"
                                           colors-hover="primary:#ffffff,secondary:#ffffff" style="width:48px;height:48px">
                                </lord-icon>
                            </div>
                            <p class="title text-center">{{ $dataLayout['layout_product_overview__sec1_item3_title']??'' }}</p>
                            <p class="description">{{ $dataLayout['layout_product_overview__sec1_item3_description']??'' }}</p>
                        </div>
                        <div class="introduce-card__background"></div>
                        <div class="introduce-card__border d-none d-lg-block"></div>
                    </div>
                </div>
            </div>
        </div>

    @endif

    {{-- Giải pháp bảo hiểm --}}
    @php
        $listProduct = moveProductToTopStyle2($listProduct, 'Tất cả', 'bao-hiem-cham-soc-suc-khoe-toan-cau-24-7');
        $listProduct = moveProductToTopStyle2($listProduct, 'Chi phí y tế', 'bao-hiem-cham-soc-suc-khoe-toan-cau-24-7');
    @endphp

    <div class="section-solution solution-margin">
        <div class="container">
            <div class="swap-content position-relative bg-color-3">
                <h2 class="text-center h-section">{!! getSettingEdit('product_detail_sec4_title') !!}</h2>
                @if (count($listProduct) > 2)
                    <div class="tab-container d-flex justify-content-center">
                        <ul class="nav" id="tabbar" role="tablist">
                            @if(isset($listProduct))
                                @foreach($listProduct as $k => $s)
                                    <li class="nav__item">
                                        <a class="tab-title {{ formatUrl($k) == 'tat-ca'? 'active':'' }}" id="{{ formatUrl($k)}}-tab" data-bs-toggle="tab"
                                           href="#{{ formatUrl($k)}}-tab-pane" role="tab" aria-controls="{{ formatUrl($k) }}-tab-pane" aria-selected="true">{{ $k }}</a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>
                @endif

                {{-- Content tab --}}

                <div class="tab-content" id="myTabContent">
                    @if(isset($listProduct))
                        @foreach($listProduct as $k => $s)
                            <div class="tab-pane fade {{ formatUrl($k) == 'tat-ca'? 'show active':'' }}" id="{{ formatUrl($k)}}-tab-pane"
                                 role="tabpanel" aria-labelledby="{{ formatUrl($k)}}-tab" tabindex="0">
                                <div class="small-screen-slice">
                                    <div class="swiper giai-phap-bao-hiem">
                                        <div class="swiper-wrapper {{ count($s) < 4 ? 'justify-content-center': '' }}">
                                            @foreach ($s as $j => $item)

                                                <div class="swiper-slide be-pattern radius-24">
                                                    @include('layouts/common/item-product', [
                                                        'data' => [
                                                            'image' => $item[0]->thumbnail ??  '',
                                                            'class-image' => 'w-100',
                                                            'content' => [
                                                                'title-1' =>  $item[0]->sub_title ? $item[0]->sub_title : $item[0]->cate_name,
                                                                'title-2' => $item[0]->name,
                                                                'desc' => explode(',', $item[0]->short_description)??[],
                                                            ],
                                                            'link' => route('frontend.post_detail', [
                                                                'cateSlug' => $item[1]['parent_cate_slug'] ?? $item[0]->cate_alias,
                                                                'cateId'=> $item[1]['id'] ?? $item[0]->cate_id,
                                                                'postSlug' => $item[0]->alias,
                                                                'postId' => $item[0]->id
                                                            ]),
                                                        ],
                                                        'importCssJs' => $j == 0 ? true : false, // item đầu tiên phải true
                                                    ])
                                                </div>

                                            @endforeach

                                        </div>
                                        <div class="swiper-pagination-add-on-product text-center"></div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div class="text-center mt-4 mt-sm-0">
                    <a href="{{ route('frontend.GPBH_index',['giai_phap_bao_hiem' => \Illuminate\Support\Facades\Lang::get('routes.giai_phap_bao_hiem')]) }}" class="dai-btn product-overview">Xem thêm</a>
                </div>
            </div>

        </div>
    </div>

    <div data-id="{{$page->id}}" class="section-take hotnews-js d-none">
        @vite([
             "resources/frontend/sass/page/partials/_item-news.scss",
              "resources/frontend/sass/page/partials/_item-news-horizontal.scss"
         ])
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <p class="title-section">{!! $dataLayout['layout_product_overview__sec2_description']??'' !!}</p>
                    <h2 class="h-section">{!! $dataLayout['layout_product_overview__sec2_title']??'' !!}</h2>
                </div>
                <div class="col-lg-3 text-end align-self-center d-none d-lg-block">
                    <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/song-vui-khoe" class="dai-btn product-overview">Xem tất cả</a>
                </div>
            </div>

            <div class="row r-2 hotnews-content-js">

            </div>
        </div>
    </div>


{{--    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>--}}
{{--    <script>--}}
{{--        let id =  $('.hotnews-js').attr('data-id');--}}
{{--        if(id == 5 || id == 7 || id == 6){--}}
{{--            $.ajax({--}}
{{--                type: "POST",--}}
{{--                url: "/api/news/product",--}}
{{--                data : {id:  id},--}}
{{--                dataType: "json",--}}
{{--                success: function (msg) {--}}
{{--                    if(msg.status == 'success'){--}}
{{--                        $('.hotnews-js').removeClass('d-none');--}}
{{--                        $('.hotnews-content-js').html(msg.data);--}}
{{--                    }--}}
{{--                },--}}
{{--            });--}}
{{--        }--}}

{{--    </script>--}}

    {{-- Công cụ tính phí --}}
    @include('layouts.common.tool-cal-fee', [])

    <div
        class="container d-flex flex-column flex-lg-row justify-content-center align-items-center section-top add-more-20 px-4 px-xl-0">

        @include('frontend.components.external-link.item', [
            'title' => 'Mua bảo hiểm trực tuyến',
            'class' => '',
            'icon' => 'frontend/partials/lord-icon/invoice',
            'link' => 'https://e.daiichilife.com.vn/?lang=vi'
        ])
        @include('frontend.components.external-link.item', [
            'title' => 'Chương trình ưu tiên tuyển sinh',
            'class' => ' mt-3 mt-lg-0 item-center',
            'icon' => 'frontend/partials/lord-icon/graduation',
            'link' => route('frontend.tuyensinh', ['tuyensinh' => Lang::get('routes.tuyensinh')])
        ])

        @include('frontend.components.external-link.item', [
            'title' => 'Thông tin lãi suất và giá sản phẩm',
            'class' => ' mt-3 mt-lg-0',
            'icon' => 'frontend/partials/lord-icon/receipt',
            'link' => route('frontend.info_quy', ['thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu')])
        ])

    </div>


    {{-- Contact form --}}
    <div class="section-margin">
        @include('layouts.common.support-form', ['product' => 1, "product_name" => $page->name])
    </div>

@endsection

@push('scripts')
    @vite(['resources/frontend/js/page/product.js','resources/frontend/js/page/partials/custom-select-option.js',])

@endpush
