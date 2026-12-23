<section class="step-3">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="m-auto box-calculate">
                    <div x-show="step2 !== 'form_bang_minh_hoa'" class="box-head">
                        <div class="head-bottom">
                            <p class="label-banner">Nhận kết quả</p>
                            <div class="num">
                                <p class="step-num num-1 done">
                                    <svg width="23" height="18" viewBox="0 0 23 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.8226L7.95161 15.2742L21.5 1.72583" stroke="#EB9B2E" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                </p>
                                <p class="step-num num-2 done">
                                    <svg width="23" height="18" viewBox="0 0 23 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.5 8.8226L7.95161 15.2742L21.5 1.72583" stroke="#EB9B2E" stroke-width="3" stroke-linecap="round"/>
                                    </svg>
                                </p>
                                <p class="step-num num-3 active">3</p>
                            </div>
                        </div>
                    </div>
                    <div x-show="step2 !== 'form_bang_minh_hoa'" class="progress">
                        <div class="progress-bar" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    <div  x-show="step === 3 && step2 !== 'form_bang_minh_hoa'" class="box-body">
                        <p class="name-label"><span>YAYYY!</span></p>
                        <p class="label-1" x-text="(finalChoose[0] === 'PLI' || finalChoose[0] === 'PLG') ? 'Tổng quyền lợi hưu trí có thể nhận được trong vòng 15 năm' : 'Bạn đang được bảo vệ tài chính toàn diện với tổng mức bảo vệ lên đến'"></p>
                        <template x-if="finalChoose[0] === 'PLI' || finalChoose[0] === 'PLG'">
                            <div class="d-flex ls-label-box justify-content-between">
                                <p class="label-year-1 swap-tooltip">
                                    <span x-text="'Mức lãi suất'"></span>
                                    <span>
                                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid"
                                             src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}"/>
                                        <span x-show="finalChoose[0] !== 'PLG'" class="tooltip-customer tooltip-customer-long">Bạn có thể lựa chọn mức lãi suất minh họa dự kiến để tham khảo, lãi suất có thể tăng hoặc giảm phụ thuộc vào kết quả đầu tư thực tế của quỹ liên kết chung nhưng đảm bảo không thấp hơn mức lãi suất cam kết tối thiểu.</span>
                                        <span x-show="finalChoose[0] === 'PLG'" class="tooltip-customer tooltip-customer-long">Bạn có thể lựa chọn mức lãi suất minh họa dự kiến để tham khảo, lãi suất có thể tăng hoặc giảm phụ thuộc vào kết quả đầu tư thực tế của Quỹ hưu trí tự nguyện nhưng đảm bảo không thấp hơn mức lãi suất cam kết tối thiểu.</span>
                                    </span>
                                </p>
                                <div class="box-ls d-flex">
                                    <div class="form-check">
                                        <input x-model="lai_suat" class="form-check-input" value="5" type="radio" name="lai_suat" id="laiSuat1">
                                        <label class="form-check-label" for="laiSuat1" x-text="'5%'"></label>
                                    </div>
                                    <div class="form-check">
                                        <input x-model="lai_suat" class="form-check-input" value="cam-ket" type="radio" name="lai_suat" id="laiSuat2">
                                        <label class="form-check-label" for="laiSuat2" x-text="'Cam Kết'"></label>
                                    </div>
                                </div>
                            </div>

                        </template>

                        <template x-if="finalChoose[0] !== 'PLI' && finalChoose[0] !== 'PLG'">
                            <p class="money"><span x-text="formatNum(totalMoney)"></span> đồng</p>
                        </template>
                        <template x-if="(finalChoose[0] === 'PLI' || finalChoose[0] === 'PLG') && parseInt(lai_suat) === 5">
                            <p class="money pli"><span x-text="formatNum(total5_PLI)"></span> đồng</p>
                        </template>
                        <template x-if="(finalChoose[0] === 'PLI' || finalChoose[0] === 'PLG') && lai_suat === 'cam-ket'">
                            <p class="money pli"><span x-text="formatNum(totalCamKet_PLI)"></span> đồng</p>
                        </template>
                        <template x-if="fee_more_year === '' && finalChoose[0] !== 'PLI' && finalChoose[0] !== 'PLG'">
                            <p class="desc">
                                Tổng phí bảo hiểm dự kiến năm đầu là <br class="d-block d-md-none"> <span x-text="formatNum(totalFee) + ' đồng'"></span> <br>
                                tương đương <span x-text="(formatNum(totalFee / 365)) + ' đồng/ngày'"></span>
                            </p>
                        </template>
                        <template x-if="fee_more_year === '' && (finalChoose[0] === 'PLI' || finalChoose[0] === 'PLG')">
                            <div class="desc">
                                <template x-if="parseInt(lai_suat) === 5">
                                    <p class="desc1" x-text="'Bạn sẽ nhận được ' + formatNum(total5_PLI/15) + ' đồng/năm'"></p>
                                </template>
                                <template x-if="lai_suat === 'cam-ket'">
                                    <p class="desc1" x-text="'Bạn sẽ nhận được ' + formatNum(totalCamKet_PLI/15) + ' đồng/năm'"></p>
                                </template>
                                <div class="box-pli">
                                    <p class="title-1">Phí bảo hiểm dành cho kế hoạch hưu trí </p>

                                    <div class="d-flex justify-content-between"><p>Tổng số tiền bạn cần tích lũy là </p> <span x-text="formatNum(totalFee) + ' đồng'"></span></div>
                                    <div class="d-flex justify-content-between"><p>Tương đương </p> <span x-text="formatNum(parseInt(phi_nam_dau)/365) + ' đồng/ngày'"></span></div>
                                    <div class="d-flex justify-content-between mb-4"><p></p> <span x-text="formatNum(parseInt(phi_nam_dau)) + ' đồng/năm'"></span></div>

                                    Tuổi bắt đầu nhận hưu trí: <span x-text="gender === '1' ? '60 tuổi' : '55 tuổi'"></span>
                                </div>
                            </div>
                        </template>
                        <template x-if="fee_more_year !== '' && finalChoose[0] !== 'PLI' && finalChoose[0] !== 'PLG'">
                            <p class="desc">
                                Tổng phí bảo hiểm dự kiến năm đầu bao gồm phí cơ bản <br>và phí đóng thêm là
                                <span x-text="formatNum(totalFee) + ' đồng'"></span> <br>
                                tương đương <span x-text="(formatNum(totalFee / 365)) + ' đồng/ngày'"></span>
                            </p>
                        </template>

                        <div x-show="step === 3 && finalChoose[0] !== 'MTL101' && finalChoose[0] !== 'PLI' && finalChoose[0] !== 'PLG'" class="box-chart">
                            <p class="title">Minh hoạ giá trị tài khoản hợp đồng</p>
                            <div class="d-flex ls-label-box">
                                <p class="label-year-1 swap-tooltip">
                                    <span x-text="finalChoose[0] === 'ULP5' ? 'Lãi suất minh họa' : 'Tỷ suất đầu tư dự kiến'"></span>
                                    <span x-show="finalChoose[0] === 'ULP5'">
                                        <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid"
                                             src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}"/>
                                        <span class="tooltip-customer tooltip-customer-long">Đây là mức lãi suất minh họa dự kiến để tham khảo, lãi suất có thể tăng hoặc giảm phụ thuộc vào kết quả đầu tư thực tế của quỹ liên kết chung nhưng đảm bảo không thấp hơn mức lãi suất cam kết tối thiểu.</span>
                                    </span>
                                </p>
                                <div class="box-ls" :class="finalChoose[0] === 'ILP' ? 'atdt':''">
                                    <div class="form-check">
                                        <input x-model="lai_suat" class="form-check-input" value="6" type="radio" name="lai_suat" id="laiSuat1">
                                        <label class="form-check-label" for="laiSuat1" x-text="finalChoose[0] === 'ULP5' ? '4,6%' : 'Cao'"></label>
                                    </div>
                                    <div class="form-check" x-show="finalChoose[0] !== 'ULP5'">
                                        <input x-model="lai_suat" class="form-check-input" value="4.5" type="radio" name="lai_suat" id="laiSuat2">
                                        <label class="form-check-label" for="laiSuat2" x-text="finalChoose[0] === 'ULP5' ? '4,5%' : 'Thấp'"></label>
                                    </div>
                                </div>
                            </div>

                            <template x-if="finalChoose[0] === 'ILP'">
                                <div class="divTable">
                                    <div class="headRow">
                                        <div class="divCell col1">Quỹ</div>
                                        <div class="divCell col2 text-center">Cao</div>
                                        <div class="divCell col2 text-center">Thấp</div>
                                    </div>
                                    <template x-for="(quy, index) in dataQuy" :key="index">
                                        <div class="divRow">
                                            <div class="divCell col1"><span x-text="quy.name"></span></div>
                                            <div class="divCell col2 text-center"><span x-text="dataQuyCommon[quy.id].cao + '%'"></span></div>
                                            <div class="divCell col2 text-center"><span x-text="dataQuyCommon[quy.id].thap + '%'"></span></div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <div class="d-flex year-label-box">
                                <p class="label-year-1 swap-tooltip">
                                    Thời hạn đóng phí dự kiến
                                    <span>
                                    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid"
                                         src="{{ Vite::asset('resources/frontend/images/tool/info-icon.png') }}"/>
                                    <span class="tooltip-customer">Khoảng thời gian tối đa<br> bạn có thể đóng phí bảo hiểm</span>
                                </span>
                                </p>
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button"
                                            id="yearStep3" data-bs-toggle="dropdown" aria-expanded="false">
                                        <span class="year-btn" x-text="premiumYear"></span> năm
                                        <template x-if="finalChoose[0] !== 'ULP5'">
                                            <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M1 1.5L5 5.5L9 1.5" stroke="#717A97" stroke-width="2" stroke-linecap="round"/>
                                            </svg>
                                        </template>

                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="yearStep3">
                                        <template x-if="finalChoose[0] === 'ILP'">
                                            <li><a class="dropdown-item chartview-year" x-on:click="changePremiumYear(15)" data-value="15" href="#">15 năm</a></li>
                                        </template>
                                        <li><a class="dropdown-item chartview-year" x-on:click="changePremiumYear(20)" data-value="20" href="#">20 năm</a></li>
                                        <template x-if="finalChoose[0] !== 'ILP' && finalChoose[0] !== 'ULP5'">
                                            <li><a class="dropdown-item chartview-year" x-on:click="changePremiumYear(25)" data-value="25" href="#">25 năm</a></li>
                                        </template>

                                    </ul>
                                </div>
                            </div>
                            <div class="input-container swap-tooltip right-50" :class="fee_more_year !== '' ? 'active':''">
                                <span class="tooltip-customer right-50">Khoản tiết kiệm thêm<br>dự kiến mỗi năm</span>
                                <label for="fee_more_year" class="label">Phí đóng thêm dự kiến mỗi năm (đồng)</label>
                                <span class="inputtext" id="lb-keyword"></span>
                                <input type="text" name="fee_more_year" @focusout="eventFeeMore()" x-model="fee_more_year" class="form-control input-custom " id="fee_more_year" placeholder="Phí đóng thêm dự kiến mỗi năm (đồng)"/>
                            </div>

                            <div class="chart-view">
                                <canvas class="chart-tool" id="chartTool"></canvas>
                            </div>
                        </div>

                        <div>
                            <p class="label-kq">Nhận kết quả minh họa</p>
                            <div class="box-download cursor-pointer" x-on:click="step2='form_bang_minh_hoa'; scrollTo(0)">
                                <p>Tải thông tin<br>
                                    chi tiết</p>
                                <lord-icon
                                    src="/vendor/lordicon/document-download.json"
                                    trigger="hover"
                                    target=".form-check"
                                    colors="primary:#121331 ,secondary:#de181f"
                                    colors-hover="primary:#ffffff,secondary:#ffffff"
                                    style="width:55px;height:55px">
                                </lord-icon>
                            </div>
                        </div>

                    </div>
                    <div x-show="step === 3 && step2 === 'form_bang_minh_hoa'" class="box-body form_bang_minh_hoa" :class="step2 === 'form_bang_minh_hoa' ? 'r-circle form_bang_minh_hoa': ''" x-transition>
                        <p class="name-label-tu-van text-center"><span>Nhận thông tin chi tiết</span></p>
                        <p class="label-tu-van">Hãy để lại thông tin, chúng tôi sẽ gửi bảng minh họa chi tiết đến bạn nhé!</p>

                        <div class="f_bang_minh_hoa">
                            <div class="row">
                                <div class="col-12">
                                    <div class="input-container">
                                        <label for="mail" class="label">E-mail *</label>
                                        <input x-model="email" type="email" class="form-control input-custom" name="email" id="mail" placeholder="E-mail *">
                                        <label x-show="(showError && email === '')" id="email-error" class="error" for="email">Thông tin bắt buộc</label>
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
                                        <label x-show="(showError && province === '')" id="province-error" class="error" for="province">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <div class="custom-select">
                                        @include('layouts.common.custom-select-option-alpine', [
                                            'label' => 'Quận/Huyện *',
                                            'name' => 'district',
                                            'data' => []
                                        ])
                                        <label x-show="(showError && district === '')" id="district-error" class="error" for="district">Thông tin bắt buộc</label>
                                    </div>
                                </div>
                                <div class="col-12 mt-3 mb-3">
                                    @include('layouts.common.enhance',['data'=>['type'=> 'alpine','form'=>'form_bmh']])
                                </div>
                                <div class="col-12">
                                    <div class="g-recaptcha" id="feedback-recaptcha-bmh" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY')  }}"></div>
                                    <label x-show="(showError && gg_captcha === '')" id="gg_captcha-error" class="error" for="gg_captcha">Thông tin bắt buộc</label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <div  x-show="step === 3 && step2 !== 'form_bang_minh_hoa'" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev" x-on:click="step = 2; step2 = 2.5; fee_more_year='';">
                    <svg xmlns="http://www.w3.org/2000/svg" width="26" height="27" viewBox="0 0 26 27" fill="none">
                        <mask id="mask0_7901_40792" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="26" height="27">
                            <path d="M0 26.1875L0 0.8125L25.375 0.8125L25.375 26.1875L0 26.1875Z" fill="white"/>
                        </mask>
                        <g mask="url(#mask0_7901_40792)">
                            <path d="M9.58301 4.8125L4.11469 10.2808C2.70533 11.6902 2.00011 12.3954 2.00011 13.2708C2.00011 14.1463 2.70533 14.8515 4.11469 16.2609L9.58301 21.7292" stroke="#717A97" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </g>
                    </svg>
                    Quay lại</button>

                <button type="button" class="btn-next" x-on:click="step2='form_bang_minh_hoa'; scrollTo(0)">Nhận kết quả</button>

            </div>
        </div>
    </div>
    <div x-show="step === 3 && step2 === 'form_bang_minh_hoa'" x-transition>
        <div class="group-bottom">
            <div class="m-auto box-calculate box-calculate-custom">
                <button type="button" class="btn-prev" x-on:click="step = 3; step2 = 2.5">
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
                <button type="button" class="btn-next" x-on:click="submitBanMinhHoa(); scrollTo(0)">Nhận thông tin chi tiết</button>

            </div>
        </div>
    </div>

</section>
