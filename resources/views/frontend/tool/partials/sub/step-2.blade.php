<section class="step-2 v2">
    <div class="container">
        <div class="row" x-data="dataTemp">
            <div class="col-12">
                <div class="m-auto box-calculate">
                    <div x-show="step2 !== 'tu_van'" class="box-head">
                        <div class="head-bottom">
                            <p class="label-banner">Xác nhận nhu cầu</p>
                            <div class="num">
                                <p class="step-num num-1 done">
                                    <svg width="23" height="18" viewBox="0 0 23 18" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.8226L7.95161 15.2742L21.5 1.72583" stroke="#EB9B2E"
                                              stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                </p>
                                <p class="step-num num-2 active">2</p>
                                <p class="step-num num-3">3</p>
                            </div>
                        </div>
                    </div>
                    <div x-show="step2 !== 'tu_van'" class="progress">
                        <div class="progress-bar" role="progressbar" style="width: 66.66%" aria-valuenow="66.66"
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    <div x-show="step2 === 2.1" class="box-body box-2-3" x-transition>
                        <p class="name-label"><span x-text="dataForm1.name"></span> ơi</p>
                        <p class="label-1">Tổng phí bảo hiểm dự kiến năm đầu cho giải pháp bạn chọn là</p>

                        <template x-if="currentSub !== 'HCO'">
                            <p class="text-center label-money" x-text="dataResponse.data !== undefined ? (formatNum(parseInt(dataResponse.data.ProductPremium[1].YPremiumAmt)) + ' đồng') : ''"></p>
                        </template>
                        <template x-if="currentSub === 'HCO'  || currentSub === 'HCO_3'">
                            <div class="content-box-2-3 hco">
                                <div class="card sub ms-auto me-auto mb-4">
                                    <div class="card-header text-center">
                                        <p class="name-product text-center" x-html="currentSub === 'HCO' ? 'Bảo Hiểm Chăm Sóc <br>Sức Khoẻ Toàn Cầu' : 'Bảo Hiểm Chăm Sóc <br>Sức Khoẻ Toàn Cầu 24/7' " ></p>
                                        <p class="label-product">Chương trình</p>
                                        <p class="text-center label-money">
                                            <span x-text="
                                            dataForm1.income === '150000000' ? 'Cơ bản' :
                                            dataForm1.income === '300000000' ? 'Phổ thông' :
                                            dataForm1.income === '600000000' ? 'Đặc biệt' :
                                            dataForm1.income === '1000000000' ? 'Cao cấp' :
                                            dataForm1.income === '2000000000' ? 'Thịnh vượng' : 
                                            'Không xác định'
                                            "></span>
                                            <span x-text="formatNum(parseInt(dataForm1.income))  + ' đồng'"></span>
                                        </p>
                                    </div>
                                    <div class="card-body">
                                        <div class="box-content">
                                            <div class="d-flex box-content-2-3 title">
                                                <p class="label-year-1">Quyền lợi</p>
                                                <p class="year-label">Bảo hiểm</p>
                                            </div>
                                            <template x-if="checkNoiTru()" >
                                                <div class="d-flex box-content-2-3">
                                                    <p class="label-year-1">Nội trú ( Đồng chi trả <span x-text="
                                                        currentSub === 'HCO_3' 
                                                        ? (dataForm1.age <= 5 ? '30%' : '0%') 
                                                        : (dataForm1.age <= 5 ? '20%' : '0%')
                                                        "></span>)</p>
                                                    <p class="year-label value" x-text="dataResponse.data !== undefined ? (formatNum(parseInt(dataResponse.data.ProductPremium[1].HCPremium[0].YPremiumAmt))) : ''"></p>
                                                </div>
                                            </template>
                                            <template x-if="checkNgoaiTru()">
                                                <div class="d-flex box-content-2-3" :class="checkCSR() === false? 'last':''">
                                                    <p class="label-year-1">Ngoại trú</p>
                                                    <p class="year-label value" x-text="dataResponse.data !== undefined ? (formatNum(parseInt(dataResponse.data.ProductPremium[1].HCPremium[1].YPremiumAmt))) : ''"></p>
                                                </div>
                                            </template>
                                            <template x-if="checkCSR()">
                                                <div class="d-flex box-content-2-3 last">
                                                    <p class="label-year-1">Chăm sóc răng</p>
                                                    <p class="year-label value" x-text="dataResponse.data !== undefined ? (formatNum(parseInt(dataResponse.data.ProductPremium[1].HCPremium[2].YPremiumAmt))) : ''"></p>
                                                </div>
                                            </template>

                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="d-flex box-money">
                                            <p class="money-label"><span x-text="dataResponse.data !== undefined ? (formatNum(parseInt(dataResponse.data.ProductPremium[1].YPremiumAmt))) : ''"></span> đồng/năm</p>
                                        </div>
                                        <p class="note-bottom">
                                            Lưu ý:<br>
                                            Để tham gia quyền lợi Ngoại trú và Chăm sóc răng miệng, bạn cần phải tham gia quyền lợi Nội trú.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <p x-show="currentSub === 'CI88_ADD_UL'" class="note text-center">
                            Phí bảo hiểm dự kiến này dựa trên thời hạn hợp đồng là <span x-text="dataResponse.data !== undefined ? (dataResponse.data.ProductPremium[1].PremiumTerm + ' năm') : 'x năm'"></span>
                        </p>

                        <p class="note text-center">Đây là phí bảo hiểm khi mua kèm với sản phẩm
                            <br class="d-block d-md-none">
                            <span x-text="productDefault === 'ULP5' ? 'An Tâm Song Hành': productDefault === 'ILP' ?'An Thịnh Đầu Tư' : 'Đại Gia An Phúc'"></span>
                        </p>

                        <p class="text-center label-note">Để tham gia sản phẩm bảo hiểm
                            <span x-text="currentSub === 'ADD3' 
                                ? 'Tai nạn' 
                                : currentSub === 'CI88_ADD_UL' 
                                ? 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện' 
                                : currentSub === 'HCO_3' 
                                ? 'Chăm Sóc Sức Khoẻ Toàn Cầu 24/7' 
                                : 'Chăm Sóc Sức Khoẻ Toàn Cầu';
                                "></span>, bạn cần phải chọn kèm một trong các giải pháp bảo hiểm chính bên dưới nhé!</p>

                        <p class="icon">+</p>
                        <p class="note-icon">Chọn sản phẩm chính</p>

                        <div class="slide-product">
                            <div class="swiper swiperProduct">
                                <div class="swiper-wrapper">
                                    <template x-if="step === 2">
                                        <template x-for="(value, index) in dataTemp" :key="index">
                                            <template x-if="checkShow(value.codeProduct)">
                                                <div class="swiper-slide swiper-slide-custom " :class="value.codeProduct === productDefault ? 'active-slide' : ''">
                                                    <div class="item" :class="value.codeProduct === productDefault ? 'active' : ''">
                                                        <div x-on:click="changeMainProduct(value.codeProduct)" class="card cursor-pointer item-product border-0 ">
                                                            <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                                 height="auto" loading="lazy"
                                                                 :alt="value.name" class="img-fluid card-img-top "
                                                                 :src="value.image">

                                                            <div class="card-body">
                                                                <p class="card-title" x-text="value.title1"></p>
                                                                <h3 class="card-title-2" x-text="value.name"></h3>
                                                                <ul>
                                                                    <template x-for="(v, i) in value.desc" :key="i">
                                                                        <li x-text="v"></li>
                                                                    </template>
                                                                </ul>
                                                                <div class="card-footer border-0 bg-transparent p-0">
                                                                    <a target="_blank" :href="value.link" class="btn-link">Xem chi tiết
                                                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                                             xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M11.6861 7.96208L11.6829 7.95933L8.87513 5.56532C8.77422 5.47543 8.65571 5.40507 8.52625 5.35825C8.39409 5.31044 8.25318 5.28812 8.11179 5.29259C7.9704 5.29707 7.83138 5.32825 7.70289 5.3843C7.57439 5.44035 7.459 5.52015 7.36349 5.61902C7.26798 5.71788 7.19427 5.83381 7.14668 5.96002C7.09909 6.08623 7.07859 6.22018 7.08637 6.354C7.09416 6.48781 7.13007 6.61881 7.192 6.7393C7.25335 6.85866 7.33901 6.96532 7.44403 7.05316L9.37812 8.70443L7.44183 10.3576L7.43638 10.3622L7.43108 10.367C7.23025 10.5489 7.1126 10.798 7.10333 11.061C7.09405 11.3241 7.19389 11.5801 7.38146 11.7743C7.56902 11.9684 7.82939 12.0852 8.10678 12.0997C8.38417 12.1142 8.65651 12.0252 8.86545 11.8517L8.87042 11.8475L11.6829 9.44953L11.6861 9.44678C11.7948 9.35248 11.8816 9.23779 11.941 9.10998C12.0004 8.98218 12.0311 8.84407 12.0311 8.70443C12.0311 8.56479 12.0004 8.42669 11.941 8.29889C11.8816 8.17108 11.7948 8.05638 11.6861 7.96208ZM3.33561 12.29C2.58713 11.2288 2.18759 9.98121 2.1875 8.70488C2.19109 6.99412 2.91003 5.35439 4.18694 4.14469C5.46384 2.93499 7.19466 2.25389 9.00046 2.25049C10.3477 2.25057 11.6646 2.62909 12.7848 3.33817C13.9051 4.04733 14.7783 5.0553 15.2939 6.23461C15.8096 7.41392 15.9445 8.71159 15.6816 9.9635C15.4187 11.2154 14.7699 12.3655 13.8172 13.268C12.8644 14.1707 11.6505 14.7853 10.3291 15.0344C9.00756 15.2834 7.63779 15.1556 6.39297 14.6671C5.14815 14.1786 4.08418 13.3514 3.33561 12.29Z"
                                                                                fill="#B5AC9C" stroke="#B5AC9C"></path>
                                                                        </svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                        </template>
                                    </template>
                                </div>
                                <div class="swiper-pagination-product text-center"></div>
                            </div>
                        </div>

                    </div>

                    <div x-show="step2 === 'tu_van'" class="box-body "
                         :class="step2 === 'tu_van' ? 'r-circle tu-van-ngay': ''" x-transition>
                        <p class="name-label-tu-van text-center"><span>Nhận tư vấn ngay</span></p>
                        <p class="label-tu-van">Hãy cung cấp thêm thông tin để chuyên viên Tư Vấn Tài Chính của chúng
                            tôi tư vấn cho bạn ngay.</p>

                        <div class="form-tu-van">
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <div class="input-container active">
                                        <label for="name" class="label">Tên của bạn *</label>
                                        <input type="text" name="name" x-model="name" class="form-control input-custom "
                                               id="name" placeholder="Tên của bạn *"/>
                                        <label x-show="(showError && name === '')" id="name-error" class="error"
                                               for="name">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="input-container active">
                                        <label for="phone" class="label">Số điện thoại *</label>
                                        <input maxlength="10"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" role="presentation" autocomplete="off" type="tel"  x-model="phone" name="phone" class="form-control input-custom" id="phone" placeholder="Số điện thoại *">
                                        <label x-show="(showError && phone === '')" id="phone-error" class="error"
                                               for="phone">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-container">
                                        <label for="email" class="label">E-mail</label>
                                        <input x-model="email" type="email" class="form-control input-custom"
                                               name="email" id="email_tuvan" placeholder="E-mail">
                                        <label x-show="(showError && email !== '' && !checkMail())" id="email-error" class="error" for="email">Sai định dạng email</label>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 mb-3 mb-lg-0">
                                    <div class="custom-select">
                                        @include('layouts.common.custom-select-option-alpine', [
                                            'label' => 'Tỉnh/Thành phố *',
                                            'name' => 'province',
                                            'data' => getProvince(getCurrentLangId())
                                        ])
                                        <label x-show="(showError && province === '')" id="province-error" class="error"
                                               for="province">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="custom-select">
                                        @include('layouts.common.custom-select-option-alpine', [
                                            'label' => 'Quận/Huyện *',
                                            'name' => 'district',
                                            'data' => []
                                        ])
                                        <label x-show="(showError && district === '')" id="district-error" class="error"
                                               for="district">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12 mt-3">
                                    <div class=" input-container">
                                        <label for="description" class="label">Mô tả</label>
                                        <textarea x-model="description" class="form-control input-custom" name="content"
                                                  id="description" rows="3" placeholder="Mô tả"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 mt-3 mb-3">
                                    @include('layouts.common.enhance',['data'=>['type'=> 'alpine','form'=>'form_tu_van']])
                                </div>
                                <div class="col-12">
                                    <div class="g-recaptcha" id="feedback-recaptcha"
                                         data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY')  }}"></div>
                                    <label x-show="(showError && gg_captcha_tuvan === '')" id="gg_captcha_tuvan-error"
                                           class="error" for="gg_captcha_tuvan">Thông tin bắt buộc</label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div x-show="step2 === 2.1" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev" x-on:click=" scrollTo(80); goToStep(1); productDefault = 'ULP5'">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                              width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white"/>
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path
                                d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                    </svg>
                    @desktop
                    Quay lại
                    @enddesktop
                </button>
                <div>
                    <button x-on:click="goToStep2('tu_van'); scrollTo(0)" class="btn-next sub" type="button">
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" loading="lazy"
                             alt="{{ config('global.alt_default') }}" class="img-fluid "
                             src="{{ Vite::asset('resources/frontend/images/tool/headphone.png') }}"/>

                        Tư vấn ngay
                    </button>
                </div>

            </div>
        </div>
    </div>
    <div x-show="step2 === 'tu_van'" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev" x-on:click="step2 = 2.1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                              width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white"/>
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path
                                d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                    </svg>
                    @desktop
                    Quay lại
                    @enddesktop
                </button>
                <div>
                    <button type="button" class="btn-next" x-on:click="submitTuVanNgay(); scrollTo(0)">Nhận tư vấn
                        ngay
                    </button>
                </div>

            </div>
        </div>
    </div>
</section>
