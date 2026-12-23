@extends('layouts.app_dfvn_new')
@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.carousel.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.theme.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.transitions.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-2col.css">

<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/ui-dialog.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/vendor/owl.carousel.min.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/vendor/bootstrap-select.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-home/datepicker.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/main.css">

<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/vendor/dygraph.css">
<link rel="stylesheet" media="all" href="/dfvn/modules/chart_custom/css/chart_custom.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-modal.css">
@endsection
@section('js')
<script src="/dfvn/modules/chart_custom/js/jquery-1.12.4.js?v=1.12.4"></script>

<script src="/dfvn/core/assets/vendor/domready/ready.min.js?v=1.0.8"></script>
<script src="/dfvn/core/assets/vendor/jquery/jquery.min.js?v=3.6.0"></script>
<script src="/dfvn/core/assets/vendor/jquery/jquery-extend-3.4.0.js?v=3.4.0"></script>
<script src="/dfvn/core/assets/vendor/jquery-once/jquery.once.min.js?v=1.2.3"></script>

<script src="/dfvn/core/misc/drupal.js?v=8.7.10"></script>
<script src="/dfvn/core/misc/drupal.init.js?v=8.7.10"></script>
<script src="/dfvn/themes/dfvn/js/vendor/bootstrap.min.js?v=4.5.2"></script>
<script src="/dfvn/themes/dfvn/js/vendor/owl.carousel.min.js"></script>
<script src="/dfvn/themes/dfvn/js/vendor/slider.jquery.js?v=1.0"></script>

<script src="/dfvn/modules/owlcarousel/lib/owl-carousel/owl.carousel.js?v=1.0"></script>
<script src="/dfvn/modules/owlcarousel/js/owlcarousel.js?v=1.0"></script>

<script src="/dfvn/themes/dfvn/js/vendor/dygraph.js?v=2.1.0"></script>
<script src="/dfvn/modules/chart_custom/js/Chart.min.js"></script>
<script src="/dfvn/modules/chart_custom/js/fund-chart.js"></script>
<script src="/dfvn/modules/chart_custom/js/jquery-ui.js"></script>
<script src="/dfvn/modules/chart_custom/js/chart-datepicker.js"></script>
@endsection
@section('content')
<div id="main-wrapper-home" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('frontend/components/home/banner-slides')
                                        @include('frontend/components/home/fund-portfolio-performance')
                                        @include('frontend/components/home/i-trust-video')
                                        @include('frontend/components/home/why-invest')
                                        @include('frontend/components/home/choose-dfvn')
                                        @include('frontend/components/home/investment-knowledge')
                                        @include('frontend/components/home/choose-investment-product')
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
@include('frontend/components/home/our-trusted-partners')
@endsection
