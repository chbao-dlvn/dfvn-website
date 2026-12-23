@vite([
        'resources/frontend/sass/page/partials/_custom-select-option.scss',
        'resources/frontend/sass/page/partials/cal-fee-box.scss',

    ])

@php
    $show = true;
    $dataOptions = [];
    $defaultAl ='';
  

    if (Route::currentRouteName() === 'frontend.GPBH_index'){
        $dataOptions = [
            'ULP5' => 'An Tâm Song Hành',
            'ILP' => 'An Thịnh Đầu Tư',
            'MTL101' => 'Đại Gia An Phúc',
            'PLI' => 'An Nhàn Hưu Trí',
            'PLG' => 'Hưng Nghiệp Hưu Trí',
            'HCO_3' => 'BH Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
            'ADD3' => 'BH Tai Nạn Cao Cấp',
            'HCO' => 'BH Chăm Sóc Sức Khỏe Toàn Cầu',
            'CI88_ADD_UL' => 'BH Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
        ];
        $defaultAl = 'ULP5';
    }
    else if(Route::currentRouteName() === 'frontend.listing'){
        if(request()->route('cateId') === '5'){
            $dataOptions = [
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'ULP5';
        }else if (request()->route('cateId') === '6'){
            $dataOptions = [
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'HCO_3';
        }else if (request()->route('cateId') === '7'){
            $dataOptions = [
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'ULP5';
        }else{
            $show = false;
        }
    }
    else if(Route::currentRouteName() === 'frontend.post_detail'){
        if(request()->route('postId') === '49'){
            $dataOptions = [
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'ULP5';
        }else if (request()->route('postId') === '50'){
            $dataOptions = [
                'ILP' => 'An Thịnh Đầu Tư',
                'ULP5' => 'An Tâm Song Hành',
                'MTL101' => 'Đại Gia An Phúc',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'ILP';
        }else if (request()->route('postId') === '61'){
            $dataOptions = [
                'MTL101' => 'Đại Gia An Phúc',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'MTL101';
        }else if (request()->route('postId') === '51'){
            $dataOptions = [
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'PLI';
        }else if (request()->route('postId') === '52'){
            $dataOptions = [
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'HCO';
        }
        else if (request()->route('postSlug') === 'bao-hiem-cham-soc-suc-khoe-toan-cau-24-7'){
            $dataOptions = [
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'HCO_3';
        }else if (request()->route('postId') === '54'){
            $dataOptions = [
                'ADD3' => 'Tai Nạn Cao Cấp',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'MTL101' => 'Đại Gia An Phúc',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'ADD3';
        }else if (request()->route('postId') === '58'){
            $dataOptions = [
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'MTL101' => 'Đại Gia An Phúc',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
            ];
            $defaultAl = 'CI88_ADD_UL';
        }
        else if (request()->route('postId') === '51'){
            $dataOptions = [
                'PLI' => 'An Nhàn Hưu Trí',
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'PLI';
        }
        else if (request()->route('postId') === '68'){
            $dataOptions = [
                'PLG' => 'Hưng Nghiệp Hưu Trí',
                'PLI' => 'An Nhàn Hưu Trí',
                'ULP5' => 'An Tâm Song Hành',
                'ILP' => 'An Thịnh Đầu Tư',
                'MTL101' => 'Đại Gia An Phúc',
                'HCO_3' => 'Chăm Sóc Sức Khỏe Toàn Cầu 24/7',
                'ADD3' => 'Tai Nạn Cao Cấp',
                'HCO' => 'Chăm Sóc Sức Khỏe Toàn Cầu',
                'CI88_ADD_UL' => 'Bệnh Hiểm Nghèo Cao Cấp Toàn Diện',
            ];
            $defaultAl = 'PLG';
        }else{
            $show = false;
        }
    }
    else{
        $show = false;
    }

@endphp
<div id="cal-fee-box" class="container section-top {{ $show ? '' : 'd-none' }}" x-data="calFee" x-init="initAction()">
    <div class="section-header-left">
        <p class="section-header-left__subtitle m-0">{!! getSettingEdit('cal-fee_desc') !!}</p>
        <h2 class="section-header-left__title mb-0">{!! getSettingEdit('cal-fee_title') !!}</h2>
    </div>

    <div class="cal-fee-box-wrapper section-top">
        <div class="cal-fee-box d-flex flex-column flex-lg-row">
            <div class="cal-fee-box__step">
                <p class="m-0 cal-fee-box__step__title">{!! getSettingEdit('cal-fee_bancomuon') !!}</p>

                <div class="cal-fee-timeline">
                    <div class="line-step"></div>
                    <div class="d-flex flex-row align-items-center cal-fee-timeline__item first-child">
                        <div class="step-dot active">
                        </div>
                        <div class="d-flex flex-column">
                            <p class="cal-fee-timeline__item__title active mb-0">{!! getSettingEdit('cal-fee_nhapthongtin') !!}</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row align-items-center  cal-fee-timeline__item">
                        <div class="step-dot">
                        </div>
                        <div class="d-flex flex-column">
                            <p class="cal-fee-timeline__item__title  mb-0">{!! getSettingEdit('cal-fee_nhapkehoach') !!}</p>
                        </div>
                    </div>
                    <div class="d-flex flex-row align-items-center  cal-fee-timeline__item">
                        <div class="step-dot">
                        </div>
                        <div class="d-flex flex-column">
                            <p class="cal-fee-timeline__item__title  mb-0">{!! getSettingEdit('cal-fee_nhanketqua') !!}</p>
                        </div>
                    </div>

                </div>

            </div>


            <div class="cal-fee-box__form position-relative flex-grow-1">
                <p class="cal-fee-box__form__title"><b>{!! getSettingEdit('cal-fee_chaoban') !!}</b></p>
                <p class="cal-fee-box__form__subtitle">{!! getSettingEdit('cal-fee_haydien') !!}</p>

                <label class="cal-fee-box__form__label">{!! getSettingEdit('cal-fee_bandang') !!}</label>
                @include('layouts.common.custom-select-option-alpine', [
                    'name' => 'product',
                    'data' => $dataOptions
                ])

                <div class="row mt-4 mb-4">
                    <div class="col-12 col-md-6 px-0 px-md-2 my-2">
                        <div class="input-container name-input" :class="name !== '' ? 'active':''">
                            <label for="name" class="label">Họ tên *</label>
                            <input role="presentation" autocomplete="off" type="text" name="name" x-model="name" class="form-control input-custom " id="name" placeholder="Họ tên *"/>
                            <label x-show="(showError && name === '')" id="name-error" class="error" for="name">Thông tin bắt buộc</label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 px-0 px-md-2 my-2">
                        <div class="custom-select gender-select position-relative">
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
                </div>


                <div class="next-btn-wrapper align-items-center d-flex justify-content-center align-items-md-end d-flex justify-content-md-end">
                    <a x-on:click="nextStep()" class="dai-btn next-btn cursor-pointer">Bước tiếp theo</a>
                </div>

            </div>

        </div>
    </div>
</div>

@push('scripts')

    @vite([
        'resources/frontend/js/alpinejs@3.x.x.min.js',
    ])

@endpush
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('calFee', () => ({
            gender: '',
            name: '',
            product: '{{ $defaultAl }}',
            showError: false,
            initAction(){
                let dataCus = JSON.parse(localStorage.getItem('dataCustomer'));
                this.name = dataCus.name ?? '';
                this.gender = this.getCookie('genderL') ?? '';
                // alert('trog alpine: '+this.gender);
            },
            nextStep(){
                if (this.gender !== '' && this.name !== ''){
                    localStorage.setItem('dataCustomer', JSON.stringify({gender: this.gender, name: this.name}));

                    this.setCookie('genderL', this.gender, 100);
                    // alert('trog alpine: '+this.gender);

                    if (this.product === 'ULP5' || this.product === 'ILP' || this.product === 'MTL101' || this.product === 'PLI' || this.product === 'PLG'){
                        window.location.href = "/lap-ke-hoach-bao-hiem?pro=" + this.product;
                    }
                    if (this.product === 'ADD3' || this.product === 'HCO' || this.product === 'HCO_3' || this.product === 'CI88_ADD_UL'){
                        window.location.href = "/lap-ke-hoach-bao-hiem-v2?pro=" + this.product;
                    }
                }
                else {
                    this.showError = true;
                }

            },
            setCookie(cname, cvalue, exdays) {
                this.delete_cookie(cname);
                const d = new Date();
                d.setTime(d.getTime() + (exdays*24*60*60*1000));
                let expires = "expires="+ d.toGMTString();
                document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/;";
            },
            getCookie(key) {
                var keyValue = document.cookie.match('(^|;) ?' + key + '=([^;]*)(;|$)');
                return keyValue ? keyValue[2] : null;
            },
            delete_cookie(name) {
                document.cookie = name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            }
    }))
    });
</script>
