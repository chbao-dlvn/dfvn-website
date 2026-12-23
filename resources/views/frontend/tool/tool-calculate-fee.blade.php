@extends('layouts.app')
@section('title', $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Việt Nam')

@section('styles')
@vite([
'resources/frontend/sass/page/partials/_swiper-pagination.scss',
'resources/frontend/sass/page/partials/_custom-select-option.scss',
'resources/frontend/sass/page/partials/_support-form.scss',
'resources/frontend/sass/page/partials/_item-product.scss',
'resources/frontend/sass/page/cong-cu-tinh-phi.scss',
])
@endsection

@section('content')
<div id="box-calculate" x-data="calculateFee" x-init="initAction()">
    <div id="overview" x-show="step === 'overview'" x-transition>
        @include('frontend/tool/partials/overview')
    </div>
    <form class="mb-0" id="formStep1" action="" x-data="dataForm1" autocomplete="off">
        <div id="step-1" x-show="step === 1" x-transition>
            @include('frontend/tool/partials/step-1')
        </div>

        <div id="step-2" x-show="step === 2" x-transition>
            @include('frontend/tool/partials/step-2')
        </div>

        <div id="step-3" x-show="step === 3" x-transition>
            @include('frontend/tool/partials/step-3')
        </div>
        <div id="step-4" x-show="step === 4" x-transition>
            @include('frontend/tool/partials/step-4')
        </div>
    </form>

    <div x-transition class="modal fade" :class="showModal ? 'show d-block':''" id="modalTool" data-bs-backdrop="static"
        aria-modal="true" role="dialog" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button x-on:click="showModal=false; dataForm1.fee_more_year=''; showMoreTuVan = false"
                        type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <svg width="18" height="18" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 2L23 23M23 2L2 23" stroke="#2F3340" stroke-width="2.5" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <p class="text-mess" x-text="messageModal"></p>
                    <template x-if="autoAddFeeMore">
                        <div class="swap-btn">
                            <button class="dai-btn m-auto w-auto" x-on:click="showModal=false; getDataChart()">Tôi đồng
                                ý</button>
                        </div>
                    </template>
                    <template x-if="showMoreTuVan">
                        <div class="swap-btn">
                            <button class="dai-btn m-auto w-auto"
                                x-on:click="showModal=false; goToStep(2); goToStep2('tu_van'); scrollTo(0); stepPre = '1'">Tư
                                vấn ngay</button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
    <div x-transition class="modal fade" :class="showLoading ? 'show d-block':''" id="modalLoading"
        data-bs-backdrop="static" aria-modal="true" role="dialog" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <lord-icon src="/vendor/lordicon/wired-outline-331-loader-2.json" trigger="loop"
                        colors="primary:#de181f ,secondary:#121331" style="width:65px;height:65px">
                    </lord-icon>
                </div>
            </div>
        </div>
    </div>
</div>
@if($source === "" && $show)
<div class="modal fade show" id="modalErrorLead" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLiveLabel" style="display: block; background: #0000005e" aria-modal="true"
    role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body border-0 text-center">
                <p class="text-mess">Bạn đang truy cập từ link có mã nguồn không chính xác. Vui lòng kiểm tra lại</p>
                <a href="/" type="button" class="btn btn-primary dai-btn">Quay về Trang chủ</a>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')

<script src="https://www.google.com/recaptcha/api.js" defer></script>
@vite([
'resources/frontend/js/alpinejs@3.x.x.min.js',
'resources/frontend/js/page/cong-cu-tinh-phi.js',
'resources/frontend/js/page/partials/custom-select-option.js',
])

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('calculateFee', () => ({
            step: 'overview',
            step2: 2.2,
            stepDauTu: 1,
            stepPre: '',
            dataForm1: {
                name: '',
                gender: '',
                birthday: '',
                age: 0,
                phone: '',
                income: '',
                choose_item: [],
                package: 'AB',
                lai_suat: 6,
                muc_bao_ve: '',
                phi_nam_dau: 0,
                thoi_han_bao_ve: 0,
                thoi_han_dong_phi: 0,
                fee_more_year: '',
                province: '',
                district: '',
                email: '',
                agree_form_bmh: true,
                agree_form_tu_van: true,
                agree_noidung2: true,
                description: '',
                packageSub: {
                    sk: 2000000000,
                    sk_title: 'Thịnh vượng',
                    else: 300000000
                },
                gg_captcha: '',
                gg_captcha_tuvan: '',
                total5_PLI: 0,
                totalCamKet_PLI: 0,
                tichluy_PLI: 0,
                question_1: "0",
                question_2: "0",
                question_3: "0",
                question_4: "0",
                question_5: "0",
                question_6: "0"
            },
            finalChoose: [],
            dataChoose: [],
            showError: false,
            dataResponse: [], //list sp chính được bán cho ng submit
            dataResponseDetail: [],
            dataResponseIllustration: [],
            showModal: false,
            showLoading: false,
            messageModal: '',
            dataSub: [],
            dataSubFinal: [],
            data: {}, //list sp chính được bán cho ng submit đã qua xử lý
            dataTemp: JSON.parse('{{ $dataProductTool }}'.replace(/&quot;/g, '"').replace(/&#039;/g, '"')),
            totalMoney: 0,
            totalFee: 0,
            totalFeeY: 0,
            premiumYear: "20",
            totalScore: 0,
            dataQuy: [],
            dataCookie: JSON.parse('{{ $dataCookie }}'.replace(/&quot;/g, '"').replace(/&#039;/g, '"')),
            showChoose: true,
            autoAddFeeMore: false,
            tempFee: 0,
            domain: '',
            minFee: 0,
            maxFee: 0,
            showMoreTuVan: false,
            dataChart: {
                'label': [],
                '6': [],
                '4.5': [],
                'pav': [],
                'ap': [],
            },
            dataQuyCommon: {
                'DLF01': {
                    thap: 0.5,
                    cao: 9.0,
                },
                'DLF02': {
                    thap: 4.0,
                    cao: 7.2,
                },
                'DLF03': {
                    thap: 3.5,
                    cao: 6.5,
                }
            },
            firstData: [],
            initAction() {
                let params = (new URL(document.location)).searchParams;
                let pro = params.get("pro");
                let dataCus = JSON.parse(localStorage.getItem('dataCustomer'));
                let domain = window.location.hostname;
                if (domain === '127.0.0.1' || domain === 'cms.outsourceit-int.biz')
                    this.domain = 'https://daichi.starseed.fr';

                if (dataCus !== null) {
                    this.dataForm1.name = dataCus.name ?? '';
                    this.dataForm1.phone = dataCus.phone ?? '';
                    this.dataForm1.gender = this.getCookie('genderL') ?? '';
                    this.dataForm1.birthday = dataCus.birthday ?? '';
                }


                // alert(this.dataForm1.gender);
                if (pro !== null && (pro === 'ULP5' || pro === 'ILP' || pro === 'MTL101' || pro === 'PLI' || pro === 'PLG')) {
                    this.finalChoose = {
                        pro
                    };
                    if (pro === 'ULP5') {
                        this.dataForm1.choose_item = ['item1']
                    }
                    if (pro === 'MTL101') {
                        this.dataForm1.choose_item = ['item3']
                    }
                    if (pro === 'ILP') {
                        this.dataForm1.choose_item = ['item1', 'item2', 'item3']
                    }
                    if (pro === 'PLI') {
                        this.dataForm1.choose_item = ['item4']
                    }
                    if (pro === 'PLG') {
                        this.dataForm1.choose_item = ['item5']
                    }
                    this.showChoose = false;

                    this.step = 1;
                }
                if (this.dataCookie.set === true) {
                    this.setCookie('utm_source', this.dataCookie.data, 1);
                } else {
                    this.delete_cookie('utm_source');
                }
            },
            goToStep(step) {
                this.step = step;
                // console.log(this.step,this.step2, this.finalChoose, this.dataChoose);
            },
            goToStep2(step) {
                this.stepPre = this.step2;
                this.step2 = step;
                this.showMoreTuVan = false;
                //  console.log(this.step, this.step2, this.finalChoose, this.dataChoose);
            },
            ageFunc(dateString) {
                var today = new Date();
                var birthDate = new Date(dateString);
                var age = today.getFullYear() - birthDate.getFullYear();
                var m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                return age;
            },
            ruleGoiY() {

                if (this.dataForm1.choose_item.length > 0) {
                    if (this.dataForm1.choose_item.length === 3) {
                        return ['ILP'];
                    }
                    if (this.dataForm1.choose_item.length === 2) {
                        if ((this.dataForm1.choose_item).find(item => item === 'item2') && (this.dataForm1.choose_item).find(item => item === 'item3'))
                            return ['ILP'];

                        if ((this.dataForm1.choose_item).find(item => item === 'item1') && (this.dataForm1.choose_item).find(item => item === 'item2'))
                            return ['ILP'];

                        if ((this.dataForm1.choose_item).find(item => item === 'item1') && (this.dataForm1.choose_item).find(item => item === 'item3'))
                            return ['ULP5'];
                    }
                    if (this.dataForm1.choose_item.length === 1) {
                        if ((this.dataForm1.choose_item).find(item => item === 'item2'))
                            return ['ILP'];

                        if ((this.dataForm1.choose_item).find(item => item === 'item1'))
                            return ['ULP5'];

                        if ((this.dataForm1.choose_item).find(item => item === 'item3'))
                            return ['MTL101'];

                        if ((this.dataForm1.choose_item).find(item => item === 'item4'))
                            return ['PLI'];

                        if ((this.dataForm1.choose_item).find(item => item === 'item5'))
                            return ['PLG'];
                    }
                } else
                    return ['ULP5'];
            },
            getDataChoose() {
                return this.data[this.ruleGoiY()];
            },
            formatNum(n) {
                let myArray = n.toString().split(".");
                let tempArr = (myArray[0] / 100).toString().split(".");
                let final = '';
                if (tempArr[1] !== undefined) {
                    if (tempArr[1] >= 50) {
                        tempArr[0] = parseInt(tempArr[0]) + 1;
                        tempArr[1] = '00';
                    }
                    if (tempArr[1] < 50) {
                        tempArr[1] = '00';
                    }
                    final = parseInt(tempArr[0].toString() + tempArr[1]);
                } else {
                    final = n;
                }

                return new Intl.NumberFormat('de-DE').format(final);
            },
            changeMainProduct(index) {
                this.finalChoose = [index];
                this.dataChoose = this.data[index];
                this.dataForm1.muc_bao_ve = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].SumAss;
                this.dataForm1.phi_nam_dau = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].YPremiumAmt;
                this.dataForm1.thoi_han_bao_ve = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm;
                this.dataForm1.thoi_han_dong_phi = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PremiumTerm;
                this.dataSubFinal = [];
            },
            checkNoiTru() {

                if (this.dataForm1.packageSub.sk === 2000000000 && this.dataForm1.age <= 65) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 1000000000 && this.dataForm1.age <= 65) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 600000000 && this.dataForm1.age <= 65) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 300000000 && this.dataForm1.age <= 65) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 150000000 && this.dataForm1.age <= 65) {
                    return true;
                }

                return false;
            },
            checkNgoaiTru() {
                if (this.dataForm1.packageSub.sk === 2000000000 && this.dataForm1.age <= 60) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 1000000000 && this.dataForm1.age <= 60) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 600000000 && this.dataForm1.age <= 60) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 300000000 && this.dataForm1.age <= 60) {
                    return true;
                }

                return false;
            },
            checkCSR() {
                if (this.dataForm1.packageSub.sk === 2000000000 && this.dataForm1.age <= 60) {
                    return true;
                }

                if (this.dataForm1.packageSub.sk === 1000000000 && this.dataForm1.age <= 60) {
                    return true;
                }

                return false;
            },
            async submitFormStep1() {
                if (this.valid(this.dataForm1)) { //true and next
                    localStorage.setItem('dataCustomer', JSON.stringify({
                        gender: this.gender,
                        name: this.name,
                        phone: this.phone,
                        birthday: this.birthday
                    }));

                    this.setCookie('genderL', this.gender, 100);

                    let arrBirthday = (this.dataForm1.birthday).split('/');
                    let birthdate = new Date(arrBirthday[2] + '/' + arrBirthday[1] + '/' + arrBirthday[0]);

                    this.dataForm1.age = this.ageFunc(birthdate);

                    if (this.dataForm1.age < 30)
                        this.dataForm1.question_1 = '4'
                    if (this.dataForm1.age >= 30 && this.dataForm1.age < 40)
                        this.dataForm1.question_1 = '3'
                    if (this.dataForm1.age >= 40 && this.dataForm1.age < 50)
                        this.dataForm1.question_1 = '2'
                    if (this.dataForm1.age >= 50)
                        this.dataForm1.question_1 = '1'

                    this.showLoading = true;

                    await this.getInfo();
                    this.dataResponse = JSON.parse(localStorage.getItem('dataResponse'));
                    let listPro = this.dataResponse.data.ProductInfo;
                    this.finalChoose = this.ruleGoiY();
                    this.dataChoose = this.getDataChoose();

                    let name = this.dataTemp[this.finalChoose[0]]['name'] ?? '';

                    if (this.dataForm1.age <= 0) {
                        var date1 = new Date();
                        var date2 = new Date(arrBirthday[1] + '/' + arrBirthday[0] + '/' + arrBirthday[2]);
                        var Difference_In_Time = date1.getTime() - date2.getTime();

                        var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
                        if (Difference_In_Days < 30) {
                            this.showModal = true;
                            this.messageModal = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bản hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                            this.showMoreTuVan = true;
                            this.showLoading = false;
                            return false;
                        }
                    }

                    if (this.dataResponse.data.Status !== "00") {
                        this.showModal = true;
                        let message = this.dataResponse.data.ErrLog ?? this.dataResponse.mss ?? 'Lỗi hệ thống, vui lòng thử lại!';
                        if (message === 'Index was outside the bounds of the array.') {
                            message = 'Index was outside the bounds of the array.';
                        }

                        if (message === 'Không tìm thấy sản phẩm nào phù hợp với user') {
                            message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bản hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                            this.showMoreTuVan = true;
                        }

                        if (message === 'Out of range!') {
                            message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bản hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                            this.showMoreTuVan = true;
                        }

                        if (message === 'Anh/chị chưa được cấp quyền bán sản phẩm này ') {
                            message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bản hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                            this.showMoreTuVan = true;
                        }

                        this.messageModal = message;
                        this.showLoading = false;
                        return false;
                    }

                    // console.log(this.dataResponse, listPro);
                    if (listPro.length > 0) {

                        Object.keys(listPro).forEach(key => {
                            this.data[listPro[key]['ProductCode']] = {
                                '_data': this.dataTemp[listPro[key]['ProductCode']],
                                'ProductType': listPro[key]['ProductType'],
                                'ProductCode': listPro[key]['ProductCode']
                            };
                        });
                        this.data = {
                            "ULP5": this.data["ULP5"],
                            "ILP": this.data["ILP"],
                            "MTL101": this.data["MTL101"],
                            "PLI": this.data["PLI"],
                            "PLG": {
                                '_data': this.dataTemp['PLG'],
                                'ProductType': 'BS',
                                'ProductCode': 'PLG'
                            }
                        };

                        this.finalChoose = this.ruleGoiY();
                        this.dataChoose = this.getDataChoose();

                        if (this.finalChoose[0] === 'ULP5' || this.finalChoose[0] === 'ILP') {
                            if (this.dataForm1.age < 0 || this.dataForm1.age > 65) {
                                this.showModal = true;
                                this.messageModal = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bảo hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                                this.showLoading = false;
                                this.showMoreTuVan = true;
                                return false;
                            }
                        }

                        if (this.finalChoose[0] === 'MTL101') {
                            if (this.dataForm1.age < 0 || this.dataForm1.age > 60) {
                                this.showModal = true;
                                this.messageModal = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bảo hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                                this.showLoading = false;
                                this.showMoreTuVan = true;
                                return false;
                            }
                        }

                        this.dataResponseDetail = [];
                        for (const key of Object.keys(this.data)) {
                            //Call detail
                            await this.getInfoDetail(this.data[key]);
                            this.dataResponseDetail[this.data[key]['ProductCode']] = JSON.parse(localStorage.getItem('dataResponseInfoDetail' + this.data[key]['ProductCode']));
                        }

                        if (this.dataResponseDetail[this.finalChoose[0]].data.Status === "00") {
                            this.dataForm1.muc_bao_ve = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].SumAss;
                            this.dataForm1.phi_nam_dau = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].YPremiumAmt;
                            this.dataForm1.thoi_han_bao_ve = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm;
                            this.dataForm1.thoi_han_dong_phi = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PremiumTerm;
                            this.dataForm1.package = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].Option;

                            this.showLoading = false;
                            this.goToStep(2);
                        } else {
                            this.showModal = true;
                            let message = this.dataResponseDetail[this.finalChoose[0]].data.ErrLog;
                            if (message === 'Index was outside the bounds of the array.') {
                                message = 'Index was outside the bounds of the array.';
                            }

                            if (message === 'Không tìm thấy sản phẩm nào phù hợp với user') {
                                message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bảo hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                                this.showMoreTuVan = true;
                            }

                            if (message === 'Anh/chị chưa được cấp quyền bán sản phẩm này ') {
                                message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bảo hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                                this.showMoreTuVan = true;
                            }

                            if (message === 'Độ tuổi không phù hợp') {
                                message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với giải pháp bảo hiểm ' + name + '. Vui lòng thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.';
                                this.showMoreTuVan = true;
                            }

                            if (message === 'Không tìm thấy sản phẩm phù hợp với nhu cầu của bạn!') {
                                message = 'Mức phí chiếm tỷ trọng tương đối lớn so với thu nhập của bạn. Vui lòng chọn lại mức thu nhập hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                if (this.finalChoose[0] === 'PLI')
                                    message = "Phí bảo hiểm của giải pháp hiện tại đang chiếm tỷ cao so với thu nhập của bạn. Bạn có thể thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với bạn.";
                                if (this.finalChoose[0] === 'PLG')
                                    message = "Phí bảo hiểm của giải pháp hiện tại đang cao hơn so với ngân sách bảo hiểm của doanh nghiệp. Bạn có thể thay đổi nhu cầu hoặc để lại thông tin liên hệ để nhận tư vấn giải pháp bảo hiểm phù hợp với doanh nghiệp của bạn.";

                                this.showMoreTuVan = true;
                            }

                            this.messageModal = message;
                            this.showLoading = false;

                            return false;
                        }
                    }
                } else {
                    this.showError = true;
                }
            },
            setCookie(cname, cvalue, exdays) {
                this.delete_cookie(cname);
                const d = new Date();
                d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
                let expires = "expires=" + d.toUTCString();
                document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/;";
            },
            delete_cookie(name) {
                document.cookie = name + '=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            },
            checkMail() {
                var email = this.dataForm1.email;
                var filter = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                return filter.test(email);
            },
            validatePhoneNumber() {
                var vnf_regex = /((09|03|07|08|05)+([0-9]{8})\b)/g;
                var mobile = this.dataForm1.phone;
                if (mobile !== '') {
                    return vnf_regex.test(mobile) !== false;
                } else {
                    return false;
                }
            },
            async loadSubProduct() {
                this.showLoading = true;
                this.tempFee = 0;
                this.dataSubFinal = [];
                await this.getDataListSub();
                this.dataSub = JSON.parse(localStorage.getItem('dataResponsePremium'));

                if (this.dataSub.data.Status !== "00") {
                    this.showLoading = false;
                    this.showModal = true;
                    this.messageModal = this.dataSub.data.ErrLog;
                    return false;
                } else {
                    this.goToStep2(2.4);
                    this.showLoading = false;
                }
            },

            async reCall(mucbaove) {

                this.showLoading = true;

                this.dataForm1.muc_bao_ve = mucbaove;
                await this.reCheckMainProduct();
                this.dataSub = JSON.parse(localStorage.getItem('dataResponsePremium'));

                if (this.dataSub.data.Status !== "00") {

                    this.dataSubFinal = [];
                    this.showLoading = false;
                    this.showModal = true;
                    this.messageModal = this.dataSub.data.ErrLog;
                    return false;
                }
                this.dataForm1.phi_nam_dau = this.dataSub.data.ProductPremium[0].YPremiumAmt;
                this.dataForm1.thoi_han_bao_ve = this.dataSub.data.ProductPremium[0].PolicyTerm;
                this.dataForm1.thoi_han_dong_phi = this.dataSub.data.ProductPremium[0].PremiumTerm;
                this.dataSubFinal = [];
                this.showLoading = false;
            },
            checkFullAnswer() {
                return this.dataForm1.question_1 !== "0" && this.dataForm1.question_2 !== "0" &&
                    this.dataForm1.question_3 !== "0" && this.dataForm1.question_4 !== "0" &&
                    this.dataForm1.question_5 !== "0" && this.dataForm1.question_6 !== "0";
            },
            checkResultAnswer() {
                if (this.checkFullAnswer()) {
                    this.totalScore = parseInt(this.dataForm1.question_1) + parseInt(this.dataForm1.question_2) + parseInt(this.dataForm1.question_3) + parseInt(this.dataForm1.question_4) + parseInt(this.dataForm1.question_5) + parseInt(this.dataForm1.question_6);
                    if (this.totalScore < 9)
                        this.dataQuy.push({
                            id: "DLF03",
                            name: 'Quỹ Bảo Toàn',
                            image: '/vendor/lordicon/omnichannel.json',
                            value: 100
                        })

                    if (this.totalScore >= 9 && this.totalScore <= 11)
                        this.dataQuy.push({
                            id: "DLF03",
                            name: 'Quỹ Bảo Toàn',
                            image: '/vendor/lordicon/omnichannel.json',
                            value: 50
                        }, {
                            id: "DLF02",
                            name: 'Quỹ Phát Triển',
                            image: '/vendor/lordicon/financial-project.json',
                            value: 50
                        })

                    if (this.totalScore >= 12 && this.totalScore <= 14)
                        this.dataQuy.push({
                            id: "DLF02",
                            name: 'Quỹ Phát Triển',
                            image: '/vendor/lordicon/financial-project.json',
                            value: 100
                        })

                    if (this.totalScore >= 15 && this.totalScore <= 18)
                        this.dataQuy.push({
                            id: "DLF02",
                            name: 'Quỹ Phát Triển',
                            image: '/vendor/lordicon/financial-project.json',
                            value: 50
                        }, {
                            id: "DLF01",
                            name: 'Quỹ Tăng Trưởng',
                            image: '/vendor/lordicon/investment.json',
                            value: 50
                        })
                    if (this.totalScore >= 19 && this.totalScore <= 22)
                        this.dataQuy.push({
                            id: "DLF01",
                            name: 'Quỹ Tăng Trưởng',
                            image: '/vendor/lordicon/investment.json',
                            value: 100
                        })

                    this.stepDauTu = 2;
                } else {
                    return false;
                }
            },
            reAnswer() {
                this.dataForm1.question_2 = "0";
                this.dataForm1.question_3 = "0";
                this.dataForm1.question_4 = "0";
                this.dataForm1.question_5 = "0";
                this.dataForm1.question_6 = "0";
                this.stepDauTu = 1;
                this.totalScore = 0;
                this.dataQuy = [];
            },
            async reCallSucKhoe(mucbv) {
                this.showLoading = true;
                this.dataForm1.packageSub.sk = mucbv;
                var skTitle = '';
                switch (parseInt(this.dataForm1.packageSub.sk)) {
                    case 150000000:
                        skTitle = 'Cơ bản';
                        break;
                    case 300000000:
                        skTitle = 'Phổ thông';
                        break;
                    case 600000000:
                        skTitle = 'Đặc biệt';
                        break;
                    case 1000000000:
                        skTitle = 'Cao cấp';
                        break;
                    default:
                        skTitle = 'Thịnh vượng';
                        break;
                }
                this.dataForm1.packageSub.sk_title = skTitle;
                this.checkNoiTru();
                this.checkNgoaiTru();
                this.checkCSR();
                await this.getDataListSub();
                this.dataSub = JSON.parse(localStorage.getItem('dataResponsePremium'));
                // console.log(this.dataSub);
                if (this.dataSubFinal.sk !== undefined) {
                    this.dataSubFinal['sk'] = this.dataForm1.packageSub.sk;
                }

                this.showLoading = false;
            },
            async changePackage() {
                this.showLoading = true;

                await this.reCheckMainProduct();
                this.dataSub = JSON.parse(localStorage.getItem('dataResponsePremium'));

                if (this.dataSub.data.Status !== "00") {

                    this.dataSubFinal = [];
                    this.showModal = true;

                    let message = this.dataSub.data.ErrLog;
                    if (message === 'Không thể chọn Quyền lợi nâng cao nếu Tuổi Người được bảo hiểm lớn hơn 50!') {
                        message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với Quyền lợi nâng cao. Vui lòng chọn Quyền lợi cơ bản.';
                        this.showMoreTuVan = true;
                    }

                    this.messageModal = message;
                    this.showLoading = false;
                    return false;
                }

                this.dataForm1.muc_bao_ve = this.dataSub.data.ProductPremium[0].SumAss;
                this.dataForm1.phi_nam_dau = this.dataSub.data.ProductPremium[0].YPremiumAmt;
                this.dataForm1.thoi_han_bao_ve = this.dataSub.data.ProductPremium[0].PolicyTerm;
                this.dataForm1.thoi_han_dong_phi = this.dataSub.data.ProductPremium[0].PremiumTerm;

                this.dataSubFinal = [];
                this.showLoading = false;
            },
            scrollTo(num) {
                window.scrollTo({
                    top: num,
                    behavior: 'smooth'
                });
            },
            async submitTuVanNgay() {
                this.dataForm1.gg_captcha_tuvan = document.getElementById('g-recaptcha-response').value;

                if ((this.dataForm1.email !== '' && this.checkMail() === false) || this.dataForm1.gg_captcha_tuvan === '' ||
                    this.dataForm1.province === '' || this.dataForm1.district === '' || !this.dataForm1.agree_form_tu_van || !this.dataForm1.agree_noidung2) {
                    this.showError = true;
                    return false;
                }

                // console.log(this.dataForm1);
                this.showLoading = true;

                let dataResponseIllustration = JSON.parse(localStorage.getItem('dataResponseIllustration'));
                let formData = this.dataForm1;
                formData['totalMoney'] = this.totalMoney;
                formData['totalFee'] = this.totalFee;
                formData['dataSubFinal'] = this.dataSubFinal;
                formData['type'] = 2;
                formData['finalChoose'] = this.finalChoose;
                formData['dataResponseIllustration'] = dataResponseIllustration.data.ProductPremium;
                formData['name_product'] = this.dataChoose._data.name;
                formData['date_insurance'] = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm;
                formData['_token'] = '{{ csrf_token() }}';
                formData['current_url'] = window.location.href;

                let res = await fetch("/api/submit-form-bmh", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        // "X-Csrf-Token": '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(formData)
                });
                await res.json().then(result => {

                        // console.log('>>>>',result);
                        if (result.status === 'success') {
                            this.step2 = 'pu-tuvan';
                            this.goToStep(4);
                            this.showLoading = false;
                        } else {
                            this.showModal = true;
                            this.showLoading = false;
                            this.messageModal = result.message
                        }
                    })
                    .catch(error => {
                        this.showModal = true;
                        this.messageModal = error
                    });
            },
            async submitBanMinhHoa() {

                this.dataForm1.gg_captcha = document.getElementById('g-recaptcha-response-1').value;
                if (this.dataForm1.gg_captcha === '' || this.dataForm1.email === '' || !this.checkMail() || this.dataForm1.province === '' || this.dataForm1.province === '' || !this.dataForm1.agree_form_bmh) {
                    this.showError = true;
                    return false;
                }

                this.showLoading = true;

                let dataResponseIllustration = JSON.parse(localStorage.getItem('dataResponseIllustration'));
                let formData = this.dataForm1;
                formData['totalMoney'] = this.totalMoney;
                formData['totalFee'] = this.totalFee;
                formData['dataSubFinal'] = this.dataSubFinal;
                formData['type'] = 1;
                formData['finalChoose'] = this.finalChoose;
                formData['dataResponseIllustration'] = dataResponseIllustration.data.ProductPremium;
                formData['name_product'] = this.dataChoose._data.name;
                formData['date_insurance'] = this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm;
                formData['_token'] = '{{ csrf_token() }}';
                formData['code_pdf'] = dataResponseIllustration.data.BinaryFile;
                formData['current_url'] = window.location.href;


                let res = await fetch("/api/submit-form-bmh", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        // "X-Csrf-Token": '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(formData)
                });
                await res.json().then(result => {
                        // console.log('>>>>',result);
                        if (result.status === 'success') {
                            this.step2 = 'pu-bangmh';
                            this.goToStep(4);
                            this.showLoading = false;
                            //test tải pdf
                            // this.downloadPdf(dataResponseIllustration.data.BinaryFile);

                        } else {
                            this.showModal = true;
                            this.showLoading = false;
                            this.messageModal = result.message
                        }
                    })
                    .catch(error => {
                        this.showModal = true;
                        this.messageModal = error
                    });
            },
            valid(data) {
                let temp = true;
                Object.keys(data).forEach(key => {
                    if (key !== 'description' && key !== 'gg_captcha_tuvan' && key !== 'gg_captcha' && key !== 'fee_more_year' && key !== 'province' && key !== 'district' &&
                        key !== 'choose_item' && key !== 'packageSub' && key !== 'package' && key !== 'muc_bao_ve' && key !== 'email') {
                        if (data[key] === null || data[key].length <= 0) {
                            temp = false;
                        }
                    }
                });

                if (data['phone'].length !== 10)
                    temp = false;

                if (this.validatePhoneNumber() === false)
                    temp = false;

                return temp;
            },

            downloadPdf(binaryString) {

                const linkSource = `data:application/pdf;base64,${binaryString}`;
                const downloadLink = document.createElement("a");
                const fileName = "bang_minh_hoa.pdf";
                downloadLink.href = linkSource;
                downloadLink.download = fileName;
                downloadLink.click();
            },
            filter(arr, criteria) {
                let temp = false;
                Object.keys(arr).forEach(key => {
                    if (arr[key] === criteria) {
                        temp = true;
                    }
                });
                return temp;
            },
            async getInfo() {
                var myHeaders = new Headers();
                myHeaders.append("Content-Type", "application/json");

                var raw = JSON.stringify({

                    "productType": "BS",
                    "annualIncome": parseInt(this.dataForm1.income),
                });

                var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: raw,
                    redirect: 'follow'
                };

                let res = await fetch(this.domain + "/api/tool", requestOptions);
                await res.json().then(result => {
                        localStorage.setItem('dataResponse', JSON.stringify(result));
                    })
                    .catch(error => {
                        this.showModal = true;
                        this.messageModal = error
                    });
            },
            async getInfoDetail(data) {
                if (data['ProductCode'] === "PLI" || data['ProductCode'] === "PLG") {

                    let formData = {
                        "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                        "Age": this.dataForm1.age,
                        "annualIncome": parseInt(this.dataForm1.income),
                        "Name": this.dataForm1.name,
                        "Product": data['ProductCode']
                    };

                    let res = await fetch("/api/get-recommend", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });
                    await res.json().then(result => {
                            localStorage.setItem('dataResponseInfoDetail' + data['ProductCode'], JSON.stringify(result));
                        })
                        .catch(error => console.log('error', error));
                } else {
                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/json");

                    var raw = {
                        "annualIncome": parseInt(this.dataForm1.income),
                        "sdtInsured": [{
                            "DOB": "",
                            "InsuredType": "PO",
                            "InsuredName": this.dataForm1.name,
                            "OccClass": "1",
                            "Age": this.dataForm1.age,
                            "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                            "PORelationValue": "basic",
                            "LIRelationValue": ""
                        }],
                        "sdtRiders": [{
                            "ProductType": data['ProductType'],
                            "RiderCode": data['ProductCode'],
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": "0",
                            "PolTerm": "20",
                            "PremiumTerm": "20",
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": this.dataForm1.package,
                            "COILoading": "1"
                        }]
                    };
                    if (this.dataForm1.age < 18)
                        raw["sdtInsured"] = [{
                                "DOB": "",
                                "InsuredType": "PO",
                                "InsuredName": "Bên Mua Bảo Hiểm",
                                "OccClass": "1",
                                "Age": "30",
                                "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                                "PORelationValue": "parent",
                                "LIRelationValue": ""
                            },
                            {
                                "DOB": "",
                                "InsuredType": "LI",
                                "InsuredName": this.dataForm1.name,
                                "OccClass": "1",
                                "Age": this.dataForm1.age,
                                "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                                "PORelationValue": "",
                                "LIRelationValue": ""
                            }
                        ]

                    var requestOptions = {
                        method: 'POST',
                        headers: myHeaders,
                        body: JSON.stringify(raw),
                        redirect: 'follow'
                    };

                    let res = await fetch(this.domain + "/api/tool/info", requestOptions)
                    await res.json().then(result => {
                            localStorage.setItem('dataResponseInfoDetail' + data['ProductCode'], JSON.stringify(result));
                        })
                        .catch(error => console.log('error', error));
                }
            },
            async getDataListSub() {
                let data = this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo;
                var myHeaders = new Headers();
                myHeaders.append("Content-Type", "application/json");

                var raw = {
                    "sdtInsured": [{
                        "DOB": "",
                        "InsuredType": "PO",
                        "InsuredName": this.dataForm1.name,
                        "OccClass": "1",
                        "Age": this.dataForm1.age,
                        "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                        "PORelationValue": "basic",
                        "LIRelationValue": ""
                    }],
                    "sdtRiders": []
                };
                if (this.dataForm1.age < 18)
                    raw["sdtInsured"] = [{
                            "DOB": "",
                            "InsuredType": "PO",
                            "InsuredName": "Bên Mua Bảo Hiểm",
                            "OccClass": "1",
                            "Age": "30",
                            "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                            "PORelationValue": "parent",
                            "LIRelationValue": ""
                        },
                        {
                            "DOB": "",
                            "InsuredType": "LI",
                            "InsuredName": this.dataForm1.name,
                            "OccClass": "1",
                            "Age": this.dataForm1.age,
                            "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                            "PORelationValue": "",
                            "LIRelationValue": ""
                        }
                    ]

                Object.keys(data).forEach(key => {
                    // if (data[key]['ProductCode'] === "HCO_3") {
                    //     return; 
                    // }

                    if (data[key]['ProductCode'] === "HCO") {
                        return;
                    }

                    if (this.dataForm1.name === data[key]['InsuredName']) { // chỉ lấy RD của đang check, k lấy parent
                        let temp = {};

                        //lấy code của HCO
                        let codeHCO = {
                            1000000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            600000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            300000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                        }
                        if (data[key]['ProductCode'] === "HCO") {

                            if (this.dataForm1.packageSub.sk === 1000000000) {
                                codeHCO["1000000000"].in = data[key]['ProductPackage'][0].HCPackage[0] !== undefined ? data[key]['ProductPackage'][0].HCPackage[0].PackCode : '';
                                codeHCO["1000000000"].out = data[key]['ProductPackage'][1].HCPackage[0] !== undefined ? data[key]['ProductPackage'][1].HCPackage[0].PackCode : '';
                                codeHCO["1000000000"].dental = data[key]['ProductPackage'][2].HCPackage[0] !== undefined ? data[key]['ProductPackage'][2].HCPackage[0].PackCode : '';
                            }
                            if (this.dataForm1.packageSub.sk === 600000000) {
                                codeHCO["600000000"].in = data[key]['ProductPackage'][0].HCPackage[1] !== undefined ? data[key]['ProductPackage'][0].HCPackage[1].PackCode : '';
                                codeHCO["600000000"].out = data[key]['ProductPackage'][1].HCPackage[1] !== undefined ? data[key]['ProductPackage'][1].HCPackage[1].PackCode : '';
                            }
                            if (this.dataForm1.packageSub.sk === 300000000) {
                                codeHCO["300000000"].in = data[key]['ProductPackage'][0].HCPackage[2] !== undefined ? data[key]['ProductPackage'][0].HCPackage[2].PackCode : '';
                                codeHCO["300000000"].out = data[key]['ProductPackage'][1].HCPackage[2] !== undefined ? data[key]['ProductPackage'][1].HCPackage[2].PackCode : '';
                            }
                        }
                        // end lấy code của HCO


                        //lấy code của HCO3
                        let codeHCO3 = {
                            150000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            300000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            600000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            1000000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            2000000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            }
                        }
                        if (data[key]['ProductCode'] === "HCO_3") {

                            // Thinh Vuong
                            if (parseInt(this.dataForm1.packageSub.sk) === 2000000000) {
                                let inPackage = data[key]?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In1" || pkg.PackCode === "HCO_3In11");
                                codeHCO3["2000000000"].in = inPackage ? inPackage.PackCode : '';

                                let outPackage = data[key]?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out1");
                                codeHCO3["2000000000"].out = outPackage ? outPackage.PackCode : '';

                                let dentalPackage = data[key]?.ProductPackage?.[2]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Den1");
                                codeHCO3["2000000000"].dental = dentalPackage ? dentalPackage.PackCode : '';
                            }

                            //Cao Cap
                            if (parseInt(this.dataForm1.packageSub.sk) === 1000000000) {
                                let inPackage = data[key]?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In2" ||
                                    pkg.PackCode ===
                                    "HCO_3In12");
                                codeHCO3["1000000000"].in = inPackage ? inPackage.PackCode : '';

                                let outPackage = data[key]?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out2");
                                codeHCO3["1000000000"].out = outPackage ? outPackage.PackCode : '';

                                let dentalPackage = data[key]?.ProductPackage?.[2]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Den2");
                                codeHCO3["1000000000"].dental = dentalPackage ? dentalPackage.PackCode : '';
                            }

                            //Dac biet
                            if (parseInt(this.dataForm1.packageSub.sk) === 600000000) {
                                let inPackage = data[key]?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In3" ||
                                    pkg.PackCode ===
                                    "HCO_3In13");
                                codeHCO3["600000000"].in = inPackage ? inPackage.PackCode : '';

                                let outPackage = data[key]?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out3");
                                codeHCO3["600000000"].out = outPackage ? outPackage.PackCode : '';

                            }

                            //Pho Thong
                            if (parseInt(this.dataForm1.packageSub.sk) === 300000000) {
                                let inPackage = data[key]?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In4" ||
                                    pkg.PackCode ===
                                    "HCO_3In14");
                                codeHCO3["300000000"].in = inPackage ? inPackage.PackCode : '';

                                let outPackage = data[key]?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out4");
                                codeHCO3["300000000"].out = outPackage ? outPackage.PackCode : '';

                            }

                            //Co ban
                            if (parseInt(this.dataForm1.packageSub.sk) === 150000000) {
                                let inPackage = data[key]?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In5" ||
                                    pkg.PackCode ===
                                    "HCO_3In15");
                                codeHCO3["150000000"].in = inPackage ? inPackage.PackCode : '';
                            }

                        }
                        // end lấy code của HCO3

                        if (this.finalChoose[0] === "ULP5") {
                            if (data[key]['ProductCode'] === "ULP5") {
                                temp = {
                                    "ProductType": data[key]['ProductType'],
                                    "RiderCode": data[key]['ProductCode'],
                                    "InsuredName": this.dataForm1.name,
                                    "SumAssured": this.dataForm1.muc_bao_ve,
                                    "PolTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm,
                                    "PremiumTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PremiumTerm,
                                    "mInPackage": "",
                                    "mOutPackage": "",
                                    "mDentalPackage": "",
                                    "Option": this.dataForm1.package,
                                    "COILoading": "1"
                                }
                            }
                            // else if(data[key]['ProductCode'] === "HCO"){
                            //     if (parseInt(this.dataForm1.phi_nam_dau) > parseInt(this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo[1].ProductRecommend[0].Min_BS_Premium)){
                            //         temp = {
                            //             "ProductType": data[key]['ProductType'],
                            //             "RiderCode": data[key]['ProductCode'],
                            //             "InsuredName": this.dataForm1.name,
                            //             "SumAssured": this.dataForm1.packageSub.sk,//default
                            //             "PolTerm": "0",
                            //             "PremiumTerm": "0",
                            //             "mInPackage": this.checkNoiTru() ? codeHCO[this.dataForm1.packageSub.sk]['in'] : "",//default
                            //             "mOutPackage": this.checkNgoaiTru() ? codeHCO[this.dataForm1.packageSub.sk]['out'] : "",//default
                            //             "mDentalPackage": this.checkCSR() ? codeHCO[this.dataForm1.packageSub.sk]['dental'] : "",//default
                            //             "Option": "",
                            //             "COILoading": "1"
                            //         }
                            //     }
                            // }
                            else if (data[key]['ProductCode'] === "HCO_3") {
                                if (parseInt(this.dataForm1.phi_nam_dau) >
                                    parseInt(this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo[2].ProductRecommend[0].Min_BS_Premium)) {
                                    temp = {
                                        "ProductType": data[key]['ProductType'],
                                        "RiderCode": data[key]['ProductCode'],
                                        "InsuredName": this.dataForm1.name,
                                        "SumAssured": parseInt(this.dataForm1.packageSub.sk), //default
                                        "PolTerm": "0",
                                        "PremiumTerm": "0",
                                        "mInPackage": this.checkNoiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['in'] : "", //default
                                        "mOutPackage": this.checkNgoaiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['out'] : "", //default
                                        "mDentalPackage": this.checkCSR() ? codeHCO3[this.dataForm1.packageSub.sk]['dental'] : "", //default
                                        "Option": "",
                                        "COILoading": "1"
                                    }
                                }
                            } else {
                                temp = {
                                    "ProductType": data[key]['ProductType'],
                                    "RiderCode": data[key]['ProductCode'],
                                    "InsuredName": this.dataForm1.name,
                                    "SumAssured": this.dataForm1.packageSub.else, //default
                                    "PolTerm": "0",
                                    "PremiumTerm": "0",
                                    "mInPackage": "", //default
                                    "mOutPackage": "", //default
                                    "mDentalPackage": "", //default
                                    "Option": "",
                                    "COILoading": "1"
                                }
                            }
                        }
                        if (this.finalChoose[0] === "MTL101") {
                            if (data[key]['ProductCode'] === "MTL101") {
                                temp = {
                                    "ProductType": data[key]['ProductType'],
                                    "RiderCode": data[key]['ProductCode'],
                                    "InsuredName": this.dataForm1.name,
                                    "SumAssured": this.dataForm1.muc_bao_ve,
                                    "PolTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm,
                                    "PremiumTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PremiumTerm,
                                    "mInPackage": "",
                                    "mOutPackage": "",
                                    "mDentalPackage": "",
                                    "Option": "Term_10",
                                    "COILoading": "1"
                                }
                            }
                            // else if(data[key]['ProductCode'] === "HCO"){
                            //     if (parseInt(this.dataForm1.phi_nam_dau) > parseInt(this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo[1].ProductRecommend[0].Min_BS_Premium)){
                            //         temp = {
                            //             "ProductType": data[key]['ProductType'],
                            //             "RiderCode": data[key]['ProductCode'],
                            //             "InsuredName": this.dataForm1.name,
                            //             "SumAssured": this.dataForm1.packageSub.sk,//default
                            //             "PolTerm": "0",
                            //             "PremiumTerm": "0",
                            //             "mInPackage": this.checkNoiTru() ? codeHCO[this.dataForm1.packageSub.sk]['in'] : "",//default
                            //             "mOutPackage": this.checkNgoaiTru() ? codeHCO[this.dataForm1.packageSub.sk]['out'] : "",//default
                            //             "mDentalPackage": this.checkCSR() ? codeHCO[this.dataForm1.packageSub.sk]['dental'] : "",//default
                            //             "Option": "",
                            //             "COILoading": "1"
                            //         }
                            //     }
                            // }
                            else if (data[key]['ProductCode'] === "HCO_3") {
                                if (parseInt(this.dataForm1.phi_nam_dau) > 5000000
                                    //parseInt(this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo[1].ProductRecommend[0].Min_BS_Premium)
                                ) {

                                    temp = {
                                        "ProductType": data[key]['ProductType'],
                                        "RiderCode": data[key]['ProductCode'],
                                        "InsuredName": this.dataForm1.name,
                                        "SumAssured": parseInt(this.dataForm1.packageSub.sk), //default
                                        "PolTerm": "0",
                                        "PremiumTerm": "0",
                                        "mInPackage": this.checkNoiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['in'] : "", //default
                                        "mOutPackage": this.checkNgoaiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['out'] : "", //default
                                        "mDentalPackage": this.checkCSR() ? codeHCO3[this.dataForm1.packageSub.sk]['dental'] : "", //default
                                        "Option": "",
                                        "COILoading": "1"
                                    }
                                }
                            } else {
                                temp = {
                                    "ProductType": data[key]['ProductType'],
                                    "RiderCode": data[key]['ProductCode'],
                                    "InsuredName": this.dataForm1.name,
                                    "SumAssured": this.dataForm1.packageSub.else, //default
                                    "PolTerm": "0",
                                    "PremiumTerm": "0",
                                    "mInPackage": "", //default
                                    "mOutPackage": "", //default
                                    "mDentalPackage": "", //default
                                    "Option": "",
                                    "COILoading": "1"
                                }
                            }
                        }
                        if (this.finalChoose[0] === "ILP") {
                            if (data[key]['ProductCode'] === "ILP") {
                                temp = {
                                    "ProductType": data[key]['ProductType'],
                                    "RiderCode": data[key]['ProductCode'],
                                    "InsuredName": this.dataForm1.name,
                                    "SumAssured": this.dataForm1.muc_bao_ve,
                                    "PolTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm,
                                    "PremiumTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PremiumTerm,
                                    "mInPackage": "",
                                    "mOutPackage": "",
                                    "mDentalPackage": "",
                                    "Option": "Term_10",
                                    "COILoading": "1"
                                }
                            }
                            // else if(data[key]['ProductCode'] === "HCO"){
                            //     if (parseInt(this.dataForm1.phi_nam_dau) > parseInt(this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo[1].ProductRecommend[0].Min_BS_Premium)){
                            //         temp = {
                            //             "ProductType": data[key]['ProductType'],
                            //             "RiderCode": data[key]['ProductCode'],
                            //             "InsuredName": this.dataForm1.name,
                            //             "SumAssured": this.dataForm1.packageSub.sk,//default
                            //             "PolTerm": "0",
                            //             "PremiumTerm": "0",
                            //             "mInPackage": this.checkNoiTru() ? codeHCO[this.dataForm1.packageSub.sk]['in'] : "",//default
                            //             "mOutPackage": this.checkNgoaiTru() ? codeHCO[this.dataForm1.packageSub.sk]['out'] : "",//default
                            //             "mDentalPackage": this.checkCSR() ? codeHCO[this.dataForm1.packageSub.sk]['dental'] : "",//default
                            //             "Option": "",
                            //             "COILoading": "1"
                            //         }
                            //     }
                            // }
                            else if (data[key]['ProductCode'] === "HCO_3") {
                                if (parseInt(this.dataForm1.phi_nam_dau) >
                                    parseInt(this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo[2].ProductRecommend[0].Min_BS_Premium)) {
                                    temp = {
                                        "ProductType": data[key]['ProductType'],
                                        "RiderCode": data[key]['ProductCode'],
                                        "InsuredName": this.dataForm1.name,
                                        "SumAssured": parseInt(this.dataForm1.packageSub.sk), //default
                                        "PolTerm": "0",
                                        "PremiumTerm": "0",
                                        "mInPackage": this.checkNoiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['in'] : "", //default
                                        "mOutPackage": this.checkNgoaiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['out'] : "", //default
                                        "mDentalPackage": this.checkCSR() ? codeHCO3[this.dataForm1.packageSub.sk]['dental'] : "", //default
                                        "Option": "",
                                        "COILoading": "1"
                                    }
                                }
                            } else {
                                temp = {
                                    "ProductType": data[key]['ProductType'],
                                    "RiderCode": data[key]['ProductCode'],
                                    "InsuredName": this.dataForm1.name,
                                    "SumAssured": this.dataForm1.packageSub.else, //default
                                    "PolTerm": "0",
                                    "PremiumTerm": "0",
                                    "mInPackage": "", //default
                                    "mOutPackage": "", //default
                                    "mDentalPackage": "", //default
                                    "Option": "",
                                    "COILoading": "1"
                                }
                            }
                        }
                        if (Object.keys(temp).length > 0)
                            raw["sdtRiders"].push(temp)
                    }
                });

                var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: JSON.stringify(raw),
                    redirect: 'follow'
                };

                let res = await fetch(this.domain + "/api/tool/calculate-premium", requestOptions)
                await res.json().then(result => {
                        localStorage.setItem('dataResponsePremium', JSON.stringify(result));
                    })
                    .catch(error => console.log('error', error));
            },

            async reCheckMainProduct() {
                let data = this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo;
                if (data[0]['ProductCode'] === "PLI" || data[0]['ProductCode'] === "PLG") {
                    let formData = {
                        "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                        "Age": this.dataForm1.age,
                        "SumAssured": this.dataForm1.muc_bao_ve,
                        "Name": this.dataForm1.name,
                        "Product": data[0]['ProductCode']
                    };

                    let res = await fetch("/api/calculate-premium-anht", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(formData)
                    });
                    await res.json().then(result => {
                            localStorage.setItem('dataResponsePremium', JSON.stringify(result));
                        })
                        .catch(error => console.log('error', error));
                } else {
                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/json");

                    var raw = {
                        "sdtInsured": [{
                            "DOB": "",
                            "InsuredType": "PO",
                            "InsuredName": this.dataForm1.name,
                            "OccClass": "1",
                            "Age": this.dataForm1.age,
                            "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                            "PORelationValue": "basic",
                            "LIRelationValue": ""
                        }],
                        "sdtRiders": []
                    };
                    if (this.dataForm1.age < 18)
                        raw["sdtInsured"] = [{
                                "DOB": "",
                                "InsuredType": "PO",
                                "InsuredName": "Bên Mua Bảo Hiểm",
                                "OccClass": "1",
                                "Age": "30",
                                "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                                "PORelationValue": "parent",
                                "LIRelationValue": ""
                            },
                            {
                                "DOB": "",
                                "InsuredType": "LI",
                                "InsuredName": this.dataForm1.name,
                                "OccClass": "1",
                                "Age": this.dataForm1.age,
                                "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                                "PORelationValue": "",
                                "LIRelationValue": ""
                            }
                        ]

                    if (data[0]['ProductCode'] === "ULP5") {
                        raw["sdtRiders"].push({
                            "ProductType": data[0]['ProductType'],
                            "RiderCode": data[0]['ProductCode'],
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataForm1.muc_bao_ve,
                            "PolTerm": this.dataForm1.thoi_han_bao_ve,
                            "PremiumTerm": this.dataForm1.thoi_han_dong_phi,
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": this.dataForm1.package,
                            "COILoading": "1"
                        })
                    }
                    if (data[0]['ProductCode'] === "MTL101") {
                        raw["sdtRiders"].push({
                            "ProductType": data[0]['ProductType'],
                            "RiderCode": data[0]['ProductCode'],
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataForm1.muc_bao_ve,
                            "PolTerm": this.dataForm1.thoi_han_bao_ve,
                            "PremiumTerm": this.dataForm1.thoi_han_dong_phi,
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": "Term_10",
                            "COILoading": "1"
                        })
                    }
                    if (data[0]['ProductCode'] === "ILP") {
                        raw["sdtRiders"].push({
                            "ProductType": data[0]['ProductType'],
                            "RiderCode": data[0]['ProductCode'],
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataForm1.muc_bao_ve,
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": "",
                            "COILoading": "1"
                        })
                    }

                    var requestOptions = {
                        method: 'POST',
                        headers: myHeaders,
                        body: JSON.stringify(raw),
                        redirect: 'follow'
                    };

                    let res = await fetch(this.domain + "/api/tool/calculate-premium", requestOptions)
                    await res.json().then(result => {
                            localStorage.setItem('dataResponsePremium', JSON.stringify(result));
                        })
                        .catch(error => console.log('error', error));
                }
            },
            chooseSub(loai, value) {
                if (loai === 'sk') {
                    if (this.dataSubFinal.sk === undefined) {
                        this.dataSubFinal['sk'] = this.dataForm1.packageSub.sk;
                        this.tempFee += value;
                    } else {
                        delete this.dataSubFinal['sk'];
                        this.tempFee -= value;
                    }
                }
                if (loai === 'tai_nan') {
                    if (this.dataSubFinal.tai_nan === undefined) {
                        this.dataSubFinal['tai_nan'] = this.dataForm1.packageSub.else;
                        this.tempFee += value;
                    } else {
                        delete this.dataSubFinal['tai_nan'];
                        this.tempFee -= value;
                    }

                }
                if (loai === 'benh_hiem_ngheo') {
                    if (this.dataSubFinal.benh_hiem_ngheo === undefined) {
                        this.dataSubFinal['benh_hiem_ngheo'] = this.dataForm1.packageSub.else;
                        this.tempFee += value;
                    } else {
                        delete this.dataSubFinal['benh_hiem_ngheo'];
                        this.tempFee -= value;
                    }

                }

                // console.log(this.tempFee);
            },

            async getDataChart() {
                localStorage.setItem('dataChartStorage', null);
                this.dataChart['label'] = [];
                this.dataChart['6'] = [];
                this.dataChart['4.5'] = [];
                this.dataChart['pav'] = [];
                this.dataChart['ap'] = [];

                this.total5_PLI = 0;
                this.totalCamKet_PLI = 0;
                this.tichluy_PLI = 0;

                this.dataForm1.fee_more_year = (this.dataForm1.fee_more_year).replaceAll(".", "");

                if (this.dataSub.data !== undefined) {
                    this.minFee = (this.tempFee + parseInt(this.dataSub.data.ProductPremium[0].YPremiumAmt)) * 0.2;
                    this.maxFee = (this.tempFee + parseInt(this.dataSub.data.ProductPremium[0].YPremiumAmt)) * 5;
                } else {
                    this.minFee = parseInt(this.phi_nam_dau) * 0.2;
                    this.maxFee = parseInt(this.phi_nam_dau) * 5;
                }

                if (this.finalChoose[0] === 'PLI' || this.finalChoose[0] === 'PLG') {
                    this.dataForm1.lai_suat = 5;
                }


                this.showLoading = true;
                await this.getIllustration();

                this.dataResponseIllustration = JSON.parse(localStorage.getItem('dataResponseIllustration'));

                if (this.dataResponseIllustration.data.Status === "00") {

                    this.totalMoney = 0;
                    this.totalFee = 0;
                    Object.keys(this.dataResponseIllustration.data.ProductPremium).forEach(key => {
                        this.totalMoney += parseInt(this.dataResponseIllustration.data.ProductPremium[key].SumAss);
                        this.totalFee += parseInt(this.dataResponseIllustration.data.ProductPremium[key].YPremiumAmt);
                    });

                    if (this.finalChoose[0] === 'ULP5' || this.finalChoose[0] === 'ILP') {
                        let productHCO3 = this.dataResponseIllustration.data.ProductPremium.find(product => product.ProductCode === "HCO_3");
                        var yPremiumAmt = 0;
                        if (productHCO3) {
                            yPremiumAmt = parseInt(productHCO3.YPremiumAmt);
                        }
                        this.totalFee = parseInt(this.dataResponseIllustration.data.dtIllustration[0].PaidPremium) + yPremiumAmt;
                    }

                    // if(this.finalChoose[0] === 'PLI'){
                    //     this.totalFeeY = parseInt(this.dataResponseIllustration.data.ProductPremium[0].YPremiumAmt);
                    // }

                    if (this.finalChoose[0] !== 'MTL101') {
                        Object.keys(this.dataResponseIllustration.data.dtIllustration).forEach(key => {
                            this.dataChart['label'].push(this.dataResponseIllustration.data.dtIllustration[key].PolicyYear)
                            this.dataChart['6'].push(this.dataResponseIllustration.data.dtIllustration[key].PAV3)
                            this.dataChart['4.5'].push(this.dataResponseIllustration.data.dtIllustration[key].PAV2)
                            this.dataChart['pav'].push(this.dataResponseIllustration.data.dtIllustration[key].PAV1)
                            this.dataChart['ap'].push(this.dataResponseIllustration.data.dtIllustration[key].PaidPremium)
                        });

                        localStorage.setItem('dataChartStorage', JSON.stringify(this.dataChart));
                    }

                    if (this.finalChoose[0] === 'PLI' || this.finalChoose[0] === 'PLG') {
                        //5%--> PAV3, Cam kết --> PAV1
                        Object.keys(this.dataResponseIllustration.data.dtIllustration).forEach(key => {
                            if (this.dataForm1.gender === '1') {
                                if (parseInt(this.dataResponseIllustration.data.dtIllustration[key].Age) >= 60) {
                                    this.dataForm1.total5_PLI += parseFloat(this.dataResponseIllustration.data.dtIllustration[key].RetCashBen3)
                                    this.dataForm1.totalCamKet_PLI += parseFloat(this.dataResponseIllustration.data.dtIllustration[key].RetCashBen1)
                                }
                            } else {
                                if (parseInt(this.dataResponseIllustration.data.dtIllustration[key].Age) >= 55) {
                                    this.dataForm1.total5_PLI += parseFloat(this.dataResponseIllustration.data.dtIllustration[key].RetCashBen3)
                                    this.dataForm1.totalCamKet_PLI += parseFloat(this.dataResponseIllustration.data.dtIllustration[key].RetCashBen1)
                                }
                            }
                            this.dataForm1.tichluy_PLI += parseFloat(this.dataResponseIllustration.data.dtIllustration[key].PaidPremium);

                        });

                        this.dataForm1.total5_PLI = this.dataForm1.total5_PLI * 1000;
                        this.dataForm1.totalCamKet_PLI = this.dataForm1.totalCamKet_PLI * 1000;
                        this.dataForm1.tichluy_PLI = this.dataForm1.tichluy_PLI * 1000;
                        // console.log(this.dataForm1.total5_PLI, this.dataForm1.totalCamKet_PLI);

                        this.totalFee = this.dataForm1.tichluy_PLI;

                        localStorage.setItem('dataChartStorage', JSON.stringify(this.dataChart));
                    }


                    this.goToStep(3);
                    this.scrollTo(80);

                    if (this.dataForm1.fee_more_year !== '')
                        this.dataForm1.fee_more_year = this.formatNum(this.dataForm1.fee_more_year);
                } else {
                    this.showModal = true;
                    this.messageModal = this.dataResponseIllustration.data.ErrLog ?? this.dataResponseIllustration.mss ?? 'Lỗi hệ thống, vui lòng thử lại!';

                    //todo chô này check Hợp đồng mất hiệu lực tại năm: 2
                    if (this.dataResponseIllustration.data.ErrLog === 'Hợp đồng mất hiệu lực tại năm: 2') {
                        this.autoAddFeeMore = true;
                        this.dataForm1.fee_more_year = this.formatNum((this.tempFee + parseInt(this.dataSub.data.ProductPremium[0].YPremiumAmt)) * 0.2);
                        this.messageModal = 'Để đảm bảo quyền lợi trong suốt thời hạn hợp đồng, bạn cần phải bổ sung Phí đóng thêm tối thiểu ' + this.dataForm1.fee_more_year.toString() + ' đồng mỗi năm.';
                    }

                    this.showLoading = false;

                    return false;
                }
                this.showLoading = false;
            },
            async getIllustration() {
                let data = this.dataResponseDetail[this.finalChoose[0]].data.ProductInfo;
                // console.log(this.dataSub);
                var myHeaders = new Headers();
                myHeaders.append("Content-Type", "application/json");

                var AdditionalPremium = this.dataForm1.fee_more_year.replaceAll(',', '');
                if ((data[0].ProductCode === "PLI" || data[0].ProductCode === "PLG") && AdditionalPremium === "") {
                    AdditionalPremium = this.dataForm1.phi_nam_dau;
                }

                var raw = {
                    "AdditionalPremium": AdditionalPremium,
                    "PremiumYear": (data[0].ProductCode === "PLI" || data[0].ProductCode === "PLG") ? "" : this.premiumYear.toString(),
                    "sdtInsured": [{
                        "DOB": "",
                        "InsuredType": "PO",
                        "InsuredName": this.dataForm1.name,
                        "OccClass": "1",
                        "Age": this.dataForm1.age,
                        "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                        "PORelationValue": "basic",
                        "LIRelationValue": ""
                    }],
                    "sdtRiders": []
                };
                if (this.dataForm1.age < 18)
                    raw["sdtInsured"] = [{
                            "DOB": "",
                            "InsuredType": "PO",
                            "InsuredName": "Bên Mua Bảo Hiểm",
                            "OccClass": "1",
                            "Age": "30",
                            "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                            "PORelationValue": "parent",
                            "LIRelationValue": ""
                        },
                        {
                            "DOB": "",
                            "InsuredType": "LI",
                            "InsuredName": this.dataForm1.name,
                            "OccClass": "1",
                            "Age": this.dataForm1.age,
                            "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                            "PORelationValue": "",
                            "LIRelationValue": ""
                        }
                    ]

                if (data[0].ProductCode === 'PLG') {
                    raw["sdtInsured"] = [{
                            "DOB": "",
                            "InsuredType": "PO",
                            "InsuredName": "Công Ty",
                            "OccClass": "1",
                            "Age": "18",
                            "Sex": "C",
                            "PORelationValue": "company",
                            "LIRelationValue": ""
                        },
                        {
                            "DOB": "",
                            "InsuredType": "LI",
                            "InsuredName": this.dataForm1.name,
                            "OccClass": "1",
                            "Age": this.dataForm1.age,
                            "Sex": this.dataForm1.gender === "1" ? "M" : "F",
                            "PORelationValue": "company",
                            "LIRelationValue": ""
                        }
                    ]
                }
                raw["sdtRiders"].push({
                    "ProductType": data[0].ProductType,
                    "RiderCode": data[0].ProductCode,
                    "InsuredName": this.dataForm1.name,
                    "SumAssured": this.dataForm1.muc_bao_ve,
                    "PolTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PolicyTerm,
                    "PremiumTerm": this.dataResponseDetail[this.finalChoose[0]].data.ProductPremium[0].PremiumTerm,
                    "mInPackage": "",
                    "mOutPackage": "",
                    "mDentalPackage": "",
                    "Option": data[0].ProductCode === "ULP5" ? this.dataForm1.package : data[0].ProductCode === "MTL101" ? "Term_10" : "",
                    "COILoading": "1"
                })

                Object.keys(this.dataSubFinal).forEach(key => {
                    let temp = {};
                    if (key === 'sk') {

                        // let codeHCO = {
                        //     1000000000: {'in':'','out':'','dental':''},
                        //     600000000: {'in':'','out':'','dental':''},
                        //     300000000: {'in':'','out':'','dental':''},
                        // }
                        //lấy code của HCO
                        // if(this.dataForm1.packageSub.sk === 1000000000){
                        //     codeHCO["1000000000"].in = data[1]['ProductPackage'][0].HCPackage[0] !== undefined ? data[1]['ProductPackage'][0].HCPackage[0].PackCode : '';
                        //     codeHCO["1000000000"].out = data[1]['ProductPackage'][1].HCPackage[0] !== undefined ? data[1]['ProductPackage'][1].HCPackage[0].PackCode : '';
                        //     codeHCO["1000000000"].dental = data[1]['ProductPackage'][2].HCPackage[0] !== undefined ? data[1]['ProductPackage'][2].HCPackage[0].PackCode : '';
                        // }
                        // if(this.dataForm1.packageSub.sk === 600000000){
                        //     codeHCO["600000000"].in = data[1]['ProductPackage'][0].HCPackage[1]  !== undefined ? data[1]['ProductPackage'][0].HCPackage[1].PackCode :'';
                        //     codeHCO["600000000"].out = data[1]['ProductPackage'][1].HCPackage[1] !== undefined ? data[1]['ProductPackage'][1].HCPackage[1].PackCode :'';
                        // }
                        // if(this.dataForm1.packageSub.sk === 300000000){
                        //     codeHCO["300000000"].in = data[1]['ProductPackage'][0].HCPackage[2] !== undefined ? data[1]['ProductPackage'][0].HCPackage[2].PackCode :'';
                        //     codeHCO["300000000"].out = data[1]['ProductPackage'][1].HCPackage[2] !== undefined ? data[1]['ProductPackage'][1].HCPackage[2].PackCode :'';
                        // }
                        // end lấy code của HCO


                        //lấy code của HCO3
                        let codeHCO3 = {
                            150000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            300000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            600000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            1000000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            },
                            2000000000: {
                                'in': '',
                                'out': '',
                                'dental': ''
                            }
                        }

                        let product = data.find(product => product.ProductCode === "HCO_3");
                        // Thinh Vuong
                        if (parseInt(this.dataForm1.packageSub.sk) === 2000000000) {
                            let inPackage = product?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In1" || pkg.PackCode === "HCO_3In11");
                            codeHCO3["2000000000"].in = inPackage ? inPackage.PackCode : '';

                            let outPackage = product?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out1");
                            codeHCO3["2000000000"].out = outPackage ? outPackage.PackCode : '';

                            let dentalPackage = product?.ProductPackage?.[2]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Den1");
                            codeHCO3["2000000000"].dental = dentalPackage ? dentalPackage.PackCode : '';
                        }

                        //Cao Cap
                        if (parseInt(this.dataForm1.packageSub.sk) === 1000000000) {
                            let inPackage = product?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In2" || pkg.PackCode === "HCO_3In12");
                            codeHCO3["1000000000"].in = inPackage ? inPackage.PackCode : '';

                            let outPackage = product?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out2");
                            codeHCO3["1000000000"].out = outPackage ? outPackage.PackCode : '';

                            let dentalPackage = product?.ProductPackage?.[2]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Den2");
                            codeHCO3["1000000000"].dental = dentalPackage ? dentalPackage.PackCode : '';
                        }

                        //Dac biet
                        if (parseInt(this.dataForm1.packageSub.sk) === 600000000) {
                            let inPackage = product?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In3" || pkg.PackCode === "HCO_3In13");
                            codeHCO3["600000000"].in = inPackage ? inPackage.PackCode : '';
                            let outPackage = product?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out3");
                            codeHCO3["600000000"].out = outPackage ? outPackage.PackCode : '';
                        }

                        //Pho Thong
                        if (parseInt(this.dataForm1.packageSub.sk) === 300000000) {
                            let inPackage = product?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In4" || pkg.PackCode === "HCO_3In14");
                            codeHCO3["300000000"].in = inPackage ? inPackage.PackCode : '';

                            let outPackage = product?.ProductPackage?.[1]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3Out4");
                            codeHCO3["300000000"].out = outPackage ? outPackage.PackCode : '';
                        }

                        //Co ban
                        if (parseInt(this.dataForm1.packageSub.sk) === 150000000) {
                            let inPackage = product?.ProductPackage?.[0]?.HCPackage?.find(pkg => pkg.PackCode === "HCO_3In5" || pkg.PackCode === "HCO_3In15");
                            codeHCO3["150000000"].in = inPackage ? inPackage.PackCode : '';
                        }

                        temp = {
                            "ProductType": 'RD',
                            "RiderCode": 'HCO_3',
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataForm1.packageSub.sk,
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": this.checkNoiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['in'] : "", //default
                            "mOutPackage": this.checkNgoaiTru() ? codeHCO3[this.dataForm1.packageSub.sk]['out'] : "", //default
                            "mDentalPackage": this.checkCSR() ? codeHCO3[this.dataForm1.packageSub.sk]['dental'] : "", //default
                            "Option": "",
                            "COILoading": "1"
                        }
                    } else if (key === 'tai_nan') {
                        temp = {
                            "ProductType": 'RD',
                            "RiderCode": 'ADD3',
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataSubFinal[key],
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": "",
                            "COILoading": "1"
                        }

                    } else if (key === 'benh_hiem_ngheo') {
                        temp = {
                            "ProductType": 'RD',
                            "RiderCode": 'CI88_ADD_UL',
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataSubFinal[key],
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": "",
                            "COILoading": "1"
                        }
                    }

                    raw["sdtRiders"].push(temp)

                });
                if (data[0].ProductCode === "ILP") {
                    raw["sdtFund"] = []
                    Object.keys(this.dataQuy).forEach(key => {
                        let temp = {
                            "FundCode": this.dataQuy[key].id,
                            "FundPercent": (this.dataQuy[key].value).toString()
                        }
                        raw["sdtFund"].push(temp);
                    })
                }

                var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: JSON.stringify(raw),
                    redirect: 'follow'
                };

                let res = await fetch(this.domain + "/api/tool/calculate-illustration", requestOptions)
                await res.json().then(result => {
                        localStorage.setItem('dataResponseIllustration', JSON.stringify(result));
                    })
                    .catch(error => console.log('error', error));
            },
            commafy(num) {
                var str = num.toString().split('.');
                if (str[0].length >= 5) {
                    str[0] = str[0].replace(/(\d)(?=(\d{3})+$)/g, '$1.');
                }
                if (str[1] && str[1].length >= 5) {
                    str[1] = str[1].replace(/(\d{3})/g, '$1 ');
                }
                return str.join('.');
            },
            async changePremiumYear(year) {

                this.premiumYear = year.toString();
                this.showLoading = true;

                await this.getDataChart();
                this.showLoading = false;
            },
            async eventFeeMore() {
                this.dataForm1.fee_more_year = (this.dataForm1.fee_more_year).replaceAll(".", "");

                if (this.autoAddFeeMore === true) {
                    if (this.dataForm1.fee_more_year < this.minFee || this.dataForm1.fee_more_year > this.maxFee) {
                        this.showModal = true;
                        this.messageModal = 'Phí đóng thêm vượt mức quy định. Vui lòng nhập lại phí đóng thêm trong giới hạn: ' + this.formatNum(this.minFee) + '-' + this.formatNum(this.maxFee) + ' đồng';
                        this.dataForm1.fee_more_year = this.commafy(this.dataForm1.fee_more_year);
                        this.autoAddFeeMore = false;
                        return false;
                    } else {
                        localStorage.removeItem('dataResponseIllustration');
                        localStorage.removeItem('dataChartStorage');
                        this.showLoading = true;

                        await this.getDataChart();
                    }
                } else {
                    if (this.dataForm1.fee_more_year < 0 || this.dataForm1.fee_more_year > this.maxFee) {
                        this.showModal = true;
                        this.messageModal = 'Phí đóng thêm vượt mức quy định. Vui lòng nhập lại phí đóng thêm không quá ' + this.formatNum(this.maxFee) + ' đồng';
                        this.dataForm1.fee_more_year = this.commafy(this.dataForm1.fee_more_year);
                        this.autoAddFeeMore = false;
                        return false;
                    } else {
                        localStorage.removeItem('dataResponseIllustration');
                        localStorage.removeItem('dataChartStorage');
                        this.showLoading = true;

                        await this.getDataChart();
                    }
                }



                this.dataForm1.fee_more_year = this.commafy(this.dataForm1.fee_more_year);
            },
            getCookie(key) {
                var keyValue = document.cookie.match('(^|;) ?' + key + '=([^;]*)(;|$)');
                return keyValue ? keyValue[2] : null;
            }
        }))
    })
</script>
@endpush
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  