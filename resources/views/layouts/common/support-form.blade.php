
{{-- NOTE : Import bootstrap form in the view using this form--}}
{{--@import "bootstrap/scss/forms";--}}
@push('styles')
    @vite([
       'resources/frontend/sass/page/partials/_support-form.scss',
   ])
@endpush

<div class="container support-form">
    <div class="row justify-content-between">
        <div class="col-12 col-md-6">
            <h2 class="support-form__title m-0">{!! getSettingEdit('support_title') !!}</h2>
            <p class="support-form__subtitle m-0">{!! getSettingEdit('support_description') !!}</p>
            @if(!isset($call) || (isset($call) && $call))
                <a class="support-form__phone-block d-flex flex-row justify-content-between align-items-center" href="tel:{!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}">
                    <div class="d-flex flex-row justify-content-start align-items-center">
                        <div class="support-form__phone-block__icon d-flex flex-column h-100 align-items-center justify-content-center">
                            @include('frontend.partials.svg.support-form.red-phone')
                        </div>
                        <div class="support-form__phone-block__number">{!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}</div>
                    </div>
                    <div class="support-form__phone-block__arrow d-flex flex-column h-100 align-items-center justify-content-center">
                        @include('frontend.partials.svg.right-arrow')
                    </div>
                </a>
                <div class="d-flex flex-row support-form__body-text">
                    @include('frontend.partials.svg.support-form.mail')
                    <p class="m-0"><a href="mailto:{!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}">{!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}</a></p>
                </div>
            @endif
            <div class="d-flex flex-row col-12 col-lg-9 col-xl-8 support-form__body-text office-address">
                @include('frontend.partials.svg.support-form.location')
                <p class="m-0">{!! getSetting('global_address',['value' => 'Tòa nhà Daiichi Life, 149-151 Nguyễn Văn Trỗi, Phường 11,<br class="d-none d-md-block d-lg-none"> Quận Phú Nhuận, TP Hồ Chí Minh']) !!}</p>
            </div>
            <div class="support-form__body-text working-time">
                <p class="mb-2"><b>{!! getSettingEdit('support_time') !!}</b></p>
                <ul class="p-0">
                    {!! getSettingEdit('support_time_detail') !!}
                </ul>
            </div>
        </div>
        <div class="col-12 col-md-6 d-flex flex-row justify-content-center justify-content-lg-end ">
            <form class="support-form__input flex-grow-1" id="formSupport" method="post" action="{{route('frontend.contact', ['contact' => Lang::get('routes.contact')])}}">
                @csrf
                @if(isset($product) && $product == 1)
                    <input type="hidden" id="product" name="product" value="1">
                    <input type="hidden" id="product_name" name="product_name" value="{{$product_name}}">
                @endif

                @if(isset($i_am) && $i_am)
                    <div class="swap-iam">
                        <div class="select-cus">
                            <p>Tôi</p>
                            @include('layouts.common.custom-select-option', [
                                'name' => 'dang_la',
                                'data' =>  config('global.iam')
                            ])
                        </div>

                        <p>khách hàng của <b>Daiichi Life Việt Nam.</b></p>
                    </div>
                @endif

                <div class="mb-3 mb-lg-4 input-container">
                    <label for="name" class="label">Nhập họ và tên của bạn *</label>
                    <input type="text" id="name" name="full_name" class="form-control input-custom" placeholder="Nhập họ và tên của bạn *">
                    <input type="hidden" name="current_url" class="form-control input-custom" value="{{ url()->full() }}" placeholder="current url">

                </div>
                <div class="mb-3 mb-lg-4 input-container">
                    <label for="phone" class="label">Số điện thoại *</label>
                    <input type="tel" name="phone" class="form-control input-custom" id="phone" placeholder="Số điện thoại *">
                </div>
                <div class="mb-3 mb-lg-4 input-container">
                    <label for="mail" class="label">E-mail</label>
                    <input type="email" class="form-control input-custom" name="email" id="mail" placeholder="E-mail">
                </div>
                <div class="mb-0 mb-lg-1">
                    <div class="custom-select">
                        @include('layouts.common.custom-select-option', [
                            'label' => 'Tỉnh/Thành phố *',
                            'name' => 'address',
                            'data' => getProvince(getCurrentLangId())
                        ])
                    </div>
                </div>
                <div class=" input-container mb-3">
                    <label for="desc" class="label">Nhu cầu liên hệ</label>
                    <textarea class="form-control input-custom" name="content" id="desc" rows="3" placeholder="Nhu cầu liên hệ"></textarea>
                </div>
                @include('layouts.common.enhance',['data'=>['type'=> 'html']])

                <div class="input-container mt-3 d-flex justify-content-center">
                    <div class="g-recaptcha" id="feedback-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY')  }}"></div>
                </div>

                <div class="d-flex flex-row justify-content-center justify-content-lg-start">
                    <input type="submit" value="Gửi yêu cầu" class="standard-outline-btn rounded-pill">
                </div>

            </form>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalSendContactSuccess" data-bs-backdrop="static" data-bs-keyboard="false"
     tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div id="box-loading" class="modal-content radius-24 w-auto m-auto">
            <div class="modal-body position-relative text-center bg-color-3 p-3">
                <lord-icon
                    src="/vendor/lordicon/wired-outline-331-loader-2.json"
                    trigger="loop"
                    colors="primary:#de181f ,secondary:#121331"
                    style="width:65px;height:65px">
                </lord-icon>
            </div>
        </div>

        <div id="box-result" class="modal-content radius-24">
            <div class="modal-body position-relative text-center bg-color-3">
                <button type="button" class="d-none btn-close position-absolute bg-transparent border-0 svg-secondary-stroke" data-bs-dismiss="modal" aria-label="Close">@include('frontend/partials/svg/close')</button>

                <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid img-success mt-3"
                     src="{{ Vite::asset('resources/frontend/images/common/contact.png') }}"/>
                <p class="title-popup mt-3">Thông tin được gửi<br>thành công !</p>
                <p class="desc-popup">Cảm ơn Quý khách đã gửi yêu cầu liên hệ!</p>
                <button type="button"  data-bs-dismiss="modal" aria-label="Close" class="btn-link border-0">Đóng</button>
            </div>
        </div>
    </div>
</div>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@push('scripts')
    @vite([
        "resources/frontend/js/page/partials/_support-form.js"

    ])
@endpush
