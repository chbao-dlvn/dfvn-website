<section class="step-2">
    <div class="container">
        <div class="row" x-data="data">
            <div class="col-12">
                <p class="d-none currentProduct" x-text="finalChoose[0]"></p>
                <div class="m-auto box-calculate">
                    <div x-show="step2 !== 'tu_van'" class="box-head">
                        <div class="head-bottom">
                            <p class="label-banner">Xác nhận nhu cầu</p>
                            <div class="num">
                                <p class="step-num num-1 done">
                                    <svg width="23" height="18" viewBox="0 0 23 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.8226L7.95161 15.2742L21.5 1.72583" stroke="#EB9B2E"
                                            stroke-width="3" stroke-linecap="round" />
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

                    <div x-show="step2 === 2.2" class="box-body" x-transition>
                        <p class="name-label"><span x-text="dataForm1.name"></span> ơi</p>
                        <p x-show="finalChoose.length <= 1" class="label-1">Hãy lựa chọn giải pháp bảo hiểm chúng tôi đề
                            xuất cho bạn nhé!</p>
                        <p x-show="finalChoose.length > 1" class="label-1">Hãy chọn một gói giải pháp để tiếp tục!</p>

                        <div class="slide-product">
                            <div class="swiper swiperProduct">
                                <div class="swiper-wrapper" :class="(finalChoose.length <= 1) ? 'one-slide' : ''">
                                    <template x-if="step === 2">
                                        <template x-for="(value, index) in data" :key="index">
                                            <template x-if="dataResponseDetail[index].data.Status === '00'">
                                                <div x-show="filter(finalChoose, index)"
                                                    class="swiper-slide swiper-slide-custom "
                                                    :class="(filter(finalChoose, index) && finalChoose.length <= 1) ? 'active-slide' : ''">
                                                    <div class="item"
                                                        :class="(filter(finalChoose, index) && finalChoose.length <= 1) ? 'active' : ''">
                                                        <p class="label-top">
                                                            Chỉ từ <span
                                                                x-text="formatNum((dataResponseDetail[index].data.ProductPremium[0].YPremiumAmt)/365 ) + ' đồng/ngày'"></span><br>
                                                            <label class="mt-1 mb-2"
                                                                x-text="(value._data.id === 51 || value._data.id === 68) ? 'để nhận quyền lợi hưu trí lên đến':'với mức bảo vệ hơn'"></label>

                                                            <br>
                                                            <span
                                                                x-text="formatNum(parseInt(dataResponseDetail[index].data.ProductPremium[0].SumAss)) + ' đồng'"></span>
                                                        </p>
                                                        <div x-on:click="changeMainProduct(index)"
                                                            class="card cursor-pointer item-product border-0 ">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                :alt="value._data.name" class="img-fluid card-img-top "
                                                                :src="value._data.image">

                                                            <div class="card-body">
                                                                <p class="card-title" x-text="value._data.title1"></p>
                                                                <h3 class="card-title-2" x-text="value._data.name"></h3>
                                                                <ul>
                                                                    <template x-for="(v, i) in value._data.desc"
                                                                        :key="i">
                                                                        <li x-html="v"></li>
                                                                    </template>
                                                                </ul>
                                                                <div class="card-footer border-0 bg-transparent p-0">
                                                                    <a target="_blank" :href="value._data.link"
                                                                        class="btn-link">Xem chi tiết
                                                                        <svg width="18" height="18" viewBox="0 0 18 18"
                                                                            fill="none"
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

                                    <div x-show="finalChoose.length <= 1" class="swiper-slide swiper-slide-more"
                                        x-transition>
                                        <div x-on:click="finalChoose = ['MTL101','ILP','ULP5','PLI','PLG'];"
                                            class="item-more">
                                            <div class="box-content text-center">
                                                @desktop
                                                <span>+</span>
                                                @enddesktop

                                                @tablet
                                                <span>+</span>
                                                @endtablet

                                                @mobile
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 26 27" fill="none">
                                                    <mask id="mask0_7901_40792" style="mask-type:luminance"
                                                        maskUnits="userSpaceOnUse" x="0" y="0" width="26" height="27">
                                                        <path
                                                            d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z"
                                                            fill="white" />
                                                    </mask>
                                                    <g mask="url(#mask0_7901_40792)">
                                                        <path
                                                            d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                                            stroke="#717A97" stroke-width="2.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </g>
                                                </svg>
                                                @endmobile

                                                <p class="mt-0 mt-md-2">Xem thêm các<br class="d-none d-md-block"> giải
                                                    pháp bảo hiểm khác</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-pagination-product text-center"></div>
                            </div>
                        </div>

                    </div>
                    <div x-show="step2 === 2.3" class="box-body box-2-3" x-transition>
                        <template x-if="step2 === 2.3 && finalChoose[0] !== 'ILP'">
                            <div>
                                <p class="name-label"><span x-text="dataForm1.name"></span> ơi</p>
                                <p class="label-1">Hãy tùy chỉnh các giải pháp bảo hiểm theo nhu cầu của bạn nhé!</p>
                            </div>
                        </template>
                        <template x-if="step2 === 2.3 && finalChoose[0] === 'ILP'">
                            <div>
                                <p class="label-1"><span>An Thịnh Đầu Tư</span> là giải pháp bảo hiểm liên kết đơn vị,
                                    kết hợp giữa quyền lợi bảo
                                    vệ và quyền lợi đầu tư giúp bạn nhanh chóng hiện thực hóa ước mơ của mình.</p>

                                <p class="label-note-atdt mt-3">Quý khách vui lòng tham khảo thông tin chi tiết của các
                                    Quỹ đơn vị tại
                                    <a href="/quy-lien-ket-don-vi-36"> đây</a>
                                </p>

                                <p class="label-1 mt-3">Hãy khám phá khẩu vị rủi ro của bản thân để lựa chọn cho mình
                                    loại quỹ đầu tư
                                    phù hợp và hiệu quả nhé.</p>
                            </div>
                        </template>


                        {{--AN TAM SONG HANH--}}
                        <template x-if="step2 === 2.3 && finalChoose[0] === 'ULP5'">
                            <div class="d-flex content-box-2-3">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <p class="name-product" x-text="dataChoose._data.name"></p>
                                        <p class="label-product">Mức bảo vệ tài chính</p>
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="label-muc-bao-ve" data-bs-toggle="dropdown" aria-expanded="false">
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </p>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                <li x-on:click="reCall(300000000)">
                                                    <p class="dropdown-item">
                                                        300.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(500000000)">
                                                    <p class="dropdown-item">
                                                        500.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(1000000000)">
                                                    <p class="dropdown-item">
                                                        1.000.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(2000000000)">
                                                    <p class="dropdown-item">
                                                        2.000.000.000 đồng</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="card-body  bg-white">
                                        <div class="box-content">
                                            <div class="d-flex box-content-2-3">
                                                <p class="label-year-1">
                                                    Song hành bảo vệ
                                                    <span class="position-relative cursor-pointer swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer cus-l">Bảo vệ thêm một người thân
                                                            với quyền lợi<br> bảo hiểm tai nạn mà không tăng phí</span>
                                                    </span>
                                                </p>
                                                <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                    năm</p>
                                            </div>
                                            <p class="label-box">Quyền lợi bảo hiểm</p>
                                            <div class="form-check">
                                                <label class="form-check-label" for="package1">
                                                    <lord-icon src="/vendor/lordicon/gift-card.json" trigger="hover"
                                                        target=".form-check" colors="primary:#121331 ,secondary:#de181f"
                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                        style="width:45px;height:45px">
                                                    </lord-icon>
                                                    Gói cơ bản
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Phù hợp với khách hàng quan
                                                            tâm<br> nhiều đến yếu tố tiết kiệm</span>
                                                    </span>

                                                </label>
                                                <input x-model="package" x-on:change="changePackage" value="BB"
                                                    class="form-check-input" type="radio" name="package" id="package1">
                                            </div>
                                            <div class="form-check">
                                                <label class="form-check-label" for="package2">
                                                    <lord-icon src="/vendor/lordicon/smart-lock-card.json"
                                                        trigger="hover" target=".form-check"
                                                        colors="primary:#121331 ,secondary:#de181f"
                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                        style="width:45px;height:45px">
                                                    </lord-icon>
                                                    Gói nâng cao
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Phù hợp với khách hàng quan
                                                            tâm<br> nhiều đến yếu tố bảo vệ</span>
                                                    </span>
                                                </label>
                                                <input x-model="package" x-on:change="changePackage" value="AB"
                                                    class="form-check-input" type="radio" name="package" id="package2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="d-flex box-money">
                                            <p class="fee-label">
                                                Phí bảo hiểm
                                                <span class="swap-tooltip">
                                                    <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                        height="auto" loading="lazy"
                                                        alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                        src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                    <span class="tooltip-customer">Phí bảo hiểm cơ bản<br> dự kiến năm
                                                        đầu cần đóng</span>
                                                </span>
                                            </p>
                                            <p class="money-label"><span
                                                    x-text="formatNum(parseInt(phi_nam_dau))"></span>
                                                đồng/năm</p>
                                        </div>
                                        <p class="note-bottom">
                                            Thời hạn đóng phí dự kiến đề xuất là 20 năm.
                                        </p>
                                    </div>
                                </div>
                                <div class="choose-more-sub">
                                    <p class="title">Gia tăng mức bảo vệ & chăm sóc sức khỏe</p>
                                    <div x-on:click="loadSubProduct()" class="box-more-content">
                                        <p class="icon">+</p>
                                        <p class="note">Chọn thêm<br>
                                            sản phẩm bổ trợ</p>
                                        <lord-icon src="/vendor/lordicon/first-aid-kit.json" trigger="hover"
                                            target=".form-check" colors="primary:#121331 ,secondary:#de181f"
                                            colors-hover="primary:#ffffff,secondary:#ffffff"
                                            style="width:55px;height:55px">
                                        </lord-icon>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{--DAI GIA AN PHÚC--}}
                        <template x-if="step2 === 2.3 && finalChoose[0] === 'MTL101'">
                            <div class="d-flex content-box-2-3 dai-gia-an-phuc">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <p class="name-product" x-text="dataChoose._data.name"></p>
                                        <p class="label-product">Mức bảo vệ tài chính</p>
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="label-muc-bao-ve" data-bs-toggle="dropdown" aria-expanded="false">
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </p>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                <li x-on:click="reCall(1000000000)">
                                                    <p class="dropdown-item">1.000.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(2000000000)">
                                                    <p class="dropdown-item">2.000.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(3000000000)">
                                                    <p class="dropdown-item">3.000.000.000 đồng</p>
                                                </li>
                                                <template x-if="dataForm1.age >= 16 && dataForm1.age <= 60 ">
                                                    <li x-on:click="reCall(5000000000)">
                                                        <p class="dropdown-item">5.000.000.000 đồng</p>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="card-body bg-white">
                                        <div class="box-content">
                                            <div class="d-flex box-content-2-3">
                                                <p class="label-year-1">
                                                    Thời hạn bảo hiểm
                                                    <span class="position-relative cursor-pointer swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer cus-l">Là khoảng thời gian <br>mà
                                                            bạn được bảo hiểm.</span>
                                                    </span>
                                                </p>
                                                <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                    năm</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="d-flex box-money">
                                            <p class="fee-label">
                                                Phí bảo hiểm
                                                <span class="swap-tooltip">
                                                    <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                        height="auto" loading="lazy"
                                                        alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                        src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                    <span class="tooltip-customer">Phí bảo hiểm cơ bản<br> dự kiến năm
                                                        đầu cần đóng</span>
                                                </span>
                                            </p>
                                            <p class="money-label"><span
                                                    x-text="formatNum(parseInt(phi_nam_dau))"></span>
                                                đồng/năm</p>
                                        </div>
                                        <p class="note-bottom">
                                            Bạn cần đóng phí bảo hiểm đầy đủ và đúng hạn trong suốt Thời hạn bảo vệ
                                        </p>
                                    </div>
                                </div>
                                <div class="choose-more-sub">
                                    <p class="title">Gia tăng mức bảo vệ & chăm sóc sức khỏe</p>
                                    <div x-on:click="loadSubProduct()" class="box-more-content">
                                        <p class="icon">+</p>
                                        <p class="note">Chọn thêm<br>
                                            sản phẩm bổ trợ</p>
                                        <lord-icon src="/vendor/lordicon/first-aid-kit.json" trigger="hover"
                                            target=".form-check" colors="primary:#121331 ,secondary:#de181f"
                                            colors-hover="primary:#ffffff,secondary:#ffffff"
                                            style="width:55px;height:55px">
                                        </lord-icon>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{--AN THỊNH ĐẦU TƯ--}}
                        <div x-show="step2 === 2.3 && finalChoose[0] === 'ILP'" class="content-box-2-3 an-thinh-dau-tu">
                            <div x-show="stepDauTu === 1" class="card">
                                <div class="card-header text-center">
                                    <p class="name-product">Bảng câu hỏi</p>
                                    <p class="label-product">Đánh giá mức độ chấp nhận rủi ro trong đầu tư</p>
                                </div>
                                <div class="card-body bg-white">
                                    <div class="box-content">
                                        <div class="d-flex box-content-2-3">
                                            <div class="swiper myQuestions">
                                                <div class="swiper-wrapper">
                                                    <div class="swiper-slide">
                                                        <div>
                                                            <p class="label-question">Câu 1: Anh/Chị đang ở độ tuổi nào?
                                                            </p>
                                                            <div class="list-answer">
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label for="answer-1A"
                                                                            class="form-check-label">50 tuổi trở
                                                                            lên</label>
                                                                        <input disabled id="answer-1A"
                                                                            x-model="question_1" value="1"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_1">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label for="answer-1B"
                                                                            class="form-check-label">Từ 40 đến dưới 50
                                                                            tuổi</label>
                                                                        <input disabled id="answer-1B"
                                                                            x-model="question_1" value="2"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_1">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label for="answer-1C"
                                                                            class="form-check-label">Từ 30 đến dưới 40
                                                                            tuổi</label>
                                                                        <input disabled id="answer-1C"
                                                                            x-model="question_1" value="3"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_1">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label for="answer-1D"
                                                                            class="form-check-label">Dưới 30
                                                                            tuổi</label>
                                                                        <input disabled id="answer-1D"
                                                                            x-model="question_1" value="4"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_1">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="number-question">Câu (1/6)</p>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div>
                                                            <p class="label-question">Câu 2: Vui lòng cho biết trình độ
                                                                học vấn của Anh/Chị</p>
                                                            <div class="list-answer">
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Dưới Trung Học
                                                                            Cơ Sở</label>
                                                                        <input x-model="question_2" value="1"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_2">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Trung Học Cơ
                                                                            Sở/Trung Học Phổ Thông</label>
                                                                        <input x-model="question_2" value="2"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_2">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Cao Đẳng/Đại
                                                                            Học/Sau Đại Học</label>
                                                                        <input x-model="question_2" value="3"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_2">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="number-question">Câu (2/6)</p>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div>
                                                            <p class="label-question">Câu 3: Nhận xét về kiến thức và
                                                                kinh nghiệm về đầu tư, Anh/Chị tự đánh giá về mình như
                                                                thế nào?</p>
                                                            <div class="list-answer">
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Không có/ Chưa
                                                                            có bất kỳ kinh nghiệm/ kiến thức đầu
                                                                            tư</label>
                                                                        <input x-model="question_3" value="1"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_3">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Rất ít kinh
                                                                            nghiệm/ kiến thức đầu tư</label>
                                                                        <input x-model="question_3" value="2"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_3">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Có ít kinh
                                                                            nghiệm/ kiến thức đầu tư nhưng cần hỗ trợ
                                                                            thêm</label>
                                                                        <input x-model="question_3" value="3"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_3">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Là nhà đầu tư có
                                                                            kinh nghiệm/ kiến thức và hoạt động hiệu
                                                                            quả</label>
                                                                        <input x-model="question_3" value="4"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_3">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="number-question">Câu (3/6)</p>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div>
                                                            <p class="label-question">Câu 4: Mức độ chấp nhận rủi ro
                                                                trong đầu tư của Anh/Chị như thế nào?</p>
                                                            <div class="list-answer">
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Không muốn nhận
                                                                            bất kỳ rủi ro nào</label>
                                                                        <input x-model="question_4" value="1"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_4">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Chấp nhận một ít
                                                                            rủi ro để có khả năng sinh lợi</label>
                                                                        <input x-model="question_4" value="2"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_4">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Chấp nhận rủi ro
                                                                            cao hơn để có khả năng sinh lợi cao
                                                                            hơn</label>
                                                                        <input x-model="question_4" value="3"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_4">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Chấp nhận mọi
                                                                            rủi ro của thị trường để đạt khả năng sinh
                                                                            lợi cao nhất</label>
                                                                        <input x-model="question_4" value="4"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_4">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="number-question">Câu (4/6)</p>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div>
                                                            <p class="label-question">Câu 5: Anh/Chị dự định đầu tư cho
                                                                nguồn vốn hiện có trong bao lâu?</p>
                                                            <div class="list-answer">
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Dưới 5
                                                                            năm</label>
                                                                        <input x-model="question_5" value="1"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_5">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Từ 5 năm đến 10
                                                                            năm</label>
                                                                        <input x-model="question_5" value="2"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_5">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Trên 10
                                                                            năm</label>
                                                                        <input x-model="question_5" value="3"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_5">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="number-question">Câu (5/6)</p>
                                                        </div>
                                                    </div>
                                                    <div class="swiper-slide">
                                                        <div>
                                                            <p class="label-question">Câu 6: Đối với các khoản đầu tư
                                                                trong vòng 1 năm của Anh/Chị, mức biến động lên xuống
                                                                của tỷ suất đầu tư nào dưới đây Anh/Chị có thể chấp nhận
                                                                được?</p>
                                                            <div class="list-answer">
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Khoảng
                                                                            5%</label>
                                                                        <input x-model="question_6" value="1"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_6">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Khoảng
                                                                            15%</label>
                                                                        <input x-model="question_6" value="2"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_6">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Khoảng
                                                                            25%</label>
                                                                        <input x-model="question_6" value="3"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_6">
                                                                    </div>
                                                                </div>
                                                                <div class="item-answer">
                                                                    <div class="form-check">
                                                                        <label class="form-check-label">Trên 25%</label>
                                                                        <input x-model="question_6" value="4"
                                                                            class="form-check-input radio-answer"
                                                                            type="radio" name="question_6">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <p class="number-question">Câu (6/6)</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <label
                                                    class="error text-center label-error-slide m-auto w-100 mb-3 d-none">Vui
                                                    lòng hoàn thành khảo sát phân tích khẩu vị rủi ro để tiếp
                                                    tục.</label>
                                                <div class="d-flex swap-control">
                                                    <div class="swiper-button-prev swiper-button-disabled"
                                                        x-on:click="checkFullAnswer()">
                                                        <svg style="width: 25px ; height: 25px; transform: rotate(180deg); margin-right: 5px;"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            style="width:100%;height:100%;transform:translate3d(0,0,0);content-visibility:visible"
                                                            viewBox="0 0 500 500">
                                                            <defs>
                                                                <clipPath id="a">
                                                                    <path d="M0 0h500v500H0z" />
                                                                </clipPath>
                                                            </defs>
                                                            <g fill="none" stroke="#888997ff" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="5"
                                                                clip-path="url(#a)">
                                                                <path d="m28.913-29.256.129 80.951"
                                                                    style="display:block"
                                                                    transform="matrix(0 -4.5 4.5 0 195.672 374.078)" />
                                                                <path d="M-20.549-4.93v17.677h17.622"
                                                                    style="display:block"
                                                                    transform="rotate(-135 212.887 39.861) scale(4.5)" />
                                                            </g>
                                                        </svg>
                                                        Quay lại
                                                    </div>
                                                    <div class="swiper-button-next" x-on:click="checkFullAnswer()">
                                                        Tiếp theo
                                                        <svg style="width: 25px ; height: 25px; margin-left: 5px;"
                                                            xmlns="http://www.w3.org/2000/svg"
                                                            style="width:100%;height:100%;transform:translate3d(0,0,0);content-visibility:visible"
                                                            viewBox="0 0 500 500">
                                                            <defs>
                                                                <clipPath id="a">
                                                                    <path d="M0 0h500v500H0z" />
                                                                </clipPath>
                                                            </defs>
                                                            <g fill="none" stroke="#888997ff" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="5"
                                                                clip-path="url(#a)">
                                                                <path d="m28.913-29.256.129 80.951"
                                                                    style="display:block"
                                                                    transform="matrix(0 -4.5 4.5 0 195.672 374.078)" />
                                                                <path d="M-20.549-4.93v17.677h17.622"
                                                                    style="display:block"
                                                                    transform="rotate(-135 212.887 39.861) scale(4.5)" />
                                                            </g>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-center">
                                    <div class="d-flex box-money">
                                        <p x-on:click="checkResultAnswer()" class="money-label atdt"
                                            :class="!checkFullAnswer() ? 'disable' : ''">
                                            Xem kết quả
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div x-show="stepDauTu === 2">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <p class="name-product">Kết quả</p>
                                    </div>
                                    <div class="card-body bg-white">
                                        <div class="box-content">
                                            <div class="box-content-2-3">
                                                <p class="label-year-1">
                                                    Mức độ chấp nhận rủi ro của bạn
                                                    <span class="position-relative cursor-pointer swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Mức độ chấp nhận rủi ro<br> trong
                                                            đầu tư của bạn</span>
                                                    </span>
                                                </p>
                                                <p class="progress-cus">
                                                    <span :class="(totalScore <= 22) ? 'active' : ''"></span>
                                                    <span :class="(totalScore >= 9) ? 'active' : ''"></span>
                                                    <span :class="(totalScore >= 12) ? 'active' : ''"></span>
                                                    <span :class="(totalScore >= 15) ? 'active' : ''"></span>
                                                    <span :class="(totalScore >= 19) ? 'active' : ''"></span>
                                                </p>
                                                <p class="label-progress">
                                                    <span class="thantrong">Thận trọng</span>
                                                    <span class="maohiem">Mạo hiểm</span>
                                                </p>
                                                <p class="label-box">
                                                    Tỷ lệ quỹ đơn vị được đề xuất
                                                    <span class="position-relative cursor-pointer swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Tỷ lệ đầu tư phân bổ vào <br>các
                                                            quỹ liên kết đơn vị tương ứng</span>
                                                    </span>
                                                </p>

                                                <template x-if="dataQuy.length > 0">
                                                    <template x-for="(quy, index) in dataQuy" :key="index">
                                                        <p class="item-quy">
                                                            <span>
                                                                <lord-icon :src="quy.image" trigger="hover"
                                                                    target=".form-check"
                                                                    colors="primary:#121331 ,secondary:#de181f"
                                                                    colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                    style="width:45px;height:45px">
                                                                </lord-icon>
                                                                <span x-text="quy.name"></span>
                                                            </span>
                                                            <span x-text="quy.value + '%'"></span>
                                                        </p>
                                                    </template>

                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="d-flex box-money">
                                            <p x-on:click="reAnswer()" class="money-label atdt btn-reAnswer">
                                                Làm lại bảng khảo sát
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <p class="note-dau-tu"><b>Lưu ý:</b> Nếu bạn thuộc một trong các trường hợp sau: Có mức
                                    độ chấp nhận rủi ro ở mức "Thận trọng";
                                    chưa tốt nghiệp Trung Học Cơ Sở; trên 60 tuổi; không có hoặc chưa có bất kỳ kinh
                                    nghiệm,
                                    kiến thức đầu tư nào nên cân nhắc không tham gia Quỹ Tăng Trưởng, Quỹ Dẫn Đầu, Quỹ
                                    Tài Chính Năng Động.</p>
                            </div>
                            <template x-if="stepDauTu === 3">
                                <div class="d-flex content-box-2-3 dai-gia-an-phuc">
                                    <div class="card">
                                        <div class="card-header text-center">
                                            <p class="name-product" x-text="dataChoose._data.name"></p>
                                            <p class="label-product">Mức bảo vệ tài chính</p>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button"
                                                    id="label-muc-bao-ve" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <p class="money-label"><span
                                                            x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                                stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </p>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                    <li x-on:click="reCall(300000000)">
                                                        <p class="dropdown-item">300.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(500000000)">
                                                        <p class="dropdown-item">500.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(1000000000)">
                                                        <p class="dropdown-item">1.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(2000000000)">
                                                        <p class="dropdown-item">2.000.000.000 đồng</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body bg-white">
                                            <div class="box-content">
                                                <div class="d-flex box-content-2-3">
                                                    <p class="label-year-1">
                                                        Thời hạn bảo hiểm
                                                        <span class="position-relative cursor-pointer swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                            <span class="tooltip-customer cus-l">Là khoảng thời gian
                                                                <br>mà bạn được bảo hiểm.</span>
                                                        </span>
                                                    </p>
                                                    <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                        năm</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            <div class="d-flex box-money">
                                                <p class="fee-label">
                                                    Phí bảo hiểm
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Phí bảo hiểm cơ bản<br> dự kiến
                                                            năm đầu cần đóng</span>
                                                    </span>
                                                </p>
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(phi_nam_dau))"></span>
                                                    đồng/năm</p>
                                            </div>
                                            <p class="note-bottom">
                                                Bạn cần đóng phí bảo hiểm đầy đủ và đúng hạn trong suốt Thời hạn bảo vệ
                                            </p>
                                        </div>
                                    </div>
                                    <div class="choose-more-sub">
                                        <p class="title">Gia tăng mức bảo vệ & chăm sóc sức khỏe</p>
                                        <div x-on:click="loadSubProduct()" class="box-more-content">
                                            <p class="icon">+</p>
                                            <p class="note">Chọn thêm<br>
                                                sản phẩm bổ trợ</p>
                                            <lord-icon src="/vendor/lordicon/first-aid-kit.json" trigger="hover"
                                                target=".form-check" colors="primary:#121331 ,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:55px;height:55px">
                                            </lord-icon>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        {{--AN NHAN HUU TRI--}}
                        <template x-if="step2 === 2.3 && finalChoose[0] === 'PLI'">
                            <div class="d-flex content-box-2-3 justify-content-center">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <p class="name-product" x-text="dataChoose._data.name"></p>
                                        <p class="label-product">
                                            Tổng quyền lợi hưu trí tương lai
                                            <span class="position-relative cursor-pointer swap-tooltip">
                                                <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                    height="auto" loading="lazy"
                                                    alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                    src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                <span class="tooltip-customer cus-l">Là tổng quyền lợi hưu trí dự
                                                    kiến<br> nhận được trong 15 năm.</span>
                                            </span>
                                        </p>
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="label-muc-bao-ve" data-bs-toggle="dropdown" aria-expanded="false">
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </p>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                <li x-on:click="reCall(500000000)">
                                                    <p class="dropdown-item">
                                                        500.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(1000000000)">
                                                    <p class="dropdown-item">
                                                        1.000.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(2000000000)">
                                                    <p class="dropdown-item">
                                                        2.000.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(5000000000)">
                                                    <p class="dropdown-item">
                                                        5.000.000.000 đồng</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="card-body  bg-white">
                                        <div class="box-content">
                                            <div class="d-flex box-content-2-3 box-content-2-3-anht">
                                                <p class="label-year-1">
                                                    Thời hạn hợp đồng
                                                    <span class="position-relative cursor-pointer swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer cus-l">Là tổng thời hạn tích lũy
                                                            và <br>thời hạn nhận quyền lợi hưu trí định kỳ.</span>
                                                    </span>
                                                </p>
                                                <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                    năm</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="d-flex box-money">
                                            <p class="fee-label">
                                                Phí bảo hiểm
                                                <span class="swap-tooltip">
                                                    <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                        height="auto" loading="lazy"
                                                        alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                        src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                    <span class="tooltip-customer cus-s">Phí bảo hiểm được đóng hằng
                                                        năm.</span>
                                                </span>
                                            </p>
                                            <p class="money-label"><span
                                                    x-text="formatNum(parseInt(phi_nam_dau))"></span>
                                                đồng/năm</p>
                                        </div>
                                        <p class="note-bottom">
                                            Phí bảo hiểm này đang được đề xuất với
                                            mức lãi suất giả định 5%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{--HUNG NGHIEP HUU TRI--}}
                        <template x-if="step2 === 2.3 && finalChoose[0] === 'PLG'">
                            <div class="d-flex content-box-2-3 justify-content-center">
                                <div class="card">
                                    <div class="card-header text-center">
                                        <p class="name-product" x-text="dataChoose._data.name"></p>
                                        <p class="label-product">
                                            Tổng quyền lợi hưu trí tương lai
                                            <span class="position-relative cursor-pointer swap-tooltip">
                                                <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                    height="auto" loading="lazy"
                                                    alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                    src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                <span class="tooltip-customer cus-l">Là tổng quyền lợi hưu trí <br>dự
                                                    kiến nhận được trong 15 năm</span>
                                            </span>
                                        </p>
                                        <div class="dropdown">
                                            <button class="btn btn-secondary dropdown-toggle" type="button"
                                                id="label-muc-bao-ve" data-bs-toggle="dropdown" aria-expanded="false">
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                    <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                            stroke-width="2" stroke-linecap="round" />
                                                    </svg>
                                                </p>
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                <li x-on:click="reCall(500000000)">
                                                    <p class="dropdown-item">
                                                        500.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(1000000000)">
                                                    <p class="dropdown-item">
                                                        1.000.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(2000000000)">
                                                    <p class="dropdown-item">
                                                        2.000.000.000 đồng</p>
                                                </li>
                                                <li x-on:click="reCall(5000000000)">
                                                    <p class="dropdown-item">
                                                        5.000.000.000 đồng</p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="card-body  bg-white">
                                        <div class="box-content">
                                            <div class="d-flex box-content-2-3 box-content-2-3-anht">
                                                <p class="label-year-1">
                                                    Thời hạn hợp đồng
                                                    <span class="position-relative cursor-pointer swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer cus-l">Là tổng thời hạn tích lũy
                                                            và <br>thời hạn nhận quyền lợi hưu trí định kỳ.</span>
                                                    </span>
                                                </p>
                                                <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                    năm</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="d-flex box-money">
                                            <p class="fee-label">
                                                Phí bảo hiểm
                                                <span class="swap-tooltip">
                                                    <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                        height="auto" loading="lazy"
                                                        alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                        src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                    <span class="tooltip-customer cus-s">Phí bảo hiểm được đóng hằng
                                                        năm</span>
                                                </span>
                                            </p>
                                            <p class="money-label"><span
                                                    x-text="formatNum(parseInt(phi_nam_dau))"></span>
                                                đồng/năm</p>
                                        </div>
                                        <p class="note-bottom">
                                            Phí bảo hiểm này đang được đề xuất với
                                            mức lãi suất giả định 5%
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </template>

                    </div>
                    <template x-if="step2 === 2.4">
                        <div x-show="step2 === 2.4" class="box-body box-2-4" x-transition>
                            <p class="name-label"><span x-text="dataForm1.name"></span> ơi</p>
                            <p class="label-1">Hãy chọn thêm các sản phẩm bổ trợ để gia tăng quyền lợi bảo vệ cho giải
                                pháp của bạn.</p>
                            <div class="content-box-2-4">
                                <template x-if="dataSub.data !== undefined">
                                    <template x-for="(value, index) in dataSub.data.ProductPremium">
                                        <div>
                                            <template x-if="value.ProductCode === 'HCO'">
                                                <div class="accordion-item border-0">
                                                    <div class="accordion-header" id="flush-heading1">
                                                        <button class="accordion-button"
                                                            :class="index === 1 ? '' :'collapsed'" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#flush-collapse1"
                                                            :aria-expanded="index === 1 ? 'true' :'false'"
                                                            aria-controls="flush-collapse1">
                                                            <lord-icon src="/vendor/lordicon/world-care-morph.json"
                                                                trigger="hover" target=".item"
                                                                colors="primary:#121331 ,secondary:#de181f"
                                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                style="width:65px;height:65px">
                                                            </lord-icon>
                                                            <span class="list-label">
                                                                <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                    Cầu</span>
                                                                <span class="box-label">
                                                                    Thời hạn bảo vệ:
                                                                    <span class="year"
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                </span>
                                                                <template x-if="dataSubFinal.sk !== undefined">
                                                                    <div class="d-flex flex-column">
                                                                        <span class="sub-label">Tham gia: Gói <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                            đồng</span>
                                                                        <span class="sub-label">Phí bảo hiểm: <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                            đồng/năm</span>
                                                                    </div>
                                                                </template>
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div id="flush-collapse1" class="accordion-collapse collapse"
                                                        :class="index === 1 ? 'show':''"
                                                        aria-labelledby="flush-heading1"
                                                        data-bs-parent="#accordionFlushExample">
                                                        <div class="box-content">
                                                            <div class="box-label">
                                                                <p
                                                                    x-text="parseInt(dataForm1.packageSub.sk) === 300000000 ? 'Chương trình phổ thông' : parseInt(dataForm1.packageSub.sk) === 600000000 ? 'Chương trình đặc biệt': 'Chương trình cao cấp'">
                                                                </p>
                                                                <div class="dropdown">
                                                                    <button class="btn btn-secondary dropdown-toggle"
                                                                        type="button" id="giaTri"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <span
                                                                            x-text="dataForm1.packageSub.sk_title"></span>
                                                                        <span
                                                                            x-text="formatNum(parseInt(dataForm1.packageSub.sk))"></span>
                                                                        đồng
                                                                        <svg width="12" height="7" viewBox="0 0 12 7"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M1.00879 1.12573L5.4917 5.14488L10.0087 1.1641"
                                                                                stroke="#717A97" stroke-width="2"
                                                                                stroke-linecap="round" />
                                                                        </svg>
                                                                    </button>
                                                                    <ul class="dropdown-menu" aria-labelledby="giaTri">
                                                                        <li><a class="dropdown-item cursor-pointer"
                                                                                x-on:click="reCallSucKhoe(300000000)">
                                                                                Phổ thông 300.000.000 đồng</a></li>
                                                                        <li><a class="dropdown-item cursor-pointer"
                                                                                x-on:click="reCallSucKhoe(600000000)">
                                                                                Đặc biệt 600.000.000 đồng</a></li>
                                                                        <li><a class="dropdown-item cursor-pointer"
                                                                                x-on:click="reCallSucKhoe(1000000000)">
                                                                                Cao cấp 1.000.000.000 đồng</a></li>
                                                                    </ul>
                                                                </div>
                                                            </div>

                                                            <div x-show="checkNoiTru()"
                                                                class="item-quyen-loi position-relative">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="dieu-tri-noi-tru" id="quyenLoi0">
                                                                    <label class="form-check-label" for="quyenLoi0">
                                                                        Quyền lợi điều trị nội trú
                                                                    </label>
                                                                </div>
                                                                <span class="cursor-pointer swap-tooltip tip-cus">
                                                                    <img title="{!! config('global.title_img_default') !!}"
                                                                        width="auto" height="auto" loading="lazy"
                                                                        alt="{{ config('global.alt_default') }}"
                                                                        class="img-fluid"
                                                                        src="{{ Vite::asset('resources/frontend/images/tool/icon-info2.png') }}" />
                                                                    <span class="tooltip-customer cus-l">
                                                                        Khách hàng 0-5 tuổi: đồng chi trả 20% <br>và tự
                                                                        chuyển đổi đồng chi trả 0% khi đạt 6 tuổi.<br>
                                                                        Khách hàng 6 tuổi trở lên: đồng chi trả 0%
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div x-show="checkNgoaiTru()" class="item-quyen-loi">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="dieu-tri-ngoai-tru" id="quyenLoi1">
                                                                    <label class="form-check-label" for="quyenLoi1">
                                                                        Quyền lợi điều trị ngoại trú
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div x-show="checkCSR()" class="item-quyen-loi last">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="cham-soc-rang" id="quyenLoi2">
                                                                    <label class="form-check-label" for="quyenLoi2">
                                                                        Quyền lợi chăm sóc răng
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="money-choose text-center">
                                                                <p class="money"><span
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                    đồng/năm</p>
                                                                <button
                                                                    x-text="dataSubFinal.sk === undefined ? 'Chọn' : 'Bỏ Chọn'"
                                                                    type="button"
                                                                    x-on:click="chooseSub('sk',parseInt(value.YPremiumAmt))"
                                                                    class="choose-btn">Chọn
                                                                </button>
                                                            </div>
                                                            <div class="card-footer border-0 bg-transparent">
                                                                <a target="_blank"
                                                                    href="/bao-ve-va-cham-soc-suc-khoe-6/bao-hiem-cham-soc-suc-khoe-toan-cau-52?flow=nav"
                                                                    class="btn-link">Xem chi tiết
                                                                    <svg width="18" height="18" viewBox="0 0 18 18"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M11.6861 7.96208L11.6829 7.95933L8.87513 5.56532C8.77422 5.47543 8.65571 5.40507 8.52625 5.35825C8.39409 5.31044 8.25318 5.28812 8.11179 5.29259C7.9704 5.29707 7.83138 5.32825 7.70289 5.3843C7.57439 5.44035 7.459 5.52015 7.36349 5.61902C7.26798 5.71788 7.19427 5.83381 7.14668 5.96002C7.09909 6.08623 7.07859 6.22018 7.08637 6.354C7.09416 6.48781 7.13007 6.61881 7.192 6.7393C7.25335 6.85866 7.33901 6.96532 7.44403 7.05316L9.37812 8.70443L7.44183 10.3576L7.43638 10.3622L7.43108 10.367C7.23025 10.5489 7.1126 10.798 7.10333 11.061C7.09405 11.3241 7.19389 11.5801 7.38146 11.7743C7.56902 11.9684 7.82939 12.0852 8.10678 12.0997C8.38417 12.1142 8.65651 12.0252 8.86545 11.8517L8.87042 11.8475L11.6829 9.44953L11.6861 9.44678C11.7948 9.35248 11.8816 9.23779 11.941 9.10998C12.0004 8.98218 12.0311 8.84407 12.0311 8.70443C12.0311 8.56479 12.0004 8.42669 11.941 8.29889C11.8816 8.17108 11.7948 8.05638 11.6861 7.96208ZM3.33561 12.29C2.58713 11.2288 2.18759 9.98121 2.1875 8.70488C2.19109 6.99412 2.91003 5.35439 4.18694 4.14469C5.46384 2.93499 7.19466 2.25389 9.00046 2.25049C10.3477 2.25057 11.6646 2.62909 12.7848 3.33817C13.9051 4.04733 14.7783 5.0553 15.2939 6.23461C15.8096 7.41392 15.9445 8.71159 15.6816 9.9635C15.4187 11.2154 14.7699 12.3655 13.8172 13.268C12.8644 14.1707 11.6505 14.7853 10.3291 15.0344C9.00756 15.2834 7.63779 15.1556 6.39297 14.6671C5.14815 14.1786 4.08418 13.3514 3.33561 12.29Z"
                                                                            fill="#B5AC9C" stroke="#B5AC9C"></path>
                                                                    </svg>
                                                                </a>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                            <template x-if="value.ProductCode === 'HCO_3'">
                                                <div class="accordion-item border-0">
                                                    <div class="accordion-header" id="flush-heading1">
                                                        <button class="accordion-button"
                                                            :class="index === 1 ? '' :'collapsed'" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#flush-collapse1"
                                                            :aria-expanded="index === 1 ? 'true' :'false'"
                                                            aria-controls="flush-collapse1">
                                                            <lord-icon src="/vendor/lordicon/world-care-morph.json"
                                                                trigger="hover" target=".item"
                                                                colors="primary:#121331 ,secondary:#de181f"
                                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                style="width:65px;height:65px">
                                                            </lord-icon>
                                                            <span class="list-label">
                                                                <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                    Cầu 24/7</span>
                                                                <span class="box-label">
                                                                    Thời hạn bảo vệ:
                                                                    <span class="year"
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                </span>
                                                                <template x-if="dataSubFinal.sk !== undefined">
                                                                    <div class="d-flex flex-column">
                                                                        <span class="sub-label">Tham gia: Gói <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                            đồng</span>
                                                                        <span class="sub-label">Phí bảo hiểm: <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                            đồng/năm</span>
                                                                    </div>
                                                                </template>
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div id="flush-collapse1" class="accordion-collapse collapse"
                                                        :class="index === 1 ? 'show':''"
                                                        aria-labelledby="flush-heading1"
                                                        data-bs-parent="#accordionFlushExample">
                                                        <div class="box-content">
                                                            <div class="box-label">
                                                                <p
                                                                    x-text="parseInt(dataForm1.packageSub.sk) === 300000000 ? 'Chương trình phổ thông' : parseInt(dataForm1.packageSub.sk) === 600000000 ? 'Chương trình đặc biệt': 'Chương trình cao cấp'">
                                                                </p>
                                                                <div class="dropdown">
                                                                    <button class="btn btn-secondary dropdown-toggle"
                                                                        type="button" id="giaTri"
                                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <span
                                                                            x-text="dataForm1.packageSub.sk_title"></span>
                                                                        <span
                                                                            x-text="formatNum(parseInt(dataForm1.packageSub.sk))"></span>
                                                                        đồng
                                                                        <svg width="12" height="7" viewBox="0 0 12 7"
                                                                            fill="none"
                                                                            xmlns="http://www.w3.org/2000/svg">
                                                                            <path
                                                                                d="M1.00879 1.12573L5.4917 5.14488L10.0087 1.1641"
                                                                                stroke="#717A97" stroke-width="2"
                                                                                stroke-linecap="round" />
                                                                        </svg>
                                                                    </button>
                                                                    <template x-if="dataChoose['ProductCode'] == 'ULP5' || dataChoose['ProductCode'] == 'ILP' ">
                                                                        <ul class="dropdown-menu" aria-labelledby="giaTri">
                                                                            <template x-if='parseInt(phi_nam_dau) >= 10000000'>
                                                                                <li>
                                                                                    <a class="dropdown-item cursor-pointer"
                                                                                        x-on:click="reCallSucKhoe(150000000)">
                                                                                        Cơ bản 150.000.000 đồng</a>
                                                                                </li>
                                                                            </template>
                                                                            <template x-if='parseInt(phi_nam_dau) >= 10000000'>
                                                                                <li>
                                                                                    <a class="dropdown-item cursor-pointer"
                                                                                        x-on:click="reCallSucKhoe(300000000)">
                                                                                        Phổ thông 300.000.000 đồng</a>
                                                                                </li>
                                                                            </template>
                                                                            <template x-if='parseInt(phi_nam_dau) >= 12000000'>
                                                                                <li>
                                                                                    <a class="dropdown-item cursor-pointer"
                                                                                        x-on:click="reCallSucKhoe(600000000)">
                                                                                        Đặc biệt 600.000.000 đồng</a>
                                                                                </li>
                                                                            </template>
                                                                            <template x-if='parseInt(phi_nam_dau) >= 12000000'>
                                                                                <li>
                                                                                    <a class="dropdown-item cursor-pointer"
                                                                                        x-on:click="reCallSucKhoe(1000000000)">
                                                                                        Cao cấp 1.000.000.000 đồng</a>
                                                                                </li>
                                                                            </template>
                                                                            <template x-if='parseInt(phi_nam_dau) >= 15000000'>
                                                                                <li>
                                                                                    <a class="dropdown-item cursor-pointer"
                                                                                        x-on:click="reCallSucKhoe(2000000000)">
                                                                                        Thịnh vượng 2.000.000.000 đồng</a>
                                                                                </li>
                                                                            </template>
                                                                        </ul>
                                                                    </template>

                                                                    <template x-if="dataChoose['ProductCode'] == 'MTL101' && parseInt(phi_nam_dau) >= 5000000 ">
                                                                        <ul class="dropdown-menu" aria-labelledby="giaTri">
                                                                            <li>
                                                                                <a class="dropdown-item cursor-pointer"
                                                                                    x-on:click="reCallSucKhoe(150000000)">
                                                                                    Cơ bản 150.000.000 đồng</a>
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item cursor-pointer"
                                                                                    x-on:click="reCallSucKhoe(300000000)">
                                                                                    Phổ thông 300.000.000 đồng</a>
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item cursor-pointer"
                                                                                    x-on:click="reCallSucKhoe(600000000)">
                                                                                    Đặc biệt 600.000.000 đồng</a>
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item cursor-pointer"
                                                                                    x-on:click="reCallSucKhoe(1000000000)">
                                                                                    Cao cấp 1.000.000.000 đồng</a>
                                                                            </li>
                                                                            <li>
                                                                                <a class="dropdown-item cursor-pointer"
                                                                                    x-on:click="reCallSucKhoe(2000000000)">
                                                                                    Thịnh vượng 2.000.000.000 đồng</a>
                                                                            </li>
                                                                        </ul>
                                                                    </template>
                                                                </div>
                                                            </div>

                                                            <div x-show="checkNoiTru()"
                                                                class="item-quyen-loi position-relative">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="dieu-tri-noi-tru" id="quyenLoi0">
                                                                    <label class="form-check-label" for="quyenLoi0">
                                                                        Quyền lợi điều trị nội trú
                                                                    </label>
                                                                </div>
                                                                <span class="cursor-pointer swap-tooltip tip-cus">
                                                                    <img title="{!! config('global.title_img_default') !!}"
                                                                        width="auto" height="auto" loading="lazy"
                                                                        alt="{{ config('global.alt_default') }}"
                                                                        class="img-fluid"
                                                                        src="{{ Vite::asset('resources/frontend/images/tool/icon-info2.png') }}" />
                                                                    <span class="tooltip-customer cus-l">
                                                                        Khách hàng 0-5 tuổi: đồng chi trả 30% <br>và tự
                                                                        chuyển đổi đồng chi trả 0% khi đạt 6 tuổi.<br>
                                                                        Khách hàng 6 tuổi trở lên: đồng chi trả 0%
                                                                    </span>
                                                                </span>
                                                            </div>
                                                            <div x-show="checkNgoaiTru()" class="item-quyen-loi">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="dieu-tri-ngoai-tru" id="quyenLoi1">
                                                                    <label class="form-check-label" for="quyenLoi1">
                                                                        Quyền lợi điều trị ngoại trú
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div x-show="checkCSR()" class="item-quyen-loi last">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="cham-soc-rang" id="quyenLoi2">
                                                                    <label class="form-check-label" for="quyenLoi2">
                                                                        Quyền lợi chăm sóc răng
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="money-choose text-center">
                                                                <p class="money"><span
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                    đồng/năm</p>
                                                                <button
                                                                    x-text="dataSubFinal.sk === undefined ? 'Chọn' : 'Bỏ Chọn'"
                                                                    type="button"
                                                                    x-on:click="chooseSub('sk',parseInt(value.YPremiumAmt))"
                                                                    class="choose-btn">Chọn
                                                                </button>
                                                            </div>
                                                            <div class="card-footer border-0 bg-transparent">
                                                                <a target="_blank"
                                                                    href="/bao-ve-va-cham-soc-suc-khoe-6/bao-hiem-cham-soc-suc-khoe-toan-cau-24-7-2755?flow=nav"
                                                                    class="btn-link">Xem chi tiết
                                                                    <svg width="18" height="18" viewBox="0 0 18 18"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M11.6861 7.96208L11.6829 7.95933L8.87513 5.56532C8.77422 5.47543 8.65571 5.40507 8.52625 5.35825C8.39409 5.31044 8.25318 5.28812 8.11179 5.29259C7.9704 5.29707 7.83138 5.32825 7.70289 5.3843C7.57439 5.44035 7.459 5.52015 7.36349 5.61902C7.26798 5.71788 7.19427 5.83381 7.14668 5.96002C7.09909 6.08623 7.07859 6.22018 7.08637 6.354C7.09416 6.48781 7.13007 6.61881 7.192 6.7393C7.25335 6.85866 7.33901 6.96532 7.44403 7.05316L9.37812 8.70443L7.44183 10.3576L7.43638 10.3622L7.43108 10.367C7.23025 10.5489 7.1126 10.798 7.10333 11.061C7.09405 11.3241 7.19389 11.5801 7.38146 11.7743C7.56902 11.9684 7.82939 12.0852 8.10678 12.0997C8.38417 12.1142 8.65651 12.0252 8.86545 11.8517L8.87042 11.8475L11.6829 9.44953L11.6861 9.44678C11.7948 9.35248 11.8816 9.23779 11.941 9.10998C12.0004 8.98218 12.0311 8.84407 12.0311 8.70443C12.0311 8.56479 12.0004 8.42669 11.941 8.29889C11.8816 8.17108 11.7948 8.05638 11.6861 7.96208ZM3.33561 12.29C2.58713 11.2288 2.18759 9.98121 2.1875 8.70488C2.19109 6.99412 2.91003 5.35439 4.18694 4.14469C5.46384 2.93499 7.19466 2.25389 9.00046 2.25049C10.3477 2.25057 11.6646 2.62909 12.7848 3.33817C13.9051 4.04733 14.7783 5.0553 15.2939 6.23461C15.8096 7.41392 15.9445 8.71159 15.6816 9.9635C15.4187 11.2154 14.7699 12.3655 13.8172 13.268C12.8644 14.1707 11.6505 14.7853 10.3291 15.0344C9.00756 15.2834 7.63779 15.1556 6.39297 14.6671C5.14815 14.1786 4.08418 13.3514 3.33561 12.29Z"
                                                                            fill="#B5AC9C" stroke="#B5AC9C"></path>
                                                                    </svg>
                                                                </a>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                            <template x-if="value.ProductCode === 'ADD3'">
                                                <div class="accordion-item border-0">
                                                    <div class="accordion-header" id="flush-heading2">
                                                        <button class="accordion-button"
                                                            :class="index === 1 ? '' :'collapsed'" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#flush-collapse2"
                                                            :aria-expanded="index === 1 ? 'true' :'false'"
                                                            aria-controls="flush-collapse2">
                                                            <lord-icon src="/vendor/lordicon/disabled-person.json"
                                                                trigger="hover" target=".item"
                                                                colors="primary:#121331 ,secondary:#de181f"
                                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                style="width:65px;height:65px">
                                                            </lord-icon>
                                                            <span class="list-label">
                                                                <span class="main-label">Tai Nạn Cao Cấp</span>
                                                                <span class="box-label">
                                                                    Thời hạn bảo vệ:
                                                                    <span class="year"
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                </span>
                                                                <template x-if="dataSubFinal.tai_nan !== undefined">
                                                                    <div class="d-flex flex-column">
                                                                        <span class="sub-label">Tham gia: Gói <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                            đồng</span>
                                                                        <span class="sub-label">Phí bảo hiểm: <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                            đồng/năm</span>
                                                                    </div>
                                                                </template>
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div id="flush-collapse2" class="accordion-collapse collapse cus"
                                                        :class="index === 1 ? 'show':''"
                                                        aria-labelledby="flush-heading2"
                                                        data-bs-parent="#accordionFlushExample">
                                                        <div class="box-content">
                                                            <div class="box-label">
                                                                <p>Số tiền bảo hiểm</p>
                                                                <div class="dropdown">
                                                                    <button class="btn btn-secondary dropdown-toggle"
                                                                        type="button">
                                                                        300.000.000 đồng
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <div class="item-quyen-loi">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="tai-nan-1" id="quyenLoi0">
                                                                    <label class="form-check-label" for="quyenLoi0">
                                                                        Quyền lợi tử vong/Thương tật toàn bộ vĩnh
                                                                        viễn/Tai nạn
                                                                        đặc biệt
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="item-quyen-loi">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="dieu-tri-ngoai-tru" id="quyenLoi1">
                                                                    <label class="form-check-label" for="quyenLoi1">
                                                                        Quyền lợi thương tật do tai nạn
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="money-choose text-center">
                                                                <p class="money"><span
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                    đồng/năm</p>
                                                                <button
                                                                    x-text="dataSubFinal.tai_nan === undefined ? 'Chọn' : 'Bỏ Chọn'"
                                                                    type="button"
                                                                    x-on:click="chooseSub('tai_nan', parseInt(value.YPremiumAmt))"
                                                                    class="choose-btn">Chọn
                                                                </button>
                                                            </div>
                                                            <div class="card-footer border-0 bg-transparent">
                                                                <a target="_blank"
                                                                    href="/bao-ve-va-cham-soc-suc-khoe-6/bao-hiem-tai-nan-cao-cap-54"
                                                                    class="btn-link">Xem chi tiết
                                                                    <svg width="18" height="18" viewBox="0 0 18 18"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M11.6861 7.96208L11.6829 7.95933L8.87513 5.56532C8.77422 5.47543 8.65571 5.40507 8.52625 5.35825C8.39409 5.31044 8.25318 5.28812 8.11179 5.29259C7.9704 5.29707 7.83138 5.32825 7.70289 5.3843C7.57439 5.44035 7.459 5.52015 7.36349 5.61902C7.26798 5.71788 7.19427 5.83381 7.14668 5.96002C7.09909 6.08623 7.07859 6.22018 7.08637 6.354C7.09416 6.48781 7.13007 6.61881 7.192 6.7393C7.25335 6.85866 7.33901 6.96532 7.44403 7.05316L9.37812 8.70443L7.44183 10.3576L7.43638 10.3622L7.43108 10.367C7.23025 10.5489 7.1126 10.798 7.10333 11.061C7.09405 11.3241 7.19389 11.5801 7.38146 11.7743C7.56902 11.9684 7.82939 12.0852 8.10678 12.0997C8.38417 12.1142 8.65651 12.0252 8.86545 11.8517L8.87042 11.8475L11.6829 9.44953L11.6861 9.44678C11.7948 9.35248 11.8816 9.23779 11.941 9.10998C12.0004 8.98218 12.0311 8.84407 12.0311 8.70443C12.0311 8.56479 12.0004 8.42669 11.941 8.29889C11.8816 8.17108 11.7948 8.05638 11.6861 7.96208ZM3.33561 12.29C2.58713 11.2288 2.18759 9.98121 2.1875 8.70488C2.19109 6.99412 2.91003 5.35439 4.18694 4.14469C5.46384 2.93499 7.19466 2.25389 9.00046 2.25049C10.3477 2.25057 11.6646 2.62909 12.7848 3.33817C13.9051 4.04733 14.7783 5.0553 15.2939 6.23461C15.8096 7.41392 15.9445 8.71159 15.6816 9.9635C15.4187 11.2154 14.7699 12.3655 13.8172 13.268C12.8644 14.1707 11.6505 14.7853 10.3291 15.0344C9.00756 15.2834 7.63779 15.1556 6.39297 14.6671C5.14815 14.1786 4.08418 13.3514 3.33561 12.29Z"
                                                                            fill="#B5AC9C" stroke="#B5AC9C"></path>
                                                                    </svg>
                                                                </a>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </template>

                                            <template x-if="value.ProductCode === 'CI88_ADD_UL'">
                                                <div class="accordion-item border-0">
                                                    <div class="accordion-header" id="flush-heading3">
                                                        <button class="accordion-button"
                                                            :class="index === 1 ? '' :'collapsed'" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#flush-collapse3"
                                                            :aria-expanded="index === 1 ? 'true' :'false'"
                                                            aria-controls="flush-collapse3">
                                                            <lord-icon src="/vendor/lordicon/medical-insurance.json"
                                                                trigger="hover" target=".item"
                                                                colors="primary:#121331 ,secondary:#de181f"
                                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                style="width:65px;height:65px">
                                                            </lord-icon>
                                                            <span class="list-label">
                                                                <span class="main-label">Bệnh Hiểm Nghèo Cao Cấp Toàn
                                                                    Diện</span>
                                                                <span class="box-label">
                                                                    Thời hạn bảo vệ:
                                                                    <span class="year"
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                </span>
                                                                <template
                                                                    x-if="dataSubFinal.benh_hiem_ngheo !== undefined">
                                                                    <div class="d-flex flex-column">
                                                                        <span class="sub-label">Tham gia: Gói <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                            đồng</span>
                                                                        <span class="sub-label">Phí bảo hiểm: <span
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                            đồng/năm</span>
                                                                    </div>
                                                                </template>
                                                            </span>
                                                        </button>
                                                    </div>
                                                    <div id="flush-collapse3" class="accordion-collapse collapse cus"
                                                        :class="index === 1 ? 'show':''"
                                                        aria-labelledby="flush-heading3"
                                                        data-bs-parent="#accordionFlushExample">
                                                        <div class="box-content">
                                                            <div class="box-label">
                                                                <p>Số tiền bảo hiểm</p>
                                                                <div class="dropdown">
                                                                    <button class="btn btn-secondary dropdown-toggle"
                                                                        type="button">
                                                                        300.000.000 đồng
                                                                    </button>
                                                                </div>
                                                            </div>

                                                            <div class="item-quyen-loi">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="tai-nan-1" id="quyenLoi0">
                                                                    <label class="form-check-label" for="quyenLoi0">
                                                                        Quyền lợi Bệnh hiểm nghèo nghiêm trọng
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            <div class="item-quyen-loi">
                                                                <div class="form-check toggle-custom disable">
                                                                    <input checked="checked" class="form-check-input"
                                                                        type="checkbox" name="quyenLoi"
                                                                        value="dieu-tri-ngoai-tru" id="quyenLoi1">
                                                                    <label class="form-check-label" for="quyenLoi1">
                                                                        Quyền lợi Bệnh hiểm nghèo thể nhẹ
                                                                    </label>
                                                                </div>
                                                            </div>

                                                            <div class="money-choose text-center">
                                                                <p class="money"><span
                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.YPremiumAmt)):''"></span>
                                                                    đồng/năm</p>
                                                                <button
                                                                    x-text="dataSubFinal.benh_hiem_ngheo === undefined ? 'Chọn' : 'Bỏ Chọn'"
                                                                    type="button"
                                                                    x-on:click="chooseSub('benh_hiem_ngheo',parseInt(value.YPremiumAmt))"
                                                                    class="choose-btn">Chọn
                                                                </button>
                                                            </div>
                                                            <div class="card-footer border-0 bg-transparent">
                                                                <a target="_blank"
                                                                    href="/bao-ve-va-cham-soc-suc-khoe-6/bao-hiem-benh-hiem-ngheo-cao-cap-toan-dien-58"
                                                                    class="btn-link">Xem chi tiết
                                                                    <svg width="18" height="18" viewBox="0 0 18 18"
                                                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                        <path
                                                                            d="M11.6861 7.96208L11.6829 7.95933L8.87513 5.56532C8.77422 5.47543 8.65571 5.40507 8.52625 5.35825C8.39409 5.31044 8.25318 5.28812 8.11179 5.29259C7.9704 5.29707 7.83138 5.32825 7.70289 5.3843C7.57439 5.44035 7.459 5.52015 7.36349 5.61902C7.26798 5.71788 7.19427 5.83381 7.14668 5.96002C7.09909 6.08623 7.07859 6.22018 7.08637 6.354C7.09416 6.48781 7.13007 6.61881 7.192 6.7393C7.25335 6.85866 7.33901 6.96532 7.44403 7.05316L9.37812 8.70443L7.44183 10.3576L7.43638 10.3622L7.43108 10.367C7.23025 10.5489 7.1126 10.798 7.10333 11.061C7.09405 11.3241 7.19389 11.5801 7.38146 11.7743C7.56902 11.9684 7.82939 12.0852 8.10678 12.0997C8.38417 12.1142 8.65651 12.0252 8.86545 11.8517L8.87042 11.8475L11.6829 9.44953L11.6861 9.44678C11.7948 9.35248 11.8816 9.23779 11.941 9.10998C12.0004 8.98218 12.0311 8.84407 12.0311 8.70443C12.0311 8.56479 12.0004 8.42669 11.941 8.29889C11.8816 8.17108 11.7948 8.05638 11.6861 7.96208ZM3.33561 12.29C2.58713 11.2288 2.18759 9.98121 2.1875 8.70488C2.19109 6.99412 2.91003 5.35439 4.18694 4.14469C5.46384 2.93499 7.19466 2.25389 9.00046 2.25049C10.3477 2.25057 11.6646 2.62909 12.7848 3.33817C13.9051 4.04733 14.7783 5.0553 15.2939 6.23461C15.8096 7.41392 15.9445 8.71159 15.6816 9.9635C15.4187 11.2154 14.7699 12.3655 13.8172 13.268C12.8644 14.1707 11.6505 14.7853 10.3291 15.0344C9.00756 15.2834 7.63779 15.1556 6.39297 14.6671C5.14815 14.1786 4.08418 13.3514 3.33561 12.29Z"
                                                                            fill="#B5AC9C" stroke="#B5AC9C"></path>
                                                                    </svg>
                                                                </a>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>

                                    </template>
                                </template>
                            </div>
                        </div>
                    </template>

                    <template x-if="step2 === 2.5">
                        <div x-show="step2 === 2.5" class="box-body box-2-5" x-transition>
                            <p class="name-label"><span x-text="dataForm1.name"></span> ơi</p>
                            <p class="label-1">Hãy xem lại thông tin giải pháp bảo hiểm nhé!</p>

                            {{--AN TAM SONG HANH--}}
                            <template x-if="step2 === 2.5 && finalChoose[0] === 'ULP5'">
                                <div class="content-box-2-5">
                                    <div class="card m-auto">
                                        <div class="card-header text-center">
                                            <p class="name-product" x-text="dataChoose._data.name"></p>
                                            <p class="label-product">Mức bảo vệ tài chính</p>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button"
                                                    id="label-muc-bao-ve" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <p class="money-label"><span
                                                            x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                                stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </p>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                    <li x-on:click="reCall(300000000)">
                                                        <p class="dropdown-item">
                                                            300.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(500000000)">
                                                        <p class="dropdown-item">
                                                            500.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(1000000000)">
                                                        <p class="dropdown-item">
                                                            1.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(2000000000)">
                                                        <p class="dropdown-item">
                                                            2.000.000.000 đồng</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body bg-white">
                                            <div class="box-content">
                                                <div class="d-flex box-content-2-3">
                                                    <p class="label-year-1">
                                                        Song hành bảo vệ
                                                        <span class="swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                            <span class="tooltip-customer cus-l">Bảo vệ thêm một người
                                                                thân với quyền lợi<br> bảo hiểm tai nạn mà không tăng
                                                                phí</span>
                                                        </span>
                                                    </p>
                                                    <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                        năm</p>
                                                </div>
                                                <p class="label-box">Quyền lợi bảo hiểm</p>
                                                <div class="form-check">
                                                    <label class="form-check-label" for="package1">
                                                        <lord-icon src="/vendor/lordicon/gift-card.json" trigger="hover"
                                                            target=".form-check"
                                                            colors="primary:#121331 ,secondary:#de181f"
                                                            colors-hover="primary:#ffffff,secondary:#ffffff"
                                                            style="width:45px;height:45px">
                                                        </lord-icon>
                                                        Gói cơ bản
                                                        <span class="swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                            <span class="tooltip-customer">Phù hợp với khách hàng quan
                                                                tâm<br> nhiều đến yếu tố tiết kiệm</span>
                                                        </span>

                                                    </label>
                                                    <input x-model="package" x-on:change="changePackage" value="BB"
                                                        class="form-check-input" type="radio" name="package"
                                                        id="package1">
                                                </div>
                                                <div class="form-check">
                                                    <label class="form-check-label" for="package2">
                                                        <lord-icon src="/vendor/lordicon/smart-lock-card.json"
                                                            trigger="hover" target=".form-check"
                                                            colors="primary:#121331 ,secondary:#de181f"
                                                            colors-hover="primary:#ffffff,secondary:#ffffff"
                                                            style="width:45px;height:45px">
                                                        </lord-icon>
                                                        Gói nâng cao
                                                        <span class="swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                            <span class="tooltip-customer">Phù hợp với khách hàng quan
                                                                tâm<br> nhiều đến yếu tố bảo vệ</span>
                                                        </span>
                                                    </label>
                                                    <input x-model="package" x-on:change="changePackage" value="AB"
                                                        class="form-check-input" type="radio" name="package"
                                                        id="package2">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            <div class="d-flex box-money">
                                                <p class="fee-label">
                                                    Phí bảo hiểm
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Phí bảo hiểm cơ bản<br> dự kiến
                                                            năm đầu cần đóng</span>
                                                    </span>
                                                </p>
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(phi_nam_dau))"></span> đồng/năm</p>
                                            </div>
                                            <p class="note-bottom">
                                                Thời hạn đóng phí dự kiến đề xuất là 20 năm.
                                            </p>
                                        </div>
                                    </div>
                                    <p class="label-gia-tang mt-3">Gia tăng mức bảo vệ & chăm sóc sức khỏe</p>
                                    <div x-on:click="loadSubProduct()" class="box-reChoose text-center">
                                        <p class="cong">+</p>
                                        <p class="cong-label">Sản phẩm bổ trợ</p>
                                    </div>
                                    <div class="list-sub">
                                        <template x-if="dataSub.data !== undefined">
                                            <template x-for="(value, index) in dataSub.data.ProductPremium">
                                                <div>
                                                    <template x-if="value.ProductCode === 'HCO'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading1">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse1"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse1"
                                                                    :class="dataSubFinal.sk !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/world-care-morph.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                            Cầu</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template x-if="dataSubFinal.sk !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'HCO_3'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading1">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse1"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse1"
                                                                    :class="dataSubFinal.sk !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/world-care-morph.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                            Cầu 24/7</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template x-if="dataSubFinal.sk !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'ADD3'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading2">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse2"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse2"
                                                                    :class="dataSubFinal.tai_nan !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/disabled-person.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Tai Nạn Cao Cấp</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template
                                                                            x-if="dataSubFinal.tai_nan !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'CI88_ADD_UL'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading3">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button collapsed" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse3"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse3"
                                                                    :class="dataSubFinal.benh_hiem_ngheo !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/medical-insurance.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Bệnh Hiểm Nghèo Cao Cấp
                                                                            Toàn Diện</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template
                                                                            x-if="dataSubFinal.benh_hiem_ngheo !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            {{--DAI GIA AN PHÚC--}}
                            <template x-if="step2 === 2.5 && finalChoose[0] === 'MTL101'">
                                <div class="content-box-2-5 dai-gia-an-phuc">
                                    <div class="card m-auto">
                                        <div class="card-header text-center">
                                            <p class="name-product" x-text="dataChoose._data.name"></p>
                                            <p class="label-product">Mức bảo vệ tài chính</p>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button"
                                                    id="label-muc-bao-ve" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <p class="money-label"><span
                                                            x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                                stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </p>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                    <li x-on:click="reCall(1000000000)">
                                                        <p class="dropdown-item">1.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(2000000000)">
                                                        <p class="dropdown-item">2.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(3000000000)">
                                                        <p class="dropdown-item">3.000,000.000 đồng</p>
                                                    </li>
                                                    <template x-if="dataForm1.age >= 16 && dataForm1.age <= 60 ">
                                                        <li x-on:click="reCall(5000000000)">
                                                            <p class="dropdown-item">5.000.000.000 đồng</p>
                                                        </li>
                                                    </template>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body bg-white">
                                            <div class="box-content">
                                                <div class="d-flex box-content-2-3">
                                                    <p class="label-year-1">
                                                        Thời hạn bảo hiểm
                                                        <span class="swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />

                                                            <span class="tooltip-customer cus-l">Là khoảng thời gian
                                                                <br>mà bạn được bảo hiểm.</span>
                                                        </span>
                                                    </p>
                                                    <p class="year-label"><span x-text="thoi_han_bao_ve"></span> năm</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            <div class="d-flex box-money">
                                                <p class="fee-label">
                                                    Phí bảo hiểm
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Phí bảo hiểm cơ bản<br> dự kiến
                                                            năm đầu cần đóng</span>
                                                    </span>
                                                </p>
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(phi_nam_dau))"></span> đồng/năm</p>
                                            </div>
                                            <p class="note-bottom">
                                                Bạn cần đóng phí bảo hiểm đầy đủ và đúng hạn trong suốt Thời hạn bảo vệ
                                            </p>
                                        </div>
                                    </div>
                                    <p class="label-gia-tang mt-3">Gia tăng mức bảo vệ & chăm sóc sức khỏe</p>
                                    <div x-on:click="loadSubProduct()" class="box-reChoose text-center">
                                        <p class="cong">+</p>
                                        <p class="cong-label">Sản phẩm bổ trợ</p>
                                    </div>
                                    <div class="list-sub">
                                        <template x-if="dataSub.data !== undefined">
                                            <template x-for="(value, index) in dataSub.data.ProductPremium">
                                                <div>
                                                    <template x-if="value.ProductCode === 'HCO'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading1">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse1"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse1"
                                                                    :class="dataSubFinal.sk !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/world-care-morph.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                            Cầu</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template x-if="dataSubFinal.sk !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'HCO_3'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading1">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse1"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse1"
                                                                    :class="dataSubFinal.sk !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/world-care-morph.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                            Cầu 24/7</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template x-if="dataSubFinal.sk !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'ADD3'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading2">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse2"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse2"
                                                                    :class="dataSubFinal.tai_nan !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/disabled-person.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Tai Nạn Cao Cấp</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template
                                                                            x-if="dataSubFinal.tai_nan !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'CI88_ADD_UL'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading3">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button " type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse3"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse3"
                                                                    :class="dataSubFinal.benh_hiem_ngheo !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/medical-insurance.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Bệnh Hiểm Nghèo Cao Cấp
                                                                            Toàn Diện</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template
                                                                            x-if="dataSubFinal.benh_hiem_ngheo !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            {{--AN THINH DAU TU--}}
                            <template x-if="step2 === 2.5 && finalChoose[0] === 'ILP'">
                                <div class="content-box-2-5 dai-gia-an-phuc">
                                    <div class="card m-auto">
                                        <div class="card-header text-center">
                                            <p class="name-product" x-text="dataChoose._data.name"></p>
                                            <p class="label-product">Mức bảo vệ tài chính</p>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button"
                                                    id="label-muc-bao-ve" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <p class="money-label"><span
                                                            x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                                stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </p>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                    <li x-on:click="reCall(300000000)">
                                                        <p class="dropdown-item">300.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(500000000)">
                                                        <p class="dropdown-item">500.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(1000000000)">
                                                        <p class="dropdown-item">1.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(2000000000)">
                                                        <p class="dropdown-item">2.000.000.000 đồng</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body bg-white">
                                            <div class="box-content">
                                                <div class="d-flex box-content-2-3">
                                                    <p class="label-year-1">
                                                        Thời hạn bảo hiểm
                                                        <span class="swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />

                                                            <span class="tooltip-customer cus-l">Là khoảng thời gian
                                                                <br>mà bạn được bảo hiểm.</span>
                                                        </span>
                                                    </p>
                                                    <p class="year-label"><span x-text="thoi_han_bao_ve"></span> năm</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            <div class="d-flex box-money">
                                                <p class="fee-label">
                                                    Phí bảo hiểm
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer">Phí bảo hiểm cơ bản<br> dự kiến
                                                            năm đầu cần đóng</span>
                                                    </span>
                                                </p>
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(phi_nam_dau))"></span> đồng/năm</p>
                                            </div>
                                            <p class="note-bottom">
                                                Thời hạn đóng phí dự kiến đề xuất là 20 năm.
                                                Bạn có thể tùy chỉnh thời hạn đóng phí
                                                dự kiến ở bước tiếp theo.
                                            </p>
                                        </div>
                                    </div>
                                    <p class="label-gia-tang mt-3">Gia tăng mức bảo vệ & chăm sóc sức khỏe</p>
                                    <div x-on:click="loadSubProduct()" class="box-reChoose text-center">
                                        <p class="cong">+</p>
                                        <p class="cong-label">Sản phẩm bổ trợ</p>
                                    </div>
                                    <div class="list-sub">
                                        <template x-if="dataSub.data !== undefined">
                                            <template x-for="(value, index) in dataSub.data.ProductPremium">
                                                <div>
                                                    <template x-if="value.ProductCode === 'HCO'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading1">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse1"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse1"
                                                                    :class="dataSubFinal.sk !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/world-care-morph.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                            Cầu</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template x-if="dataSubFinal.sk !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'HCO_3'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading1">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse1"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse1"
                                                                    :class="dataSubFinal.sk !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/world-care-morph.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Chăm Sóc Sức Khỏe Toàn
                                                                            Cầu 24/7</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template x-if="dataSubFinal.sk !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'HCO_3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'ADD3'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading2">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button" type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse2"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse2"
                                                                    :class="dataSubFinal.tai_nan !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/disabled-person.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Tai Nạn Cao Cấp</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template
                                                                            x-if="dataSubFinal.tai_nan !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'ADD3') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>

                                                    <template x-if="value.ProductCode === 'CI88_ADD_UL'">
                                                        <div class="accordion-item border-0">
                                                            <div class="accordion-header" id="flush-heading3">
                                                                <button x-on:click="goToStep2(2.4); scrollTo(80)"
                                                                    class="accordion-button " type="button"
                                                                    data-bs-toggle="collapse"
                                                                    data-bs-target="#flush-collapse3"
                                                                    :aria-expanded="index === 1 ? true :false"
                                                                    aria-controls="flush-collapse3"
                                                                    :class="dataSubFinal.benh_hiem_ngheo !== undefined? 'yes':''">
                                                                    <lord-icon
                                                                        src="/vendor/lordicon/medical-insurance.json"
                                                                        trigger="hover" target=".item"
                                                                        colors="primary:#121331 ,secondary:#de181f"
                                                                        colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                        style="width:65px;height:65px">
                                                                    </lord-icon>
                                                                    <span class="list-label">
                                                                        <span class="main-label">Bệnh Hiểm Nghèo Cao Cấp
                                                                            Toàn Diện</span>
                                                                        <span class="box-label">
                                                                            Thời hạn bảo vệ:
                                                                            <span class="year"
                                                                                x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? value.PremiumTerm + ' năm' : 0"></span>
                                                                        </span>
                                                                        <template
                                                                            x-if="dataSubFinal.benh_hiem_ngheo !== undefined">
                                                                            <div class="d-flex flex-column">
                                                                                <span class="sub-label">Tham gia: Gói
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.SumAss)):0"></span>
                                                                                    đồng</span>
                                                                                <span class="sub-label">Phí bảo hiểm:
                                                                                    <span
                                                                                        x-text="(dataSub.data !== undefined && value.ProductCode === 'CI88_ADD_UL') ? formatNum(parseInt(value.YPremiumAmt)):0"></span>
                                                                                    đồng/năm</span>
                                                                            </div>
                                                                        </template>
                                                                    </span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </template>
                                                </div>
                                            </template>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            {{--AN NHAN HUU TRI--}}
                            <template x-if="step2 === 2.5 && finalChoose[0] === 'PLI'">
                                <div class="d-flex content-box-2-5 justify-content-center an-nhan-huu-tri">
                                    <div class="card">
                                        <div class="card-header text-center">
                                            <p class="name-product" x-text="dataChoose._data.name"></p>
                                            <p class="label-product">
                                                Tổng quyền lợi hưu trí tương lai
                                                <span class="position-relative cursor-pointer swap-tooltip">
                                                    <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                        height="auto" loading="lazy"
                                                        alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                        src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                    <span class="tooltip-customer cus-l">Là tổng quyền lợi hưu trí dự
                                                        kiến<br> nhận được trong 15 năm.</span>
                                                </span>
                                            </p>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button"
                                                    id="label-muc-bao-ve" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <p class="money-label"><span
                                                            x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                                stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </p>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                    <li x-on:click="reCall(500000000)">
                                                        <p class="dropdown-item">
                                                            500.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(1000000000)">
                                                        <p class="dropdown-item">
                                                            1.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(2000000000)">
                                                        <p class="dropdown-item">
                                                            2.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(5000000000)">
                                                        <p class="dropdown-item">
                                                            5.000.000.000 đồng</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body  bg-white">
                                            <div class="box-content">
                                                <div class="d-flex box-content-2-3 box-content-2-3-anht">
                                                    <p class="label-year-1">
                                                        Thời hạn hợp đồng
                                                        <span class="position-relative cursor-pointer swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                            <span class="tooltip-customer cus-l">Là tổng thời hạn tích
                                                                lũy và <br>thời hạn nhận quyền lợi hưu trí định
                                                                kỳ.</span>
                                                        </span>
                                                    </p>
                                                    <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                        năm</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            <div class="d-flex box-money">
                                                <p class="fee-label">
                                                    Phí bảo hiểm
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer cus-s">Phí bảo hiểm được đóng hằng
                                                            năm.</span>
                                                    </span>
                                                </p>
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(phi_nam_dau))"></span>
                                                    đồng/năm</p>
                                            </div>
                                            <p class="note-bottom">
                                                Phí bảo hiểm này đang được đề xuất với
                                                mức lãi suất giả định 5%
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            {{--HUNG NGHIEP HUU TRI--}}
                            <template x-if="step2 === 2.5 && finalChoose[0] === 'PLG'">
                                <div class="d-flex content-box-2-5 justify-content-center an-nhan-huu-tri">
                                    <div class="card">
                                        <div class="card-header text-center">
                                            <p class="name-product" x-text="dataChoose._data.name"></p>
                                            <p class="label-product">
                                                Tổng quyền lợi hưu trí tương lai
                                                <span class="position-relative cursor-pointer swap-tooltip">
                                                    <img title="{!! config('global.title_img_default') !!}" width="auto"
                                                        height="auto" loading="lazy"
                                                        alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                        src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                    <span class="tooltip-customer cus-l">Là tổng quyền lợi hưu trí
                                                        <br>dự kiến nhận được trong 15 năm</span>
                                                </span>
                                            </p>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary dropdown-toggle" type="button"
                                                    id="label-muc-bao-ve" data-bs-toggle="dropdown"
                                                    aria-expanded="false">
                                                    <p class="money-label"><span
                                                            x-text="formatNum(parseInt(muc_bao_ve))"></span> đồng
                                                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"
                                                            xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M1 1.75L5 5.75L9 1.75" stroke="#717A97"
                                                                stroke-width="2" stroke-linecap="round" />
                                                        </svg>
                                                    </p>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="label-muc-bao-ve">
                                                    <li x-on:click="reCall(500000000)">
                                                        <p class="dropdown-item">
                                                            500.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(1000000000)">
                                                        <p class="dropdown-item">
                                                            1.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(2000000000)">
                                                        <p class="dropdown-item">
                                                            2.000.000.000 đồng</p>
                                                    </li>
                                                    <li x-on:click="reCall(5000000000)">
                                                        <p class="dropdown-item">
                                                            5.000.000.000 đồng</p>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="card-body  bg-white">
                                            <div class="box-content">
                                                <div class="d-flex box-content-2-3 box-content-2-3-anht">
                                                    <p class="label-year-1">
                                                        Thời hạn hợp đồng
                                                        <span class="position-relative cursor-pointer swap-tooltip">
                                                            <img title="{!! config('global.title_img_default') !!}"
                                                                width="auto" height="auto" loading="lazy"
                                                                alt="{{ config('global.alt_default') }}"
                                                                class="img-fluid"
                                                                src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                            <span class="tooltip-customer cus-l">Là tổng thời hạn tích
                                                                lũy và <br>thời hạn nhận quyền lợi hưu trí định
                                                                kỳ.</span>
                                                        </span>
                                                    </p>
                                                    <p class="year-label"><span x-text="thoi_han_bao_ve"></span>
                                                        năm</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-footer text-center">
                                            <div class="d-flex box-money">
                                                <p class="fee-label">
                                                    Phí bảo hiểm
                                                    <span class="swap-tooltip">
                                                        <img title="{!! config('global.title_img_default') !!}"
                                                            width="auto" height="auto" loading="lazy"
                                                            alt="{{ config('global.alt_default') }}" class="img-fluid"
                                                            src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}" />
                                                        <span class="tooltip-customer cus-s">Phí bảo hiểm được đóng hằng
                                                            năm</span>
                                                    </span>
                                                </p>
                                                <p class="money-label"><span
                                                        x-text="formatNum(parseInt(phi_nam_dau))"></span>
                                                    đồng/năm</p>
                                            </div>
                                            <p class="note-bottom">
                                                Phí bảo hiểm này đang được đề xuất với
                                                mức lãi suất giả định 5%
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </template>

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
                                            id="name" placeholder="Tên của bạn *" />
                                        <label x-show="(showError && name === '')" id="name-error" class="error"
                                            for="name">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="input-container active">
                                        <label for="phone" class="label">Số điện thoại *</label>
                                        <input type="tel" x-model="phone" name="phone" class="form-control input-custom"
                                            id="phone" placeholder="Số điện thoại *">
                                        <label x-show="(showError && phone === '')" id="phone-error" class="error"
                                            for="phone">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="input-container">
                                        <label for="email" class="label">E-mail</label>
                                        <input x-model="email" type="email" class="form-control input-custom"
                                            name="email" id="email_tuvan" placeholder="E-mail">
                                        <label x-show="(showError && email !== '' && !checkMail())" id="email-error"
                                            class="error" for="email">Sai định dạng email</label>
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
                                <div class="col-12 mb-3">
                                    @include('layouts.common.enhance',['data'=>['type'=>
                                    'alpine','form'=>'form_tu_van']])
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
    <div x-show="step2 === 2.2" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev btn-reAnswer"
                    x-on:click=" scrollTo(80); goToStep(1); reAnswer() ">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                            width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white" />
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path
                                d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                    </svg>
                    @desktop
                    Quay lại
                    @enddesktop
                </button>
                <div>
                    <button x-on:click="goToStep2('tu_van'); scrollTo(0)" class="btn-prev" type="button">
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"
                            loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid "
                            src="{{ Vite::asset('resources/frontend/images/tool/headphone.png') }}" />

                        Tư vấn ngay
                    </button>
                    <button type="button" class="btn-next"
                        x-on:click="if(finalChoose.length == 1){goToStep2(2.3); scrollTo(80)}">Bước tiếp theo
                    </button>
                </div>

            </div>
        </div>
    </div>
    <div x-show="step2 === 2.3" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev" x-on:click="goToStep2(2.2); scrollTo(80)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                            width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white" />
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path
                                d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                    </svg>
                    @desktop
                    Quay lại
                    @enddesktop
                </button>
                <template x-if="step2 === 2.3 && finalChoose[0] !== 'ILP'">
                    <div>
                        <button x-on:click="goToStep2('tu_van'); scrollTo(0)" class="btn-prev" type="button">
                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"
                                loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid"
                                src="{{ Vite::asset('resources/frontend/images/tool/headphone.png') }}" />

                            Tư vấn ngay
                        </button>
                        <button type="button" class="btn-next" x-on:click="goToStep2(2.5); scrollTo(80)">Bước tiếp theo
                        </button>
                    </div>
                </template>
                <template x-if="step2 === 2.3 && finalChoose[0] === 'ILP' && totalScore !== 0">
                    <div>
                        <button x-on:click="goToStep2('tu_van'); scrollTo(0)" class="btn-prev" type="button">
                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"
                                loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid"
                                src="{{ Vite::asset('resources/frontend/images/tool/headphone.png') }}" />

                            Tư vấn ngay
                        </button>
                        <button type="button" class="btn-next"
                            x-on:click="goToStep2(stepDauTu===2?2.3:2.5); stepDauTu=3; scrollTo(80)">Bước tiếp theo
                        </button>
                    </div>
                </template>

            </div>
        </div>
    </div>
    <div x-show="step2 === 2.4" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev" x-on:click="goToStep2(2.3); scrollTo(80)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                            width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white" />
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path
                                d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                    </svg>
                    @desktop
                    Quay lại
                    @enddesktop
                </button>
                <div>
                    <button x-on:click="goToStep2('tu_van'); scrollTo(0)" class="btn-prev" type="button">
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"
                            loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid"
                            src="{{ Vite::asset('resources/frontend/images/tool/headphone.png') }}" />

                        Tư vấn ngay
                    </button>
                    <button type="button" class="btn-next" x-on:click="goToStep2(2.5); scrollTo(80)">Bước tiếp theo
                    </button>
                </div>

            </div>
        </div>
    </div>
    <div x-show="step2 === 2.5" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev" x-on:click="goToStep2(2.3); scrollTo(80)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                            width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white" />
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path
                                d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                        </g>
                    </svg>
                    @desktop
                    Quay lại
                    @enddesktop
                </button>
                <div>
                    <button x-on:click="goToStep2('tu_van'); scrollTo(0)" class="btn-prev" type="button">
                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"
                            loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid"
                            src="{{ Vite::asset('resources/frontend/images/tool/headphone.png') }}" />

                        Tư vấn ngay
                    </button>

                    <button type="button" class="btn-next btn-view-chart" x-on:click="getDataChart()">Bước tiếp
                        theo</button>

                </div>

            </div>
        </div>
    </div>
    <div x-show="step2 === 'tu_van'" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev"
                    x-on:click="stepPre === '1' ? goToStep(1): goToStep2(stepPre); scrollTo(80); step2= 2.2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0"
                            width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white" />
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path
                                d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292"
                                stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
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