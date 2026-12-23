@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')

<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/glossaryofterms.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/pager.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/newsdetail.css" />
<link rel="stylesheet" media="all" href="/dfvn/core/themes/stable/css/system/components/hidden.module.css" />
<style>
    .pager__item {
        padding: 10px 5px !important;
    }
</style>
@endsection

@section('js')
<script src="/dfvn-page/js/glossaryOfTerms.js"></script>
@endsection

@section('content')
@include('layouts/common/learning-to-invest/dfvn-banner',
['imgSrc' => '/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-goterms.jpg?itok=uxLgDsVX',
 'imgAlt' => __('glossary-of-terms.image_alt'),
 'bannerTitle' =>  __('glossary-of-terms.banner_title'),
 'class_banner' => 'glossary-banner',
 'class_banner_body' => 'banner-body glossary',
])

<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
                                        <div class="views-element-container block block-views block-views-blockglossary-of-terms-block-1">
                                            <h2>{{__('glossary-of-terms.title')}}</h2>
                                            <div class="glossary-of-terms">
                                                <div class="js-view-dom-id-fca4efe054abd116d672eae3e5764077384fccda755b9fc32987fd465defddff">
                                                    <form class="views-exposed-form bef-exposed-form" data-bef-auto-submit-full-form="" data-drupal-selector="views-exposed-form-glossary-of-terms-block-1" action="/learning-to-invest/glossary-of-terms" method="get" id="views-exposed-form-glossary-of-terms-block-1" accept-charset="UTF-8">
                                                        <div class="js-form-item form-item js-form-type-textfield form-item-search-api-fulltext js-form-item-search-api-fulltext form-no-label">
                                                            <input data-bef-auto-submit-exclude="" data-drupal-selector="edit-search-api-fulltext" type="text" id="edit-search-api-fulltext" name="search_api_fulltext" value="" size="30" maxlength="128" placeholder="Search" class="form-text">
                                                        </div>
                                                        <div class="js-form-item form-item js-form-type-select form-item-glossaryaz-name js-form-item-glossaryaz-name">
                                                            <label for="edit-glossaryaz-name">{{__('glossary-of-terms.search_title')}}</label>
                                                            <select data-drupal-selector="edit-glossaryaz-name" id="edit-glossaryaz-name" name="glossaryaz_name" class="form-select">
                                                                <option value="All" selected="selected">{{__('glossary-of-terms.search_all')}}</option>
                                                                <option value="A">A</option>
                                                                <option value="B">B</option>
                                                                <option value="C">C</option>
                                                                <option value="D">D</option>
                                                                <option value="E">E</option>
                                                                <option value="F">F</option>
                                                                <option value="G">G</option>
                                                                <option value="H">H</option>
                                                                <option value="I">I</option>
                                                                <option value="J">J</option>
                                                                <option value="K">K</option>
                                                                <option value="L">L</option>
                                                                <option value="M">M</option>
                                                                <option value="N">N</option>
                                                                <option value="O">O</option>
                                                                <option value="P">P</option>
                                                                <option value="Q">Q</option>
                                                                <option value="R">R</option>
                                                                <option value="S">S</option>
                                                                <option value="T">T</option>
                                                                <option value="U">U</option>
                                                                <option value="V">V</option>
                                                                <option value="W">W</option>
                                                                <option value="X">X</option>
                                                                <option value="Y">Y</option>
                                                                <option value="Z">Z</option>
                                                            </select>
                                                        </div>
                                                        <input data-bef-auto-submit-click="" data-drupal-selector="edit-submit-glossary-of-terms" id="edit-submit-glossary-of-terms" value="Search" class="button js-form-submit form-submit">
                                                    </form>
                                                </div>
                                                <div class="js-view-dom-id-fca4efe054abd116d672eae3e5764077384fccda755b9fc32987fd465defddff" id="term-list">
                                                </div>
                                                <div id="pagination-container">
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
