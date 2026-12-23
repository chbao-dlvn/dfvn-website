@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/vendor/dygraph.css">

<link rel="stylesheet" media="all" href="/dfvn/modules/chart_custom/css/chart_custom.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-modal.css">
@endsection

@section('js')
<script src="/dfvn/themes/dfvn/js/vendor/dygraph.js?v=2.1.0"></script>
<script src="/dfvn/modules/chart_custom/js/loader.js"></script>
<script src="/dfvn/modules/chart_custom/js/pie_chart.js"></script>
<script src="/dfvn/modules/chart_custom/js/Chart.min.js"></script>
<script src="/dfvn/modules/chart_custom/js/fund-chart.js"></script>
<script src="/dfvn/modules/chart_custom/js/jquery-ui.js"></script>
<script src="/dfvn/modules/chart_custom/js/chart-datepicker.js"></script>
@endsection

@section('content')
@include('layouts/common/fund-management/dfvn-banner')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                            @include('layouts/common/fund-management/dfvn-breadcrumb')
                            @include('layouts/common/fund-management/dfvn-menu-left')
                            <div class="group-middle caffundchart fundmanagement-content">
                                <div class="block-region-middle">
                                    @if($fund == "dfvn-emf")
                                        @include('layouts/charts/growth-chart', ['growthId' => '7880'])
                                        <div class="block block-block-content block-block-content memberfund-content">
                                        <div>
                                            <div>
                                            {!! getSettingEdit('EMF_Fund_Performance_Hold_File',['alt'=> 'emf-image-chart' ,'class' => 'img-fluid img-emf-hold-chart']) !!}
                                            </div>
                                            <div>
                                                <p><em>{!! getSettingEdit($data['HoldChart']['Note'],['type'=> '0']) !!}</em></p>
                                            </div>
                                        </div>
                                    @else
                                        @include('layouts/charts/growth-chart', ['growthId' => '7880'])
                                        @include('layouts/charts/line-chart', ['lineId' => '7508'])
                                        @include('layouts/charts/daily-chart', ['dailyId' => '7509'])
                                        @include('layouts/charts/pie-chart', ['pieId' => '7491'])
                                        @include('layouts/charts/hold-chart', ['pieId' => '7491' , 'holdId' => '7492'])
                                    @endif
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
