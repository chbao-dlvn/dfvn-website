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
@include('layouts/common/managed-accounts/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-member-fund_0.jpg?itok=uyG9PYvY',
 'imgAlt' => __('managed-accounts-features-and-benefits.title'),
 'bannerTitle' => __('managed-accounts-features-and-benefits.title'),
])

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                            @include('layouts/common/managed-accounts/dfvn-breadcrumb')
                            @include('layouts/common/managed-accounts/dfvn-menu-left')
                            <div class="group-middle fundmanagement-content">
                                <div class="block-region-middle">
                                    <div class="block block-block-content block-block-content3f034fe8-d055-4a57-89f3-d71f0f17faf2">
                                        <div class="content-manage-1">
                                            <div class="content-basic">
                                                <div>
                                                    <div class="content-manage-2">
                                                        <h3 class="text-align-justify">{!! __('managed-accounts-features-and-benefits.title') !!}</h3>
                                                    </div>
                                                    {!! __('managed-accounts-features-and-benefits.content') !!}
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
