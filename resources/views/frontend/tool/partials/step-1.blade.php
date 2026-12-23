<section class="step-1">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="m-auto box-calculate">
                    <div class="box-head">
                        <div class="head-bottom">
                            <p class="label-banner">{!! getSettingEdit('tool-step1_nhapcanhan') !!}</p>
                            <div class="num">
                                <p class="step-num num-1 active">1</p>
                                <p class="step-num num-2">2</p>
                                <p class="step-num num-3">3</p>
                            </div>
                        </div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: 33.33%" aria-valuenow="33.33" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="box-body">
                        <p class="title-form">{!! getSettingEdit('tool-step1_haygiup') !!}</p>
                        <div class="row">
                            <div class="col-6 col-lg-4 px-0 px-md-2 pe-1 my-2">
                                <div class="input-container" :class="name !== '' ? 'active':''">
                                    <label for="name" class="label">Họ tên *</label>
                                    <input role="presentation" autocomplete="off" type="text" name="name" x-model="name" class="form-control input-custom " id="name" placeholder="Họ tên *"/>
                                    <label x-show="(showError && name === '')" id="name-error" class="error" for="name">Thông tin bắt buộc</label>
                                </div>
                            </div>
                            <div class="col-6 col-lg-4 px-0 px-md-2 ps-1 my-2">
                                <div class="custom-select">
                                    @include('layouts.common.custom-select-option-alpine', [
                                       'label' => 'Giới tính *',
                                       'name' => 'gender',
                                       'data' => [
                                           0 => 'Nữ',
                                           1 => 'Nam'
                                       ]
                                    ])
                                    <label x-show="(showError && gender === '')" id="gender-error" class="error" for="gender">Thông tin bắt buộc</label>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 px-2 my-2">
                                <div class="position-relative box-input-date input-container" :class="birthday !== '' ? 'active':''">
                                    <label for="birthday" class="label">Ngày sinh *</label>
                                    <input type="text" placeholder="DD/MM/YYYY" maxlength="10" x-model="birthday" id="birthday" class="form-control datepicker input-custom datetime-picker-cus flatpickr flatpickr-input" name="birthday">
                                    @include('frontend.partials.svg.arrow-down')
                                </div>
                                <label x-show="(showError && birthday === '')" id="birthday-error" class="error" for="birthday">Thông tin bắt buộc</label>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4 px-2 my-2">
                                <div class="input-container" :class="phone !== '' ? 'active':''">
                                    <label for="phone" class="label">Số điện thoại *</label>
                                    <input maxlength="10" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" role="presentation" autocomplete="off" type="tel"  x-model="phone" name="phone" class="form-control input-custom" id="phone" placeholder="Số điện thoại *">
                                </div>
                                <label x-show="(showError && phone === '')" id="phone-error" class="error" for="phone">Thông tin bắt buộc</label>
                                <label x-show="(showError && (phone.length !== 10 || !validatePhoneNumber()))" id="phone-error2" class="error" for="phone">Số điện thoại sai định dạng</label>
                            </div>
                            <div class="col-12 <?=request()->query('pro') === 'PLG' ? 'col-lg-8 plg':'col-lg-4' ?> px-2 my-2">
                                <div class="custom-select">
                                    @include('layouts.common.custom-select-option-alpine', [
                                          'label' => request()->query('pro') === 'PLG'? 'Ngân sách bảo hiểm của doanh nghiệp *':'Thu nhập theo năm *',
                                          'name' => 'income',
                                          'data' => [
                                              0 => 'Dưới 60.000.000 đồng',
                                              60000000 => '60.000.000 - 120.000.000 đồng',
                                              120000000 => '120.000.000 - 240.000.000 đồng',
                                              240000000 => '240.000.000 - 420.000.000 đồng',
                                              420000000 => '420.000.000 - 800.000.000 đồng',
                                              800000000 => 'Trên 800.000.000 đồng',
                                          ]
                                    ])
                                    <label x-show="(showError && income === '')" id="income-error" class="error" for="income">Thông tin bắt buộc</label>
                                </div>
                            </div>
                        </div>
                        <p x-show="showChoose" class="title-choose">Bạn muốn</p>
                        <div x-show="showChoose" class="box-choose">
{{--                            @desktop--}}
{{--                                --}}
{{--                            @enddesktop--}}
{{--                            @tablet--}}
{{--                                <div class="swiper chooseSwiper">--}}
{{--                                <div class="swiper-wrapper">--}}
{{--                                    <div class="item swiper-slide">--}}
{{--                                        <div class="info">--}}
{{--                                            <lord-icon--}}
{{--                                                src="/vendor/lordicon/tapping-credit-card.json"--}}
{{--                                                trigger="hover"--}}
{{--                                                target=".item"--}}
{{--                                                colors="primary:#de181f ,secondary:#121331"--}}
{{--                                                colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                                style="width:65px;height:65px">--}}
{{--                                            </lord-icon>--}}
{{--                                            <p class="desc">--}}
{{--                                                {!! getSettingEdit('tool-step1_dedanh') !!}--}}
{{--                                            </p>--}}
{{--                                        </div>--}}
{{--                                        <div class="form-check toggle-custom">--}}
{{--                                            <input x-model="choose_item" class="form-check-input" type="checkbox" name="choose_item" value="item1">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="item swiper-slide">--}}
{{--                                        <div class="info">--}}
{{--                                            <lord-icon--}}
{{--                                                src="/vendor/lordicon/bonds.json"--}}
{{--                                                trigger="hover"--}}
{{--                                                target=".item"--}}
{{--                                                colors="primary:#121331 ,secondary:#de181f"--}}
{{--                                                colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                                style="width:65px;height:65px">--}}
{{--                                            </lord-icon>--}}
{{--                                            <p class="desc">--}}
{{--                                                {!! getSettingEdit('tool-step1_dautu') !!}--}}
{{--                                            </p>--}}
{{--                                        </div>--}}
{{--                                        <div class="form-check toggle-custom">--}}
{{--                                            <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item2">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="item swiper-slide">--}}
{{--                                        <div class="info">--}}
{{--                                            <lord-icon--}}
{{--                                                src="/vendor/lordicon/home-safety.json"--}}
{{--                                                trigger="hover"--}}
{{--                                                target=".item"--}}
{{--                                                colors="primary:#121331 ,secondary:#de181f"--}}
{{--                                                colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                                style="width:65px;height:65px">--}}
{{--                                            </lord-icon>--}}
{{--                                            <p class="desc">--}}
{{--                                                {!! getSettingEdit('tool-step1_baove') !!}--}}
{{--                                            </p>--}}
{{--                                        </div>--}}
{{--                                        <div class="form-check toggle-custom">--}}
{{--                                            <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item3">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="item swiper-slide">--}}
{{--                                        <div class="info">--}}
{{--                                            <lord-icon--}}
{{--                                                src="/vendor/lordicon/save.json"--}}
{{--                                                trigger="hover"--}}
{{--                                                target=".item"--}}
{{--                                                colors="primary:#de181f ,secondary:#121331"--}}
{{--                                                colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                                style="width:65px;height:65px">--}}
{{--                                            </lord-icon>--}}
{{--                                            <p class="desc">--}}
{{--                                                {!! getSettingEdit('tool-step1_huu_tri') !!}--}}
{{--                                            </p>--}}
{{--                                        </div>--}}
{{--                                        <div class="form-check toggle-custom">--}}
{{--                                            <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item4">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="mt-4 swiper-pagination-add-on-product chance-experiment text-center"></div>--}}
{{--                            </div>--}}
{{--                            @endtablet--}}
{{--                            @mobile--}}
{{--                                <div class="item mb-3">--}}
{{--                                    <div class="info">--}}
{{--                                        <lord-icon--}}
{{--                                            src="/vendor/lordicon/tapping-credit-card.json"--}}
{{--                                            trigger="hover"--}}
{{--                                            target=".item"--}}
{{--                                            colors="primary:#de181f ,secondary:#121331"--}}
{{--                                            colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                            style="width:65px;height:65px">--}}
{{--                                        </lord-icon>--}}
{{--                                        <p class="desc">--}}
{{--                                            {!! getSettingEdit('tool-step1_dedanh') !!}--}}
{{--                                        </p>--}}
{{--                                    </div>--}}
{{--                                    <div class="form-check toggle-custom">--}}
{{--                                        <input x-model="choose_item" class="form-check-input" type="checkbox" name="choose_item" value="item1">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="item mb-3">--}}
{{--                                    <div class="info">--}}
{{--                                        <lord-icon--}}
{{--                                            src="/vendor/lordicon/bonds.json"--}}
{{--                                            trigger="hover"--}}
{{--                                            target=".item"--}}
{{--                                            colors="primary:#121331 ,secondary:#de181f"--}}
{{--                                            colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                            style="width:65px;height:65px">--}}
{{--                                        </lord-icon>--}}
{{--                                        <p class="desc">--}}
{{--                                            {!! getSettingEdit('tool-step1_dautu') !!}--}}
{{--                                        </p>--}}
{{--                                    </div>--}}
{{--                                    <div class="form-check toggle-custom">--}}
{{--                                        <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item2">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="item mb-3">--}}
{{--                                    <div class="info">--}}
{{--                                        <lord-icon--}}
{{--                                            src="/vendor/lordicon/home-safety.json"--}}
{{--                                            trigger="hover"--}}
{{--                                            target=".item"--}}
{{--                                            colors="primary:#121331 ,secondary:#de181f"--}}
{{--                                            colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                            style="width:65px;height:65px">--}}
{{--                                        </lord-icon>--}}
{{--                                        <p class="desc">--}}
{{--                                            {!! getSettingEdit('tool-step1_baove') !!}--}}
{{--                                        </p>--}}
{{--                                    </div>--}}
{{--                                    <div class="form-check toggle-custom">--}}
{{--                                        <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item3">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <div class="item mb-3">--}}
{{--                                    <div class="info">--}}
{{--                                        <lord-icon--}}
{{--                                            src="/vendor/lordicon/save.json"--}}
{{--                                            trigger="hover"--}}
{{--                                            target=".item"--}}
{{--                                            colors="primary:#de181f ,secondary:#121331"--}}
{{--                                            colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                            style="width:65px;height:65px">--}}
{{--                                        </lord-icon>--}}
{{--                                        <p class="desc">--}}
{{--                                            {!! getSettingEdit('tool-step1_huu_tri') !!}--}}
{{--                                        </p>--}}
{{--                                    </div>--}}
{{--                                    <div class="form-check toggle-custom">--}}
{{--                                        <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item4">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            @endmobile--}}
                            <div class="swiper1 chooseSwiper1">
                                <div class="swiper-wrapper1 d-sm-flex" style="gap: 15px;">
                                    <div class="item swiper-slide1 mb-3 mb-sm-0">
                                        <div class="info">
                                            <lord-icon
                                                src="/vendor/lordicon/tapping-credit-card.json"
                                                trigger="hover"
                                                target=".item"
                                                colors="primary:#de181f ,secondary:#121331"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:65px;height:65px">
                                            </lord-icon>
                                            <p class="desc">
                                                {!! getSettingEdit('tool-step1_dedanh') !!}
                                            </p>
                                        </div>
                                        <div class="form-check toggle-custom">
                                            <input x-model="choose_item" class="form-check-input" type="checkbox" name="choose_item" value="item1">
                                        </div>
                                    </div>
                                    <div class="item swiper-slide1 mb-3 mb-sm-0">
                                        <div class="info">
                                            <lord-icon
                                                src="/vendor/lordicon/bonds.json"
                                                trigger="hover"
                                                target=".item"
                                                colors="primary:#121331 ,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:65px;height:65px">
                                            </lord-icon>
                                            <p class="desc">
                                                {!! getSettingEdit('tool-step1_dautu') !!}
                                            </p>
                                        </div>
                                        <div class="form-check toggle-custom">
                                            <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item2">
                                        </div>
                                    </div>
                                    <div class="item swiper-slide1 mb-3 mb-sm-0">
                                        <div class="info">
                                            <lord-icon
                                                src="/vendor/lordicon/home-safety.json"
                                                trigger="hover"
                                                target=".item"
                                                colors="primary:#121331 ,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:65px;height:65px">
                                            </lord-icon>
                                            <p class="desc">
                                                {!! getSettingEdit('tool-step1_baove') !!}
                                            </p>
                                        </div>
                                        <div class="form-check toggle-custom">
                                            <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item3">
                                        </div>
                                    </div>
{{--                                    <div class="item swiper-slide">--}}
{{--                                        <div class="info">--}}
{{--                                            <lord-icon--}}
{{--                                                src="/vendor/lordicon/save.json"--}}
{{--                                                trigger="hover"--}}
{{--                                                target=".item"--}}
{{--                                                colors="primary:#de181f ,secondary:#121331"--}}
{{--                                                colors-hover="primary:#ffffff,secondary:#ffffff"--}}
{{--                                                style="width:65px;height:65px">--}}
{{--                                            </lord-icon>--}}
{{--                                            <p class="desc">--}}
{{--                                                {!! getSettingEdit('tool-step1_huu_tri') !!}--}}
{{--                                            </p>--}}
{{--                                        </div>--}}
{{--                                        <div class="form-check toggle-custom">--}}
{{--                                            <input class="form-check-input" x-model="choose_item" type="checkbox" name="choose_item" value="item4">--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                </div>
{{--                                <div class="mt-4 swiper-pagination-add-on-product chance-experiment text-center"></div>--}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="group-bottom">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="m-auto box-calculate box-calculate-custom">
                        <button type="button" class="btn-prev" x-on:click="goToStep('overview'); scrollTo(0)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                                <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="26" height="27">
                                    <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0_7901_40792)">
                                    <path d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292" stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </g>
                            </svg>
                            @desktop
                                Quay lại
                            @enddesktop
                        </button>
                        <button type="button" x-on:click="submitFormStep1(); scrollTo(80)" class="btn-next">Bước tiếp theo</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>
