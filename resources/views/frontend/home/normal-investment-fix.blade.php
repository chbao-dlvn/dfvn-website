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
            <div> <img src="/dfvn/sites/default/files/styles/slideshow/public/2021-05/DFVN-FIX_solution.jpg?itok=co9yWsfh" width="1920" height="897" alt="{{ __('normal-investment-fix.banner_image_alt') }}" typeof="foaf:Image">
            </div>
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('normal-investment-fix.fund_name') }}</h1>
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
                                                    <a href="{{$lang}}">{{ __('normal-investment-fix.home') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/managed-accounts/at-a-glance">{{ __('normal-investment-fix.investment_solutions') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-caf/overview">{{ __('normal-investment-fix.fund_management') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview">{{ __('normal-investment-fix.dfvn_fix_fund') }}</a>
                                                </li>
                                                <li class="breadcrumb-item">
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment">{{ __('normal-investment-fix.investor_guide') }}</a>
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
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/overview" title="{{ __('normal-investment-fix.overview') }}">{{ __('normal-investment-fix.overview') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-performance" title="{{ __('normal-investment-fix.fund_performance') }}">{{ __('normal-investment-fix.fund_performance') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('normal-investment-fix.trading_guide') }}" class="is-active">{{ __('normal-investment-fix.trading_guide') }}</a>
                                                    <ul>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/normal-investment" title="{{ __('normal-investment-fix.account_opening') }}"class="is-active">{{ __('normal-investment-fix.account_opening') }}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/investor-guide/trading-guide" title="{{ __('normal-investment-fix.certificate_trading') }}">{{ __('normal-investment-fix.certificate_trading') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/sip-scheme" title="{{ __('normal-investment-fix.sip_program') }}">{{ __('normal-investment-fix.sip_program') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-documents" title="{{ __('normal-investment-fix.fund_documents') }}">{{ __('normal-investment-fix.fund_documents') }}</a>
                                                </li>
                                                <li>
                                                    <a href="{{$lang}}/investment-solutions/fund-management/dfvn-fix/fund-reports" title="{{ __('normal-investment-fix.fund_reports') }}">{{ __('normal-investment-fix.fund_reports') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </nav>
                                </div>
                            </div>
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-content3310a899-04e7-4146-a830-18b63fb906af">
                                        <div class="content">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3>Hồ sơ mở tài khoản giao dịch Chứng chỉ Quỹ</h3>
                                                        <p><b>Hồ sơ mở tài khoản giao dịch CCQ</b></p>
                                                        <p>Nhà đầu tư cần chuẩn bị các chứng từ cần thiết để làm thủ tục mở tài khoản giao dịch CCQ như sau:</p>
                                                        <table>
                                                            <tbody>
                                                                <tr>
                                                                    <td width="350">
                                                                        <p align="center">&nbsp;<b>CÁ NHÂN TRONG NƯỚC</b></p>
                                                                    </td>
                                                                    <td width="334">
                                                                        <p align="center"><b>TỔ CHỨC TRONG NƯỚC</b></p>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td width="350">
                                                                        <p>- Giấy Đăng ký mở Tài khoản Giao dịch CCQ – Nhà đầu tư Cá nhân</p>
                                                                        <p>- Văn bản ủy quyền hợp lệ có công chứng hoặc chứng thực (nếu có)</p>
                                                                        <p>- Bản sao hợp lệ CCCD/Hộ chiếu của Nhà đầu tư/Người được ủy quyền (nếu có)</p>
                                                                        <p>- Các mẫu đơn FATCA (nếu có): ví dụ Mẫu khai báo thuế Mỹ: W-8BEN-E/ W-8ECI/ W-8IMY/ W-8EXP hoặc W9/ FATCA</p>
                                                                        <p>- Đánh giá khẩu vị rủi ro</p>
                                                                    </td>
                                                                    <td width="334">
                                                                        <p>- Giấy Đăng ký mở Tài khoản Giao dịch CCQ – Nhà đầu tư Tổ chức</p>
                                                                        <p>- Giấy đăng ký kinh doanh của doanh nghiệp; thay đổi thông tin đăng ký doanh nghiệp (nếu có) (bản sao công chứng)</p>
                                                                        <p>- Bản sao hợp lệ CCCD/Hộ chiếu của Người đại diện theo pháp luật/ Người được ủy quyền (nếu có)</p>
                                                                        <p>- Văn bản ủy quyền hợp lệ (nếu có)</p>
                                                                        <p>- Các mẫu đơn FATCA (nếu có): ví dụ Mẫu khai báo thuế Mỹ: W-8BEN-E/ W-8ECI/ W-8IMY/ W-8EXP hoặc W9/ FATCA</p>
                                                                        <p>- Đánh giá khẩu vị rủi ro</p>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" width="684">
                                                                        <p align="center"><b>CÁ NHÂN VÀ TỔ CHỨC NƯỚC NGOÀI</b></p>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td colspan="2" width="684">
                                                                        <p>Ngoài các chứng từ trên, Nhà đầu tư Cá nhân và Tổ chức Nước ngoài cần chuẩn bị các chứng từ sau:</p>
                                                                        <p>- Giấy xác nhận từ ngân hàng về việc mở tài khoản góp vốn mua cổ phần (CCA) hoặc tài khoản vốn đầu tư gián tiếp (IICA);&nbsp;</p>
                                                                        <p>- Bản sao hợp lệ Giấy xác nhận Mã số giao dịch chứng khoán từ Trung tâm Lưu ký Chứng khoán Việt Nam.</p>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <p>&nbsp;</p>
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
