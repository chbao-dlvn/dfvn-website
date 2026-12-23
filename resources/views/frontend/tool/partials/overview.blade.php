<section class="sec-1 info">
    <div class="container">
        <div class="row">
            <h1 class="h-section text-center">{!! getSettingEdit('tool-overview-chao') !!}</h1>
            <div class="col-12 col-md-5 ps-lg-0">
                <div class="position-relative photo-frame">
                    <picture class="position-relative">
                        {!! getSettingEdit('overview_tool_sec1_image',['alt'=> config('global.alt_default') ,'class' => 'img-fluid img-thong-tin-quy']) !!}
{{--                        <img class="img-fluid img-thong-tin-quy" src="{{ Vite::asset('resources/frontend/images/tool/tool-img1.png') }}"--}}
{{--                             loading="lazy" alt="{{ config('global.alt_default') }}" width="auto" height="auto" title="{{ config('global.title_img_default') }}">--}}
                    </picture>
                </div>
            </div>
            <div class="col-12 col-md-7 ps-0 product-quote mt-4 mt-md-0 photo-quote">
                <p class="product-quote__desc">
                    {!! getSettingEdit('tool-overview-nguoinhat') !!}
                </p>
                <div class="swap-text mb-0 mt-2 mt-lg-3">
                    <p class="product-quote__title block-quote">
                        <q>{!! getSettingEdit('tool-overview-haycung') !!}</q>
                    </p>
                </div>
                <div class="box-video ">
                    <div class="media">
                        {!! getSettingEdit('tool-overview-image-video') !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="sec-2 info-slide">
    <div class="container">
        <div class="row">
            <h2 class="h-section text-center">{!! getSettingEdit('tool-overview-chaomung') !!}</h2>

            <div class="col-12 col-lg-10 m-auto">
                <div class="box-slide">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide" data-value="1">
                                <img class="align-self-center mr-3 img-fluid w-100" src="{{ Vite::asset('resources/frontend/images/tool/item1.png') }}"
                                     loading="lazy" alt="{{ config('global.alt_default') ?? 'image' }}" width="auto" height="auto" title="{{ config('global.title_img_default') }}">
                            </div>
                            <div class="swiper-slide" data-value="2">
                                <img class="align-self-center mr-3 img-fluid w-100" src="{{ Vite::asset('resources/frontend/images/tool/item2.png') }}"
                                     loading="lazy" alt="{{ config('global.alt_default') ?? 'image' }}" width="auto" height="auto" title="{{ config('global.title_img_default') }}">
                            </div>
                            <div class="swiper-slide" data-value="3">
                                <img class="align-self-center mr-3 img-fluid w-100" src="{{ Vite::asset('resources/frontend/images/tool/item3.png') }}"
                                     loading="lazy" alt="{{ config('global.alt_default') ?? 'image' }}" width="auto" height="auto" title="{{ config('global.title_img_default') }}">
                            </div>
                        </div>
                        <div class="swiper-pagination-product text-center"></div>
                    </div>
                    <div class="step text-center">
                        <div id="step-content-1" class="info-step d-none m-auto text-center">
                            <p class="step">{!! getSettingEdit('tool-overview-buoc1') !!}</p>
                            <p class="step-desc">{!! getSettingEdit('tool-overview-buoc1_desc') !!}</p>
                        </div>
                        <div id="step-content-2" class="info-step d-none m-auto text-center">
                            <p class="step">{!! getSettingEdit('tool-overview-buoc2') !!}</p>
                            <p class="step-desc">{!! getSettingEdit('tool-overview-buoc2_desc') !!}</p>
                        </div>
                        <div id="step-content-3" class="info-step d-none m-auto text-center">
                            <p class="step">{!! getSettingEdit('tool-overview-buoc3') !!}</p>
                            <p class="step-desc">{!! getSettingEdit('tool-overview-buoc3_desc') !!}</p>
                        </div>
                    </div>
                </div>
                <div class="box-btn text-center">
                    <button @click="goToStep(1); scrollTo(80)" class="btn-start">Bắt đầu tính phí</button>
                </div>
            </div>

        </div>
    </div>
</section>
