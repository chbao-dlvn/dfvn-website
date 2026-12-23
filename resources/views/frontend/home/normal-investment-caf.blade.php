@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
@endsection

@section('js')
@endsection

@section('content')
<div class="banner-caf-performance">
    <div class="banner banner-performance">
        <div class="long-banner">
            <div> <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-08/bannermanage.png?itok=OnUClDLD" width="1920" height="897" alt="DFVN CAPITAL APPRECIATION FUND" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('normal-investment-caf.heading_title') }}</h1>
            </div>
        </div>
    </div>
</div>
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                            <div class="group-header">
                                <div class="block-region-header">
                                    <div class="block block-system block-system-breadcrumb-block">
                                        <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                                            <ol class="breadcrumb">
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}">{{ __('normal-investment-caf.breadcrumb_home') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('normal-investment-caf.breadcrumb_investment_solutions') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('normal-investment-caf.breadcrumb_fund_management') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('normal-investment-caf.breadcrumb_dfvn_caf') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment">{{ __('normal-investment-caf.breadcrumb_investor_guide') }}</a>
                                                </li>
                                            </ol>
                                        </nav>
                                    </div>
                                </div>
                            </div>
                            <div class="group-left memberfund">
                                <div class="block-region-left">
                                    <nav role="navigation" aria-labelledby="-menu" class="block block-menu navigation menu--fund-management">
                                        <div class="fundmanagement">
                                            <ul class="clearfix">
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview" title="{{ __('normal-investment-caf.title_overview') }}">
                                                        {{ __('normal-investment-caf.menu_item_overview') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-performance" title="{{ __('normal-investment-caf.title_performance') }}">
                                                        {{ __('normal-investment-caf.menu_item_performance') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('normal-investment-caf.menu_item_guide') }}">
                                                        {{ __('normal-investment-caf.menu_item_guide') }}
                                                    </a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/normal-investment" title="{{ __('normal-investment-caf.title_normal_investment') }}" class="is-active">
                                                                {{ __('normal-investment-caf.menu_item_normal_investment') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/investor-guide/trading-guide">
                                                                {{ __('normal-investment-caf.menu_item_trading_guide') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/sip-scheme" title="{{ __('normal-investment-caf.title_sip_scheme') }}">
                                                        {{ __('normal-investment-caf.menu_item_sip_scheme') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-documents" title="{{ __('normal-investment-caf.title_documents') }}">
                                                        {{ __('normal-investment-caf.menu_item_documents') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/fund-reports" title="{{ __('normal-investment-caf.title_reports') }}">
                                                        {{ __('normal-investment-caf.menu_item_reports') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-contentc0723adb-1042-43ea-9055-fe0ad42400af">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3>{{ __('normal-investment-caf.title') }}</h3>
                                                    </div>
                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="background:white"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><b><span style="font-size:12.0pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#8a7864">Hồ sơ mở tài khoản giao dịch CCQ</span></span></span></b></span></span></span></span></p>
                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="background:white"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:12.0pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">Nhà đầu tư cần chuẩn bị các chứng từ cần thiết để làm thủ tục mở tài khoản giao dịch CCQ như sau:</span></span></span></span></span></span></span></p>
                                                    <table class="Table">
                                                        <tbody>
                                                            <tr>
                                                                <td style="border:inset 1.0pt; background:white; width:262.5pt; padding:1.2pt .1in 1.2pt .1in" width="350">
                                                                    <p align="center" style="margin-bottom:13px; text-align:center"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif">&nbsp;<b><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#8a7864">CÁ NHÂN TRONG NƯỚC</span></span></span></b></span></span></span></p>
                                                                </td>
                                                                <td style="border:inset 1.0pt; background:white; width:250.5pt; border-left:none; padding:1.2pt .1in 1.2pt .1in" width="334">
                                                                    <p align="center" style="margin-bottom:13px; text-align:center"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><b><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#8a7864">TỔ CHỨC TRONG NƯỚC</span></span></span></b></span></span></span></p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td style="border:inset 1.0pt; background:white; width:262.5pt; border-top:none; padding:1.2pt .1in 1.2pt .1in" width="350">
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Giấy Đăng ký mở Tài khoản Giao dịch CCQ – Nhà đầu tư Cá nhân</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Văn bản ủy quyền hợp lệ có công chứng hoặc chứng thực (nếu có)</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Bản sao hợp lệ CCCD/Hộ chiếu của Nhà đầu tư/Người được ủy quyền (nếu có)</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Các mẫu đơn FATCA (nếu có): ví dụ Mẫu khai báo thuế Mỹ: W-8BEN-E/ W-8ECI/ W-8IMY/ W-8EXP hoặc W9/ FATCA</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Đánh giá khẩu vị rủi ro</span></span></span></span></span></span></p>
                                                                </td>
                                                                <td style="border-bottom:inset 1.0pt; background:white; width:250.5pt; border-top:none; border-left:none; border-right:inset 1.0pt; padding:1.2pt .1in 1.2pt .1in" width="334">
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Giấy Đăng ký mở Tài khoản Giao dịch CCQ – Nhà đầu tư Tổ chức</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Giấy đăng ký kinh doanh của doanh nghiệp; thay đổi thông tin đăng ký doanh nghiệp (nếu có) (bản sao công chứng)</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Bản sao hợp lệ CCCD/Hộ chiếu của Người đại diện theo pháp luật/ Người được ủy quyền (nếu có)</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Văn bản ủy quyền hợp lệ (nếu có)</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Các mẫu đơn FATCA (nếu có): ví dụ Mẫu khai báo thuế Mỹ: W-8BEN-E/ W-8ECI/ W-8IMY/ W-8EXP hoặc W9/ FATCA</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Đánh giá khẩu vị rủi ro</span></span></span></span></span></span></p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" style="border:inset 1.0pt; background:white; width:513.0pt; border-top:none; padding:1.2pt .1in 1.2pt .1in" width="684">
                                                                    <p align="center" style="margin-bottom:13px; text-align:center"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><b><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#8a7864">CÁ NHÂN VÀ TỔ CHỨC NƯỚC NGOÀI</span></span></span></b></span></span></span></p>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td colspan="2" style="border:inset 1.0pt; background:white; width:513.0pt; border-top:none; padding:1.2pt .1in 1.2pt .1in" width="684">
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">Ngoài các chứng từ trên, Nhà đầu tư Cá nhân và Tổ chức Nước ngoài cần chuẩn bị các chứng từ sau:</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Giấy xác nhận từ ngân hàng về việc mở tài khoản góp vốn mua cổ phần (CCA) hoặc tài khoản vốn đầu tư gián tiếp (IICA);&nbsp;</span></span></span></span></span></span></p>
                                                                    <p style="margin-bottom:13px"><span style="font-size:11pt"><span style="line-height:normal"><span style="font-family:Roboto,sans-serif"><span style="font-size:10.5pt"><span style="font-family:&quot;Roboto&quot;,sans-serif"><span style="color:#3b3b3b">- Bản sao hợp lệ Giấy xác nhận Mã số giao dịch chứng khoán từ Trung tâm Lưu ký Chứng khoán Việt Nam.</span></span></span></span></span></span></p>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p style="margin-bottom:13px">&nbsp;</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="group-footer">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
