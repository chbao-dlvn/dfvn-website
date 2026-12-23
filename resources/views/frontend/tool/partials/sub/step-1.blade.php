@php
$dataOption = [
   300000000 => '300.000.000 đồng',
   500000000 => '500.000.000 đồng',
   1000000000 => '1.000.000.000 đồng',
   1500000000 => '1.500.000.000 đồng',
   2000000000 => '2.000.000.000 đồng'
];

if(request()->query('pro') === 'HCO'){
    $dataOption = [
       300000000 => 'Phổ thông 300.000.000 đồng',
       600000000 => 'Đặc biệt 600.000.000 đồng',
       1000000000 => 'Cao cấp 1.000.000.000 đồng'
    ];
}
if(request()->query('pro') === 'HCO_3'){
    $dataOption = [
       150000000 => 'Cơ bản 150.000.000 đồng',
       300000000 => 'Phổ thông 300.000.000 đồng',
       600000000 => 'Đặc biệt 600.000.000 đồng',
       1000000000 => 'Cao cấp 1.000.000.000 đồng',
       2000000000 => 'Thịnh vượng 2.000.000.000 đồng',
    ];
}
@endphp
<style>
    .flatpickr-calendar.open {
        top: 450px!important;
    }
</style>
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
                            <div class="col-6 px-0 px-md-2 pe-1 my-2">
                                <div class="input-container" :class="name !== '' ? 'active':''">
                                    <label for="name" class="label">Họ tên *</label>
                                    <input role="presentation" autocomplete="off" type="text" name="name" x-model="name" class="form-control input-custom " id="name" placeholder="Họ tên *"/>
                                    <label x-show="(showError && name === '')" id="name-error" class="error" for="name">Thông tin bắt buộc</label>
                                </div>
                            </div>
                            <div class="col-6 px-0 px-md-2 ps-1 my-2">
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
                            <div class="col-12 col-md-6 px-2 my-2">
                                <div class="position-relative box-input-date input-container" :class="birthday !== '' ? 'active':''">
                                    <label for="birthday" class="label">Ngày sinh *</label>
                                    <input placeholder="DD/MM/YYYY" id="birthday" maxlength="10" x-model="birthday" class="form-control sub input-custom datetime-picker-cus flatpickr flatpickr-input" name="birthday" type="text">
                                    @include('frontend.partials.svg.arrow-down')
                                </div>
                                <label x-show="(showError && birthday === '')" id="birthday-error" class="error" for="birthday">Thông tin bắt buộc</label>
                            </div>
                            <div class="col-12 col-md-6  px-2 my-2">
                                <div class="custom-select sub">
                                     @include('layouts.common.custom-select-option-alpine', [
                                           'label' => request()->query('pro') === 'HCO'?'Chương trình *' : 'Số tiền bảo hiểm *',
                                           'name' => 'income',
                                           'data' => $dataOption
                                     ])
                                    <label x-show="(showError && income === '')" id="income-error" class="error" for="income">Thông tin bắt buộc</label>
                                </div>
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
                        <button type="button" class="btn-prev" x-on:click="window.location.href=document.referrer">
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
                        <button x-show="currentSub !== '' " type="button" x-on:click="submitFormStep1(); scrollTo(80)" class="btn-next">Bước tiếp theo</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

</section>
