@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')


@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/contact-us.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/webform/css/intlTelInput.min.css" />
<link rel="stylesheet" media="all" href="/dfvn/core/modules/layout_discovery/layouts/twocol/twocol.css" />
@endsection

@section('js')
<script src="/dfvn/modules/webform/js/intlTelInput.min.js"></script>
<script src="/dfvn/modules/webform/js/intlTelInput-jquery.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@vite(["resources/frontend/js/page/partials/contact-us-form.js"])
@endsection

@section('content')

<div class="contact-us-page">
    @include('layouts/common/who-we-are/dfvn-banner')
    <div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
        <div id="main" class="layout-main clearfix">
            <main id="content" class="column main-content" role="main">
                <section class="contact">
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div class="layout layout--twocol">
                                <div class="layout__region layout__region--top">
                                    <div class="block-region-top">
                                        @include('layouts/common/who-we-are/dfvn-breadcrumb')
                                    </div>
                                </div>
                                <div class="layout__region layout__region--first">
                                    <div class="block-region-first">
                                        <div class="info-left">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="title title-info">
                                                        <h3>{!! __('contact-us.company_title') !!}</h3>
                                                    </div>
                                                    <div class="contact-info">
                                                        <div class="item">{{--<img alt="icon" src="/dfvn/themes/dfvn/images/icon-call.png">--}}
                                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M18.5 9C18.5 8.4 18.03 7.48 17.33 6.73C16.69 6.04 15.84 5.5 15 5.5" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M22 9C22 5.13 18.87 2 15 2" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M21.97 18.33C21.97 18.69 21.89 19.06 21.72 19.42C21.55 19.78 21.33 20.12 21.04 20.44C20.55 20.98 20.01 21.37 19.4 21.62C18.8 21.87 18.15 22 17.45 22C16.43 22 15.34 21.76 14.19 21.27C13.04 20.78 11.89 20.12 10.75 19.29C9.6 18.45 8.51 17.52 7.47 16.49C6.44 15.45 5.51 14.36 4.68 13.22C3.86 12.08 3.2 10.94 2.72 9.81C2.24 8.67 2 7.58 2 6.54C2 5.86 2.12 5.21 2.36 4.61C2.6 4 2.98 3.44 3.51 2.94C4.15 2.31 4.85 2 5.59 2C5.87 2 6.15 2.06 6.4 2.18C6.66 2.3 6.89 2.48 7.07 2.74L9.39 6.01C9.57 6.26 9.7 6.49 9.79 6.71C9.88 6.92 9.93 7.13 9.93 7.32C9.93 7.56 9.86 7.8 9.72 8.03C9.59 8.26 9.4 8.5 9.16 8.74L8.4 9.53C8.29 9.64 8.24 9.77 8.24 9.93C8.24 10.01 8.25 10.08 8.27 10.16C8.3 10.24 8.33 10.3 8.35 10.36C8.53 10.69 8.84 11.12 9.28 11.64C9.73 12.16 10.21 12.69 10.73 13.22C11.27 13.75 11.79 14.24 12.32 14.69C12.84 15.13 13.27 15.43 13.61 15.61C13.66 15.63 13.72 15.66 13.79 15.69C13.87 15.72 13.95 15.73 14.04 15.73C14.21 15.73 14.34 15.67 14.45 15.56L15.21 14.81C15.46 14.56 15.7 14.37 15.93 14.25C16.16 14.11 16.39 14.04 16.64 14.04C16.83 14.04 17.03 14.08 17.25 14.17C17.47 14.26 17.7 14.39 17.95 14.56L21.26 16.91C21.52 17.09 21.7 17.3 21.81 17.55C21.91 17.8 21.97 18.05 21.97 18.33Z" stroke="#2F3340" stroke-width="1.5" stroke-miterlimit="10"/>
                                                            </svg>
                                                            <ul class="list-item">
                                                                <li class="title-bold">{{ __('contact-us.hotline') }}</li>
                                                                <li><a href="#">(</a>+84) 983 070 481</li>
                                                            </ul>
                                                        </div>
                                                        <div class="item">{{--<img alt="icon" src="/dfvn/themes/dfvn/images/icon-clock.png">--}}
                                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M15.7099 15.18L12.6099 13.33C12.0699 13.01 11.6299 12.24 11.6299 11.61V7.51001" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M22 12C22 17.52 17.52 22 12 22C6.48 22 2 17.52 2 12C2 6.48 6.48 2 12 2C17.52 2 22 6.48 22 12Z" stroke="#2F3340" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                            </svg>
                                                            <ul class="list-item">
                                                                <li class="title-bold">{{ __('contact-us.working_hours') }}</li>
                                                                <li>{{ __('contact-us.working_days') }}</li>
                                                            </ul>
                                                        </div>
                                                        <div class="item">{{--<img alt="icon" src="/dfvn/themes/dfvn/images/icon-map.png">--}}
                                                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M11.9999 13.43C13.723 13.43 15.1199 12.0331 15.1199 10.31C15.1199 8.58687 13.723 7.19 11.9999 7.19C10.2768 7.19 8.87988 8.58687 8.87988 10.31C8.87988 12.0331 10.2768 13.43 11.9999 13.43Z" stroke="#1746FF" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                                <path d="M3.61995 8.49C5.58995 -0.169998 18.42 -0.159997 20.38 8.5C21.53 13.58 18.37 17.88 15.6 20.54C13.59 22.48 10.41 22.48 8.38995 20.54C5.62995 17.88 2.46995 13.57 3.61995 8.49Z" stroke="#2F3340" stroke-width="1.5"/>
                                                            </svg>
                                                            <ul class="list-item">
                                                                <li class="title-bold">{{ __('contact-us.main_office') }}</li>
                                                                <li>{{ __('contact-us.address') }}</li>
                                                                <li>{{ __('contact-us.city') }}</li>
                                                                <li>{!! __('contact-us.phone') !!}</li>
                                                                <li>{!! __('contact-us.fax') !!}</li>
                                                                <li>{!! __('contact-us.email') !!}</li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="layout__region layout__region--second">
                                    <div class="block-region-second">
                                        <div class="webform">
                                            <h3>{{ __('contact-us.form_title') }}</h3>
                                            <a id="webform-submission-contact-us-form-ajax-content" tabindex="-1" aria-hidden="true"></a>
                                            <div id="webform-submission-contact-us-form-ajax" class="webform-ajax-form-wrapper" data-effect="fade" data-progress-type="throbber">
                                                <div class="info-right support-form">
                                                    <label id="form-error" class="error" style ="display: none;"></label>
                                                    <form id="formSupport" action="/who-we-are/contact-us" method="POST" >
                                                        @csrf
                                                        <input type="hidden" name="current_url" value="{{ request()->getSchemeAndHttpHost() . request()->getRequestUri() }}">
                                                        <div class="js-form-item form-item js-form-type-textfield form-item-name js-form-item-name form-no-label">
                                                            <input type="text" id="edit-name" name="full_name" size="60" maxlength="255" placeholder="{{ __('contact-us.form_name_placeholder') }}" class="form-text @error('full_name') is-invalid @enderror">
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-tel form-item-phone js-form-item-phone form-no-label">
                                                            <input  id="edit-phone" name="phone" class="js-webform-telephone-international webform-webform-telephone-international form-tel @error('phone') is-invalid @enderror" data-webform-telephone-international-initial-country="VN" type="tel" size="30" maxlength="128" placeholder="{{ __('contact-us.form_phone_placeholder') }}" autocomplete="off">
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-email form-item-email js-form-item-email form-no-label">
                                                            <input type="email" id="edit-email" name="email" size="60" maxlength="254" placeholder="{{ __('contact-us.form_email_placeholder') }}" class="form-email @error('email') is-invalid @enderror" >
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-textfield form-item-topic js-form-item-topic form-no-label">
                                                            <input type="text" id="edit-topic" name="title" size="60" maxlength="255" placeholder="{{ __('contact-us.form_topic_placeholder') }}" class="form-text @error('title') is-invalid @enderror">
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-textarea form-item-question js-form-item-question form-no-label">
                                                            <textarea id="edit-question" name="content" rows="5" cols="60" maxlength="200" placeholder="{{ __('contact-us.form_question_placeholder') }}" class="form-textarea @error('content') is-invalid @enderror"></textarea>
                                                        </div>
                                                        <div class="captcha">
                                                            <div class="g-recaptcha" id="feedback-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY')  }}"></div>
                                                        </div>
                                                        <input class="webform-button--submit button button--primary js-form-submit form-submit" type="submit" id="edit-submit" name="op" value="{{ __('contact-us.form_submit_button') }}">
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="layout__region layout__region--bottom">
                                    <div class="block-region-bottom">
                                        <div class="info-map">
                                            <div class="content">
                                                <div> <iframe width="100%" height="440" frameborder="0" style="border:0" src="https://maps.google.com/maps?hl=en&amp;q=DAI-ICHI+LIFE+VI%E1%BB%86T+NAM%2C+Nguy%E1%BB%85n+V%C4%83n+Tr%E1%BB%97i%2C+Ph%C3%BA+Nhu%E1%BA%ADn%2C+Ho+Chi+Minh+City&amp;t=m&amp;z=14&amp;output=embed"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="modalSendContactSuccess" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
    </div>
</div>
@endsection
