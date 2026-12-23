@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/contact-us.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/webform/css/intlTelInput.min.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/investment-consulting.css" />
@endsection

@section('js')
<script src="/dfvn/modules/webform/js/intlTelInput.min.js"></script>
<script src="/dfvn/modules/webform/js/intlTelInput-jquery.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@vite(["resources/frontend/js/page/partials/contact-us-form.js"])
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="investment-consulting">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/investor-relations/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-contentd52af1be-3dd8-4e74-9a1a-b2cb11beeaee">
                                            <div class="tittle title-form">
                                                <div class="content-basic">
                                                    <div>
                                                        <h3>{{ __('investment-consulting.account_opening_title') }}</h3>
                                                        <p>{!! __('investment-consulting.account_opening_description') !!}</p>
                                                        <p>{!! __('investment-consulting.account_opening_contact') !!}</p>
                                                        <div id="gtx-trans" style="position: absolute; left: 440px; top: 18.9219px;">
                                                            <div class="gtx-trans-icon">&nbsp;</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="webform">
                                            <a id="webform-submission-investment-consulting-form-ajax-content" tabindex="-1" aria-hidden="true"></a>
                                            <div id="webform-submission-investment-consulting-form-ajax" class="webform-ajax-form-wrapper" data-effect="fade" data-progress-type="throbber">
                                                <div class="consulting">
                                                    <label id="form-error" class="error" style ="display: none;"></label>
                                                    <form id="formSupport" action="/investor-relations/investment-consulting" method="post">
                                                        @csrf
                                                        <input type="hidden" name="current_url" value="{{ request()->getSchemeAndHttpHost() . request()->getRequestUri() }}">
                                                        <div class="js-form-item form-item js-form-type-textfield form-item-name js-form-item-name form-no-label">
                                                            <input data-drupal-selector="edit-name" type="text" id="edit-name" name="full_name" value="" size="60" maxlength="255" placeholder="{{ __('investment-consulting.name_placeholder') }}" class="form-text @error('full_name') is-invalid @enderror" aria-required="true">
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-tel form-item-phone js-form-item-phone form-no-label">
                                                            <input class="form-tel @error('phone') is-invalid @enderror" data-webform-telephone-international-initial-country="VN" data-drupal-selector="edit-phone" type="tel" id="edit-phone" name="phone" value="" size="30" maxlength="128" placeholder="{{ __('investment-consulting.phone_placeholder') }}" aria-required="true" autocomplete="off">
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-email form-item-email js-form-item-email form-no-label">
                                                            <input data-drupal-selector="edit-email" type="email" id="edit-email" name="email" value="" size="60" maxlength="254" placeholder="{{ __('investment-consulting.email_placeholder') }}" class="form-email @error('email') is-invalid @enderror" aria-required="true">
                                                        </div>
                                                        <div class="webform-element-help-container--element webform-element-help-container--element-after js-form-item form-item js-form-type-select form-item-contact-time js-form-item-contact-time form-no-label">
                                                            <select data-webform-required-error="Contact Time" data-drupal-selector="edit-contact-time" id="edit-contact-time" name="contact_time" class="form-select @error('title') is-invalid @enderror" aria-required="true">
                                                                <option value="" selected="selected">{{ __('investment-consulting.select_option') }}</option>
                                                                <option value="8h">8h</option>
                                                                <option value="9h">9h</option>
                                                                <option value="10h">10h</option>
                                                                <option value="11h">11h</option>
                                                                <option value="12h">12h</option>
                                                                <option value="13h">13h</option>
                                                                <option value="14h">14h</option>
                                                                <option value="15h">15h</option>
                                                                <option value="16h">16h</option>
                                                                <option value="17h">17h</option>
                                                            </select>
                                                            <!--<span class="field-suffix"><span class="webform-element-help" role="tooltip" tabindex="0" data-webform-help="<div class=&quot;webform-element-help--title&quot;>Contact Time</div><div class=&quot;webform-element-help--content&quot;>Thời gian liên lạc</div>"><span aria-hidden="true">?</span></span></span>-->
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-textarea form-item-message js-form-item-message form-no-label">
                                                            <textarea data-drupal-selector="edit-message" id="edit-message" name="content" rows="5" cols="60" maxlength="197" placeholder="{{ __('investment-consulting.message_placeholder') }}" class="form-textarea @error('content') is-invalid @enderror" aria-required="true"></textarea>
                                                        </div>
                                                        <div class="captcha">
                                                            <div class="g-recaptcha" id="feedback-recaptcha" data-sitekey="{{ env('GOOGLE_RECAPTCHA_KEY') }}"></div>
                                                        </div>
                                                        <input class="webform-button--submit button button--primary js-form-submit form-submit" data-drupal-selector="edit-submit" data-disable-refocus="true" type="submit" id="edit-submit" name="op" value="{{ __('investment-consulting.submit_button') }}">
                                                    </form>
                                                </div>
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
    <div class="modal fade" id="modalSendContactSuccess" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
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
@endsection
