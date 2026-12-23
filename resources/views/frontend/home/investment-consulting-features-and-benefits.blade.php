@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
@endsection

@section('js')
@endsection

@section('content')
@include('layouts/common/investment-consulting/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-investing_0.jpg?itok=cCykMiM7',
 'imgAlt' => __('investment-consulting-features-and-benefits.banner_investment_image_alt') ,
 'bannerTitle' =>  __('investment-consulting-features-and-benefits.banner_investment_title'),
])

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                            @include('layouts/common/investment-consulting/dfvn-breadcrumb')
                            @include('layouts/common/investment-consulting/dfvn-menu-left')
                            <div class="group-middle fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-contente8ae68b2-840d-45bd-9f12-2571fdd2e333">
                                        <div class="content-investment-1">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3>{{ __('investment-consulting-features-and-benefits.title') }}</h3>
                                                    </div>
                                                    <div class="content-manage-2 content-manage-1">
                                                        <p>
                                                            <strong>·&nbsp;</strong>{{ __('investment-consulting-features-and-benefits.benefit_1') }}<br>
                                                            <strong>·&nbsp;</strong>{{ __('investment-consulting-features-and-benefits.benefit_2') }}<br>
                                                            <strong>·&nbsp;</strong>{{ __('investment-consulting-features-and-benefits.benefit_3') }}<br>
                                                            <strong>·&nbsp;</strong>{{ __('investment-consulting-features-and-benefits.benefit_4') }}
                                                        </p>
                                                    </div>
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
