@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<!-- Sure -->
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/investment-consulting.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/careers.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/faq.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/dropbutton.component.css" />
<link rel="stylesheet" media="all" href="/dfvn/core/assets/vendor/jquery.ui/themes/base/theme.css" />
<link rel="stylesheet" media="all" href="/dfvn/core/assets/vendor/jquery.ui/themes/base/accordion.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/main.css" />
@endsection
@section('js')
<script src="/dfvn/core/assets/vendor/jquery/jquery.min.js?v=3.4.1"></script>
<script>
    $(document).ready(function() {
        $('.views-field-field-faq-questions- .field-content').click(function() {
            const $accordionHeader = $(this).closest('.ui-accordion-header');
            const $accordionContent = $accordionHeader.next('.ui-accordion-content');
            const $icon = $accordionHeader.find('.ui-accordion-header-icon');

            // Toggle accordion content display
            $accordionContent.stop(true, true).slideToggle(200);

            // Toggle icon
            if ($icon.hasClass('ui-icon-plus')) {
                $icon.removeClass('ui-icon-plus').addClass('ui-icon-minusthick');
            } else {
                $icon.removeClass('ui-icon-minusthick').addClass('ui-icon-plus');
            }
        });
    });
</script>
@endsection
@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div class="faq">
                    <div>
                        <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                            <div class="content">
                                <div class="layout layout--onecol">
                                    <div class="layout__region layout__region--content">
                                        <div class="content">
                                            <div class="block-region-content">
                                                @include('layouts/common/investor-relations/dfvn-breadcrumb')
                                                <div class="block block-block-content block-block-content53802570-289f-4858-a1b9-9bfb1620dfce">
                                                    <div class="content">
                                                        <div class="content-basic">
                                                            <div>
                                                                <h2>{{ __('frequent-asked-questions.title') }}</h2>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="views-element-container block block-views block-views-blockfaq-about-dfvn-block-1">
                                                    <h2>{{ __('frequent-asked-questions.section_title_about_dfvn') }}</h2>
                                                    <div class="content">
                                                        <div class="js-view-dom-id-df45282b9573ea54a0bc2d140cc6e705805dd794cfc47baa71a8b7528ef44379 ui-accordion ui-widget ui-helper-reset" role="tablist">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="views-element-container block block-views block-views-blockfaq-investment-solutions-block-1">
                                                    <h2>{{ __('frequent-asked-questions.investment_solution') }}</h2>
                                                    <div class="content">
                                                        <div class="js-view-dom-id-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion ui-widget ui-helper-reset" role="tablist">
                                                            <div class="views-row">
                                                                <div class="views-row">
                                                                    <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-1" aria-controls="ui-id-2" aria-selected="false" aria-expanded="false" tabindex="0">
                                                                        <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                        <div class="field-content">
                                                                            <p>{{ __('frequent-asked-questions.question_1') }}</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-2" aria-labelledby="ui-id-1" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                        <div class="views-field views-field-field-faq-answer">
                                                                            <div class="field-content">
                                                                                <p style="margin-top:8px; margin-bottom:8px; text-align:justify">&nbsp;&nbsp;»&nbsp;<span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Roboto,sans-serif"><b><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto"><span style="color:#0070c0">{{ __('frequent-asked-questions.answer_1_part_1') }}</span></span></span></span></b></span></span></span></p>
                                                                                <p style="margin-top:8px; margin-bottom:8px; text-align:justify"><span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Roboto,sans-serif"><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto">{{ __('frequent-asked-questions.answer_1_part_2') }}</span></span></span></span></span></span></p>
                                                                                <p style="margin-top:8px; margin-bottom:8px; text-align:justify">&nbsp;&nbsp;»&nbsp;<span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Roboto,sans-serif"><b><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto"><span style="color:#0070c0">{{ __('frequent-asked-questions.answer_1_part_3') }}</span></span></span></span></b></span></span></span></p>
                                                                                <p><span style="font-size:12.0pt"><span style="line-height:115%"><span style="font-family:Roboto">{{ __('frequent-asked-questions.answer_1_part_4') }}</span></span></span></p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="views-row">
                                                                    <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-3" aria-controls="ui-id-4" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                        <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                        <div class="field-content">
                                                                            <p>{{ __('frequent-asked-questions.question_2') }}</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-4" aria-labelledby="ui-id-3" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                        <div class="views-field views-field-field-faq-answer">
                                                                            <div class="field-content">
                                                                                <table class="MsoTableGrid" style="width: auto; margin-left: 31px; border-collapse: collapse; border: 1pt dashed rgb(0, 176, 240);" width="630">
                                                                                    <tbody>
                                                                                        <tr>
                                                                                            <td style="border-bottom:dashed #00b0f0 1.0pt; width:256.5pt; border-top:dashed #00b0f0 1.0pt; border-left:none; border-right:none; padding:0in 5.4pt 0in 5.4pt" valign="top" width="342">
                                                                                                <ul>
                                                                                                    <li style="margin-top:4px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Calibri,sans-serif"><b><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto"><span style="color:#0070c0">{{ __('frequent-asked-questions.service_issue_fee') }}</span></span></span></span></b></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                                <ul>
                                                                                                    <li class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif"><span style="font-family:Roboto">{{ __('frequent-asked-questions.issue_fee_detail') }}</span></span></span></span></span>
                                                                                                    </li>
                                                                                                    <li class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif">{!! __('frequent-asked-questions.sip_fee') !!}</span></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </td>
                                                                                            <td style="border-bottom:dashed #00b0f0 1.0pt; width:3.0in; border-top:dashed #00b0f0 1.0pt; border-left:none; border-right:none; padding:0in 5.4pt 0in 5.4pt" valign="top" width="288">
                                                                                                <ul>
                                                                                                    <li style="margin-top:4px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Calibri,sans-serif"><b><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto"><span style="color:#0070c0">{{ __('frequent-asked-questions.service_conversion_fee') }}</span></span></span></span></b></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                                <ul>
                                                                                                    <li class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif"><span style="font-family:Roboto">{{ __('frequent-asked-questions.conversion_fee_detail') }}</span></span></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td rowspan="2" style="border:none; border-bottom:dashed #00b0f0 1.0pt; width:256.5pt; padding:0in 5.4pt 0in 5.4pt" valign="top" width="342">
                                                                                                <ul>
                                                                                                    <li style="margin-top:4px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Calibri,sans-serif"><b><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto"><span style="color:#0070c0">{{ __('frequent-asked-questions.service_redemption_fee') }}</span></span></span></span></b></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                                <ul>
                                                                                                    <li class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif"><span style="font-family:Roboto">{{ __('frequent-asked-questions.redemption_fee_detail') }}</span></span></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                                <p class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; margin-left:17px; text-align:justify; text-indent:0in">
                                                                                                    <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif"><span style="font-family:Roboto">{{ __('frequent-asked-questions.dfvn_caf_redemption') }}</span></span></span></span></span>
                                                                                                </p>
                                                                                                <p class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; margin-left:17px; text-align:justify; text-indent:0in">
                                                                                                    <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif"><span style="font-family:Roboto">{{ __('frequent-asked-questions.dfvn_caf_redemption_fee') }}</span></span></span></span></span>
                                                                                                </p>
                                                                                            </td>
                                                                                            <td style="border:none; border-bottom:dashed #00b0f0 1.0pt; width:3.0in; padding:0in 5.4pt 0in 5.4pt" valign="top" width="288">
                                                                                                <ul>
                                                                                                    <li style="margin-top:4px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Calibri,sans-serif"><b><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto"><span style="color:#0070c0">{{ __('frequent-asked-questions.service_transfer_fee') }}</span></span></span></span></b></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                                <ul>
                                                                                                    <li class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif"><span style="font-family:Roboto">{{ __('frequent-asked-questions.transfer_fee_detail') }}</span></span></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </td>
                                                                                        </tr>
                                                                                        <tr>
                                                                                            <td style="border:none; border-bottom:dashed #00b0f0 1.0pt; width:3.0in; padding:0in 5.4pt 0in 5.4pt" valign="top" width="288">
                                                                                                <ul>
                                                                                                    <li style="margin-top:4px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:11pt"><span style="line-height:110%"><span style="font-family:Calibri,sans-serif"><b><span style="font-size:12.0pt"><span style="line-height:110%"><span style="font-family:Roboto"><span style="color:#0070c0">{{ __('frequent-asked-questions.other_service_fees') }}</span></span></span></span></b></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                                <ul>
                                                                                                    <li class="MsoBodyText" style="margin-top:4px; margin-right:6px; margin-bottom:4px; text-align:justify">
                                                                                                        <span style="font-size:12pt"><span style="line-height:110%"><span style="tab-stops:74.6pt"><span style="font-family:Arial,sans-serif"><span style="font-family:Roboto">{{ __('frequent-asked-questions.other_service_fees_detail') }}</span></span></span></span></span>
                                                                                                    </li>
                                                                                                </ul>
                                                                                            </td>
                                                                                        </tr>
                                                                                    </tbody>
                                                                                </table>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="views-row">
                                                                    <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-5" aria-controls="ui-id-6" aria-selected="false" aria-expanded="false" tabindex="-1"><span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                        <div class="field-content">
                                                                            <p>{{ __('frequent-asked-questions.question_3') }}</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-6" aria-labelledby="ui-id-5" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                        <div class="views-field views-field-field-faq-answer_3">
                                                                            <div class="field-content">
                                                                                <p>{{ __('frequent-asked-questions.answer_3_1') }}</p>
                                                                                <p>{{ __('frequent-asked-questions.answer_3_2') }}</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="views-row">
                                                                    <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-7" aria-controls="ui-id-8" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                        <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                        <div class="field-content">
                                                                            <p>{{ __('frequent-asked-questions.question_4') }}</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-8" aria-labelledby="ui-id-7" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                        <div class="views-field views-field-field-faq-answer">
                                                                            <div class="field-content">
                                                                                <p>{{ __('frequent-asked-questions.answer_4_1') }}</p>
                                                                                <p>&nbsp; &nbsp;{{ __('frequent-asked-questions.answer_4_2') }}</p>
                                                                                <p>&nbsp; &nbsp;{{ __('frequent-asked-questions.answer_4_3') }}</p>
                                                                                <p>&nbsp; &nbsp;{{ __('frequent-asked-questions.answer_4_4') }}</p>
                                                                                <p>&nbsp; &nbsp;{{ __('frequent-asked-questions.answer_4_5') }}</p>
                                                                                <p>&nbsp; &nbsp;{{ __('frequent-asked-questions.answer_4_6') }}</p>
                                                                                <p>&nbsp; &nbsp;{{ __('frequent-asked-questions.answer_4_7') }}</p>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="views-row">
                                                                    <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-7" aria-controls="ui-id-8" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                        <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                        <div class="field-content">
                                                                            <p>{{ __('frequent-asked-questions.question_5') }}</p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-8" aria-labelledby="ui-id-7" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                        <div class="views-field views-field-field-faq-answer">
                                                                            <div class="field-content">
                                                                                {!! __('frequent-asked-questions.answer_5') !!}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="views-row">
                                                                        <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-7" aria-controls="ui-id-8" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                            <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                            <div class="field-content">
                                                                                <p>{{ __('frequent-asked-questions.question_6') }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-8" aria-labelledby="ui-id-7" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                            <div class="views-field views-field-field-faq-answer">
                                                                                <div class="field-content">
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_6_1') }}</p>
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_6_2') }}</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="views-row">
                                                                        <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-f56a8a04486ef1b2f341246f90598842f6c949cb3312559b8e06e4b1ddbb1ca3 ui-accordion-header ui-corner-top ui-state-default ui-accordion-icons ui-accordion-header-collapsed ui-corner-all ui-state-hover" role="tab" id="ui-id-13" aria-controls="ui-id-14" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                            <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                            <div class="field-content">
                                                                                <p>{{ __('frequent-asked-questions.question_7') }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-14" aria-labelledby="ui-id-13" role="tabpanel" aria-hidden="true" style="height: 495.175px; display: none;">
                                                                            <div class="views-field views-field-field-faq-answer">
                                                                                <div class="field-content">
                                                                                    <img alt="faq" data-entity-type="file" data-entity-uuid="945b884d-1b55-4e26-b301-fcc7e50e74de" src="{{ __('frequent-asked-questions.answer_7') }}" class="align-center">
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="views-row">
                                                                        <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-15" aria-controls="ui-id-16" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                            <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                            <div class="field-content">
                                                                                <p>{{ __('frequent-asked-questions.question_8') }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-16" aria-labelledby="ui-id-15" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                            <div class="views-field views-field-field-faq-answer">
                                                                                <div class="field-content">
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_8_1') }}</p>
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_8_2') }}</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="views-row">
                                                                        <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-17" aria-controls="ui-id-18" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                            <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                            <div class="field-content">
                                                                                <p>{{ __('frequent-asked-questions.question_9') }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-18" aria-labelledby="ui-id-17" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                            <div class="views-field views-field-field-faq-answer">
                                                                                <div class="field-content">
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_9_1') }}</p>
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_9_2') }}</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="views-row">
                                                                        <div class="views-field views-field-field-faq-questions- views-accordion-header js-views-accordion-header-d0c6b3384a86b058ef70fefe1624d93deefdcc7c153c555b21be3cbd9d1b97ce ui-accordion-header ui-corner-top ui-accordion-header-collapsed ui-corner-all ui-state-default ui-accordion-icons" role="tab" id="ui-id-19" aria-controls="ui-id-20" aria-selected="false" aria-expanded="false" tabindex="-1">
                                                                            <span class="ui-accordion-header-icon ui-icon ui-icon-plus"></span>
                                                                            <div class="field-content">
                                                                                <p>{{ __('frequent-asked-questions.question_10') }}</p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ui-accordion-content ui-corner-bottom ui-helper-reset ui-widget-content" id="ui-id-20" aria-labelledby="ui-id-19" role="tabpanel" aria-hidden="true" style="display: none; height: 496px;">
                                                                            <div class="views-field views-field-field-faq-answer">
                                                                                <div class="field-content">
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_10_1') }}</p>
                                                                                    <p>&nbsp; &nbsp;»&nbsp;{{ __('frequent-asked-questions.answer_10_2') }}</p>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="views-element-container block block-views block-views-blockfaq-learning-to-invest-block-1" style="margin-top: 32px !important">
                                                        <h2>{{ __('frequent-asked-questions.title_investment_knowledge') }}</h2>
                                                        <div class="content">
                                                            <div class="js-view-dom-id-ee10e3ddb258ae91dc36e6f44ce0b484bf1b4fd59e1405cbd0737f9906703dd2 ui-accordion ui-widget ui-helper-reset" role="tablist">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="views-element-container block block-views block-views-blockfaq-investor-relations-block-1">
                                                        <h2>{{ __('frequent-asked-questions.title_investor_relationship') }}</h2>
                                                        <div class="content">
                                                            <div class="js-view-dom-id-383bf82c91e5e13fa9157cc40eeb3849e162cc389fee8c7b9181ab4199ef67f4 ui-accordion ui-widget ui-helper-reset" role="tablist">
                                                            </div>
                                                        </div>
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
</div>
@endsection
