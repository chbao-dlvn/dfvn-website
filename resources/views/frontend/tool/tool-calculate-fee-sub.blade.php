@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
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
    <?php

    ?>
    <div id="box-calculate" x-data="calculateFee" x-init="initAction()">
        <form class="mb-0" id="formStep1" action="" x-data="dataForm1" autocomplete="off">
            <div id="step-1" x-show="step === 1" x-transition>
                @include('frontend/tool/partials/sub/step-1')
            </div>

            <div id="step-2" x-show="step === 2" x-transition>
                @include('frontend/tool/partials/sub/step-2')
            </div>
            <div id="step-4" x-show="step === 4" x-transition>
                @include('frontend/tool/partials/sub/step-4')
            </div>
        </form>

        <div x-transition class="modal fade" :class="showModal ? 'show d-block':''" id="modalTool" data-bs-backdrop="static" aria-modal="true" role="dialog"
             data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <button x-on:click="showModal=false" type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            <svg width="18" height="18" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 2L23 23M23 2L2 23" stroke="#2F3340" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="text-mess" x-text="messageModal"></p>
                        <template x-if="showMoreTuVan">
                            <div class="swap-btn">
                                <button class="dai-btn m-auto w-auto" x-on:click="showModal=false; goToStep(2); goToStep2('tu_van'); scrollTo(0); stepPre = '1'">Tư vấn ngay</button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        <div x-transition class="modal fade" :class="showLoading ? 'show d-block':''" id="modalLoading" data-bs-backdrop="static" aria-modal="true" role="dialog"
             data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body text-center">
                        <lord-icon
                            src="/vendor/lordicon/wired-outline-331-loader-2.json"
                            trigger="loop"
                            colors="primary:#de181f ,secondary:#121331"
                            style="width:65px;height:65px">
                        </lord-icon>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($source === "" && $show)
        <div class="modal fade show" id="modalErrorLead" data-bs-backdrop="static"
             data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLiveLabel"
             style="display: block; background: #0000005e" aria-modal="true" role="dialog">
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

<script src="https://www.google.com/recaptcha/api.js" defer></script>
@push('scripts')

    @vite([
        'resources/frontend/js/alpinejs@3.x.x.min.js',
        'resources/frontend/js/page/cong-cu-tinh-phi.js',
        'resources/frontend/js/page/partials/custom-select-option.js',
    ])

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('calculateFee', () => ({
                step: 1, step2: 2.1, showModal: false, showLoading: false, messageModal: '',showError: false,
                dataForm1 : {
                    name: '', gender: '', birthday: '', age: 0, income: '', phone: '', email: '',
                    province: '', district: '', description: '',gg_captcha_tuvan: '', agree_form_tu_van: true, agree_noidung2: true,
                },
                dataTemp: JSON.parse('{{ $dataProductTool }}'.replace(/&quot;/g,'"').replace(/&#039;/g,'"')),
                dataCookie: JSON.parse('{{ $dataCookie }}'.replace(/&quot;/g,'"').replace(/&#039;/g,'"')) ,
                productDefault: 'ULP5', SumAssured: 2000000000, PremiumTerm: 25,
                currentSub: 'ADD3', dataResponse: [], dataDetailHCO: [], dataTemp2: [], genderLabel: '', domain: '', showMoreTuVan: false,
                mInPackage: {},
                mOutPackage: {},
                mDentalPackage: {},
                initAction(){
                    let params = (new URL(document.location)).searchParams;
                    let pro = params.get("pro");

                    let dataCus = JSON.parse(localStorage.getItem('dataCustomer'));
                    let domain = window.location.hostname;
                    if (domain === '127.0.0.1')
                        this.domain = 'https://daichi.starseed.fr';

                    this.dataForm1.name = dataCus.name ?? '';
                    this.dataForm1.phone = dataCus.phone ?? '';
                    this.dataForm1.gender = this.getCookie('genderL') ?? '';
                    this.dataForm1.birthday = dataCus.birthday ?? '';

                    if (pro !== null && (pro === 'ADD3' || pro === 'HCO' || pro === 'HCO_3' || pro === 'CI88_ADD_UL')){
                        this.currentSub = pro;

                    }else{
                        this.showModal = true;
                        this.messageModal = 'Vui lòng chọn sản phẩm!';
                        this.currentSub = '';
                    }
                    if (this.dataCookie.set === true){
                        this.setCookie('utm_source', this.dataCookie.data, 1);
                    }
                    else {
                        this.delete_cookie('utm_source');
                    }
                },
                getCookie(key) {
                    var keyValue = document.cookie.match('(^|;) ?' + key + '=([^;]*)(;|$)');
                    return keyValue ? keyValue[2] : null;
                },
                goToStep(step) {
                    this.step = step;
                    // console.log(this.step,this.step2, this.finalChoose, this.dataChoose);
                },
                goToStep2(step) {
                    this.stepPre = this.step2;
                    this.step2 = step;
                    // console.log(this.step,this.step2, this.finalChoose, this.dataChoose);
                },
                formatNum(n) {
                    let myArray = n.toString().split(".");
                    let tempArr = (myArray[0]/100).toString().split(".");
                    let final = '';
                    if(tempArr[1] !== undefined){
                        if(tempArr[1] >= 50){
                            tempArr[0] = parseInt(tempArr[0]) + 1; tempArr[1] = '00';
                        }
                        if(tempArr[1] < 50){
                            tempArr[1] = '00';
                        }
                        final = parseInt(tempArr[0].toString() + tempArr[1]);
                    }
                    else{
                        final = n;
                    }

                    return new Intl.NumberFormat('de-DE').format(final);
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
                async submitFormStep1() {
                    if (this.valid(this.dataForm1)) {//true and next
                       

                        localStorage.setItem('dataCustomer', JSON.stringify({
                            gender: this.gender, name: this.name, phone: this.phone, birthday: this.birthday
                        }));

                        this.setCookie('genderL', this.gender, 100);

                        let arrBirthday = (this.dataForm1.birthday).split('/');
                        let birthdate = new Date(arrBirthday[2]+'/'+arrBirthday[1] +'/'+arrBirthday[0]);
                        this.dataForm1.age = this.ageFunc(birthdate);


                        if (this.dataForm1.age <= 0){
                            var date1 = new Date();
                            var date2 = new Date(arrBirthday[1]+'/'+arrBirthday[0] +'/'+arrBirthday[2]);
                            var Difference_In_Time = date1.getTime() - date2.getTime();

                            var Difference_In_Days = Difference_In_Time / (1000 * 3600 * 24);
                            if (Difference_In_Days < 30){
                                this.showModal = true;
                                this.messageModal = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                this.showMoreTuVan = true;
                                return false;
                            }
                        }

                        this.showLoading = true;
                        if (this.currentSub === 'ADD3'){
                            if (this.dataForm1.age < 0 || this.dataForm1.age > 65){
                                this.showModal = true;
                                this.messageModal = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                this.showMoreTuVan = true;
                                this.showLoading = false;
                                return false;
                            }
                        }
                        if (this.currentSub === 'CI88_ADD_UL'){
                            if (this.dataForm1.age < 1 || this.dataForm1.age > 60){
                                this.showModal = true;
                                this.messageModal = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                this.showMoreTuVan = true;
                                this.showLoading = false;
                                return false;
                            }
                        }
                        if (this.currentSub === 'HCO' || this.currentSub === 'HCO_3'  ){
                            if (this.dataForm1.age < 0 || this.dataForm1.age > 65){
                                this.showModal = true;
                                this.messageModal = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                this.showMoreTuVan = true;
                                this.showLoading = false;
                                return false;
                            }
                        }

                        if (this.currentSub === 'HCO' || this.currentSub === 'HCO_3' ){
                            await this.getInfoDetail();
                            let temp = JSON.parse(localStorage.getItem('dataResponseInfoDetailSub'));
                            if (temp.data.Status === "00") {
                                if (parseInt(temp.data.ProductPremium[0].YPremiumAmt) > parseInt(temp.data.ProductInfo[1].ProductRecommend[0].Min_BS_Premium)){
                                    this.dataDetailHCO = temp;

                                    if (this.dataForm1.age < 16 || (this.dataForm1.age >= 61 && this.dataForm1.age <= 65)){

                                    }
                                }
                                else{
                                    this.showModal = true;
                                    this.messageModal = 'Không chọn được sp';
                                    this.showLoading = false;

                                    return false;
                                }
                            }
                            else{
                                this.showModal = true;

                                let message = temp.data.ErrLog;
                                if (message === 'Index was outside the bounds of the array.'){
                                    message = 'Index was outside the bounds of the array.';
                                }

                                if (message === 'Không tìm thấy sản phẩm nào phù hợp với user'){
                                    message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                    this.showMoreTuVan = true;
                                }

                                if (message === 'Out of range!'){
                                    message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                    this.showMoreTuVan = true;
                                }

                                if (message === 'Anh/chị chưa được cấp quyền bán sản phẩm này '){
                                    message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                    this.showMoreTuVan = true;
                                }

                                this.messageModal = message;

                                this.showLoading = false;

                                return false;
                            }
                        }
                        console.log(this.dataTemp2);
                        //TODO call api
                        await this.checkDetailProduct();

                        let temp = JSON.parse(localStorage.getItem('dataResponsePremiumSub'));
                        this.showLoading = false;

                        if (temp.data.Status === "00") {
                            this.dataResponse = temp;
                            this.step = 2;
                            console.log(this.dataResponse);
                        }else{
                            this.showModal = true;
                            let message = temp.data.ErrLog;
                            if (message === 'BH Tai Nạn Cao Cấp - Vượt giới hạn tối đa về số tiền bảo hiểm đối với sản phẩm bổ sung. Xin vui lòng giảm số tiền bảo hiểm'){
                                message = "Bạn vui lòng chọn Số tiền bảo hiểm dưới 500 triệu đồng để phù hợp với độ tuổi tham gia";
                            }

                            if (message === 'Index was outside the bounds of the array.'){
                                message = 'Index was outside the bounds of the array.';
                            }

                            if (message === 'Không tìm thấy sản phẩm nào phù hợp với user'){
                                message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                this.showMoreTuVan = true;
                            }

                            if (message === 'Anh/chị chưa được cấp quyền bán sản phẩm này '){
                                message = 'Rất tiếc! Tuổi tham gia của bạn chưa phù hợp với nhu cầu bạn chọn. Vui lòng thay đổi nhu cầu hoặc cung cấp thông tin liên lạc để chúng tôi hỗ trợ tư vấn sản phẩm phù hợp hơn.';
                                this.showMoreTuVan = true;
                            }

                            this.messageModal = message;

                            return false;
                        }
                        this.dataTemp = {
                            "ULP5": this.dataTemp["ULP5"],
                            "ILP": this.dataTemp["ILP"],
                            "MTL101": this.dataTemp["MTL101"],
                        };

                    } else {
                        this.showError = true;
                    }
                },
                setCookie(cname, cvalue, exdays) {
                    const d = new Date();
                    d.setTime(d.getTime() + (exdays*24*60*60*1000));
                    let expires = "expires="+ d.toUTCString();
                    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
                },
                checkShow(mainPro){
                    if (this.currentSub === 'HCO' && mainPro === 'MTL101'){
                        if (this.dataForm1.age < 16 || (this.dataForm1.age >= 61 && this.dataForm1.age <= 65)){
                            return false;
                        }
                    }
                    if (this.currentSub === 'ADD3' && mainPro === 'MTL101'){
                        if (this.dataForm1.age >= 61 && this.dataForm1.age <= 65){
                            return false;
                        }
                    }
                    return true;
                },
                async changeMainProduct(codeProduct){
                    this.showLoading = true;
                    this.productDefault = codeProduct;
                    await this.checkDetailProduct();

                    let temp = JSON.parse(localStorage.getItem('dataResponsePremiumSub'));
                    this.showLoading = false;

                    if (temp.data.Status === "00") {
                        this.dataResponse = temp;
                        this.step = 2;
                        console.log(this.dataResponse);
                    }else{
                        this.showModal = true;
                        this.messageModal = temp.data.ErrLog;
                        return false;
                    }


                    this.showLoading = false;
                },

                checkMail(){
                    var email = this.dataForm1.email;
                    var filter = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                    return filter.test(email);
                },
                scrollTo(num) {
                    window.scrollTo({top: num, behavior: 'smooth'});
                },
                async submitTuVanNgay() {
                    this.dataForm1.gg_captcha_tuvan =  document.getElementById('g-recaptcha-response').value;
                    if ((this.dataForm1.email !== '' && this.checkMail() === false) || this.dataForm1.gg_captcha_tuvan === ''
                        || this.dataForm1.province === '' || this.dataForm1.phone === '' || this.dataForm1.district === '' || !this.dataForm1.agree_form_tu_van || !this.dataForm1.agree_noidung2){
                        this.showError = true; return false;
                    }

                    this.showLoading = true;

                    let dataResponse = JSON.parse(localStorage.getItem('dataResponsePremiumSub'));
                    let formData = this.dataForm1;
                    formData['totalMoney'] = 0;
                    formData['totalFee'] = 0;
                    formData['dataSubFinal'] = this.currentSub;
                    formData['type'] = 2;
                    formData['finalChoose'] = this.currentSub;
                    formData['dataResponseIllustration'] = dataResponse.data.ProductPremium;
                    formData['_token'] = '{{ csrf_token() }}';

                    let res = await fetch("/api/submit-form-bmh", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            {{--"X-Csrf-Token": '{{ csrf_token() }}'--}}
                        },
                        body: JSON.stringify(formData)
                    });
                    await res.json().then(result => {

                        if(result.status === 'success'){
                            this.step2 = 'pu-tuvan';
                            this.goToStep(4);
                            this.showLoading = false;
                        }
                        else {
                            this.showModal = true;
                            this.showLoading = false;
                            this.messageModal = result.message
                        }
                    })
                        .catch(error => { this.showModal = true; this.messageModal = error});
                },
                valid(data){
                    let temp = true;
                    Object.keys(data).forEach(key => {
                        if (key !== 'description' && key !== 'gg_captcha_tuvan' && key !== 'province' && key !== 'district'
                            && key !== 'email' && key !== 'phone'){
                            if(data[key] === null || data[key].length <= 0){
                                temp =  false;
                            }
                        }
                    });

                    return temp;
                },
                filter(arr, criteria) {
                    let temp = false;
                    Object.keys(arr).forEach(key => {
                        if(arr[key] === criteria){
                            temp =  true;
                        }
                    });
                    return temp;
                },
                commafy( num ) {
                    var str = num.toString().split('.');
                    if (str[0].length >= 5) {
                        str[0] = str[0].replace(/(\d)(?=(\d{3})+$)/g, '$1,');
                    }
                    if (str[1] && str[1].length >= 5) {
                        str[1] = str[1].replace(/(\d{3})/g, '$1 ');
                    }
                    return str.join('.');
                },
                checkNoiTru(){
                    if(this.dataForm1.income === '1000000000' && this.dataForm1.age <= 65) {
                        return true;
                    }

                    if(this.dataForm1.income === '600000000' && this.dataForm1.age <= 65){
                        return true;
                    }

                    if(this.dataForm1.income === '300000000' && this.dataForm1.age <= 65){
                        return true;
                    }
                    if (this.mInPackage && typeof this.mInPackage === 'object' && !Array.isArray(this.mInPackage) && Object.keys(this.mInPackage).length > 0) {
                        return true;
                    }
                    
                  

                    return false;
                },
                checkNgoaiTru(){
                    if(this.dataForm1.income === '1000000000' && this.dataForm1.age <= 60){
                        return true;
                    }

                    if(this.dataForm1.income === '600000000' && this.dataForm1.age <= 60){
                        return true;
                    }

                    if(this.dataForm1.income === '300000000' && this.dataForm1.age <= 60){
                        return true;
                    }
                    console.log('mOutPackage',this.mOutPackage);
                    if (this.mOutPackage && typeof this.mOutPackage === 'object' && !Array.isArray(this.mOutPackage) && Object.keys(this.mOutPackage).length > 0) {
                        return true;
                    }

                    return false;
                },
                checkCSR(){
                    if(this.dataForm1.income === '1000000000' && this.dataForm1.age <= 60){
                        return true;
                    }
                    console.log( 'mDentalPackage', this.mDentalPackage);
                    if (this.mDentalPackage && typeof this.mDentalPackage === 'object' && !Array.isArray(this.mDentalPackage) && Object.keys(this.mDentalPackage).length > 0) {
                        return true;
                    }
                   

                    return false;
                },

                async checkDetailProduct(){

                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/json");

                    var raw = {
                        "sdtInsured": [
                            {
                                "DOB": "",
                                "InsuredType": "PO",
                                "InsuredName": this.dataForm1.name,
                                "OccClass": "1",
                                "Age": this.dataForm1.age,
                                "Sex": this.dataForm1.gender === "1" ? "M": "F",
                                "PORelationValue": "basic",
                                "LIRelationValue": ""
                            }
                        ],
                        "sdtRiders": [
                        ]
                    };
                    if(this.dataForm1.age < 18)
                        raw["sdtInsured"] = [
                            {
                                "DOB": "",
                                "InsuredType": "PO",
                                "InsuredName": "Bên Mua Bảo Hiểm",
                                "OccClass": "1",
                                "Age": "30",
                                "Sex": this.dataForm1.gender === "1" ? "M": "F",
                                "PORelationValue": "parent",
                                "LIRelationValue": ""
                            },
                            {
                                "DOB": "",
                                "InsuredType": "LI",
                                "InsuredName": this.dataForm1.name,
                                "OccClass": "1",
                                "Age": this.dataForm1.age,
                                "Sex": this.dataForm1.gender === "1" ? "M": "F",
                                "PORelationValue": "",
                                "LIRelationValue": ""
                            }
                        ]

                    if(this.productDefault === "ULP5"){
                        raw["sdtRiders"].push({
                            "ProductType": 'BS',
                            "RiderCode": 'ULP5',
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.SumAssured,
                            "PolTerm": this.PremiumTerm,
                            "PremiumTerm": this.PremiumTerm,
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": 'BB',
                            "COILoading": "1"
                        })
                    }

                    if(this.productDefault === "MTL101"){
                        raw["sdtRiders"].push({
                            "ProductType": 'BS',
                            "RiderCode": 'MTL101',
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.currentSub ==='HCO'?'5000000000': this.SumAssured,
                            "PolTerm": this.PremiumTerm,
                            "PremiumTerm": this.PremiumTerm,
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": "Term_10",
                            "COILoading": "1"
                        })
                    }
                    if(this.productDefault === "ILP"){
                        raw["sdtRiders"].push({
                            "ProductType": 'BS',
                            "RiderCode": 'ILP',
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.SumAssured,
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": "",
                            "mOutPackage": "",
                            "mDentalPackage": "",
                            "Option": "",
                            "COILoading": "1"
                        })
                    }


                    if (this.currentSub === 'HCO' ){
                        let keyPackage = 0;
                        if (this.dataForm1.income === '600000000')
                            keyPackage = 1;

                        if (this.dataForm1.income === '300000000')
                            keyPackage = 2;
                   


                        raw["sdtRiders"].push({
                            "ProductType": 'RD',
                            "RiderCode": this.currentSub,
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataForm1.income,
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": this.checkNoiTru() ? this.dataDetailHCO.data.ProductInfo[1].ProductPackage[0].HCPackage[keyPackage].PackCode : "",//default
                            "mOutPackage": this.checkNgoaiTru() ? this.dataDetailHCO.data.ProductInfo[1].ProductPackage[1].HCPackage[keyPackage].PackCode : "",//default
                            "mDentalPackage": this.checkCSR() ? this.dataDetailHCO.data.ProductInfo[1].ProductPackage[2].HCPackage[0].PackCode : "",//default
                            "Option": "",
                            "COILoading": "1"
                        })
                       
                    }
                    
                    //Rider HCO_3
                    if(this.currentSub === 'HCO_3' ) {
                        const dataResponseInfoDetailSub = JSON.parse(localStorage.getItem('dataResponseInfoDetailSub'));
                        const dataProductInfo = dataResponseInfoDetailSub?.data?.ProductInfo;
                        let dataDetailHCO3 = dataProductInfo.find((item,index) => {
                            return item.ProductCode === 'HCO_3';
                        })
                        const ProductPackageHC03  =  dataDetailHCO3?.ProductPackage;
                        const HCPackagesNoiTru = ProductPackageHC03[0]?.HCPackage  ;
                        const HCPackagesNgoaiTru  = ProductPackageHC03[1]?.HCPackage  ;
                        const HCPackagesCSR  = ProductPackageHC03[2]?.HCPackage  ;
                        const ageGroups = [
                            { min: 0, max: 5 },
                            { min: 6, max: 65 },
                            { min: 0, max: 60 }
                        ];
                        const currentAgeGroup = ageGroups.find(group => this.dataForm1.age >= group.min && this.dataForm1.age <= group.max);
                        console.log('currentAgeGroup' , currentAgeGroup);
                      
                        const filteredNoiTru = HCPackagesNoiTru.filter(hcPkg => {
                            const isAgeValid = this.dataForm1.age >= parseInt(hcPkg.MinAge) && this.dataForm1.age <= parseInt(hcPkg.MaxAge);
                            const isIncomeValid = this.dataForm1.income == parseInt(hcPkg.PackageValues || 0);
                            return isAgeValid && isIncomeValid 
                        });
                        let mInPackage = [];
                        if (currentAgeGroup) {
                            if (currentAgeGroup.min === 0 && currentAgeGroup.max === 5) {
                                mInPackage = filteredNoiTru.find(hcPkg => 
                                hcPkg.sDescription.includes("Tự chuyển thành Đồng chi trả")
                                );
                            } else {
                                mInPackage = filteredNoiTru.find(hcPkg => 
                                !hcPkg.sDescription.includes("Đồng chi trả")
                                );
                            }
                        }
                    
                        this.mInPackage = mInPackage;
                        const mOutPackage = HCPackagesNgoaiTru.find(hcPkg => {
                            const isIncomeValid = this.dataForm1.income == parseInt(hcPkg.PackageValues || 0);
                            return isIncomeValid;
                        });
                        console.log('mOutPackage',mOutPackage);
                        this.mOutPackage = mOutPackage;
                        const mDentalPackage = HCPackagesCSR.find(hcPkg => {
                            const isIncomeValid = this.dataForm1.income == parseInt(hcPkg.PackageValues || 0);
                            return isIncomeValid;
                        });
                        this.mDentalPackage = mDentalPackage;
                      
                     
                       
                       

                        raw["sdtRiders"].push({
                            "ProductType": 'RD',
                            "RiderCode": this.currentSub,
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataForm1.income,
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": mInPackage?.PackCode,
                            "mOutPackage": mOutPackage?.PackCode,
                            "mDentalPackage": mDentalPackage?.PackCode,
                            "Option": "",
                            "COILoading": "1"
                        })
                    }
                    else{
                        raw["sdtRiders"].push({
                            "ProductType": 'RD',
                            "RiderCode": this.currentSub,
                            "InsuredName": this.dataForm1.name,
                            "SumAssured": this.dataForm1.income,
                            "PolTerm": "0",
                            "PremiumTerm": "0",
                            "mInPackage": '',//default
                            "mOutPackage": '',//default
                            "mDentalPackage": '',//default
                            "Option": "",
                            "COILoading": "1"
                        })
                    }
                    console.log('raw 1',raw);

                    console.log(this.currentSub,this.checkNoiTru(),this.checkNgoaiTru(),this.checkCSR())
                    var requestOptions = {
                        method: 'POST',
                        headers: myHeaders,
                        body: JSON.stringify(raw),
                        redirect: 'follow'
                    };

                    let res = await fetch(this.domain + "/api/tool/calculate-premium", requestOptions)
                    await res.json().then(result => {
                        localStorage.setItem('dataResponsePremiumSub', JSON.stringify(result));
                    })
                        .catch(error => console.log('error', error));
                },

                async getInfoDetail(){
                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/json");

                    var raw = {
                        "annualIncome": 800000000,
                        "sdtInsured": [
                            {
                                "DOB": "",
                                "InsuredType": "PO",
                                "InsuredName": this.dataForm1.name,
                                "OccClass": "1",
                                "Age": this.dataForm1.age,
                                "Sex": this.dataForm1.gender === "1" ? "M": "F",
                                "PORelationValue": "basic",
                                "LIRelationValue": ""
                            }
                        ],
                        "sdtRiders": [
                            {
                                "ProductType": 'BS',
                                "RiderCode": 'ULP5',
                                "InsuredName": this.dataForm1.name,
                                "SumAssured": "0",
                                "PolTerm": "0",
                                "PremiumTerm": "0",
                                "mInPackage": "",
                                "mOutPackage": "",
                                "mDentalPackage": "",
                                "Option": 'BB',
                                "COILoading": "1"
                            },
                        ]
                    };
                    
                    if(this.dataForm1.age < 18)
                        raw["sdtInsured"] = [
                            {
                                "DOB": "",
                                "InsuredType": "PO",
                                "InsuredName": "Bên Mua Bảo Hiểm",
                                "OccClass": "1",
                                "Age": "30",
                                "Sex": this.dataForm1.gender === "1" ? "M": "F",
                                "PORelationValue": "parent",
                                "LIRelationValue": ""
                            },
                            {
                                "DOB": "",
                                "InsuredType": "LI",
                                "InsuredName": this.dataForm1.name,
                                "OccClass": "1",
                                "Age": this.dataForm1.age,
                                "Sex": this.dataForm1.gender === "1" ? "M": "F",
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

                        console.log('result',result);
                        localStorage.setItem('dataResponseInfoDetailSub', JSON.stringify(result));
                    })
                        .catch(error => console.log('error', error));
                },

            }))
        })
    </script>
@endpush
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  
