@extends('layouts.app_dfvn_new')
@section('title', $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company')
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL') . $page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-otherpages/404error.css" />
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-otherpages/searchresults.css" />
@endsection

@section('content')
    <div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
        <div id="main" class="layout-main clearfix">
            <main id="content" class="column main-content" role="main">
                <section class="error-page flex-column">
                    <div>
                        <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                            <div class="content">
                                <div class="layout layout--onecol">
                                    <div class="layout__region layout__region--content">
                                        <div class="content">
                                            <div class="block-region-content">
                                                <div class="block block-block-content block-block-contentc1b83304-a96a-4a29-8715-5e3f5e373937">
                                                    <div class="content">
                                                        <div class="error-page-content">
                                                            <h3>Page Not Found</h3>
                                                            <h2>404</h2>
                                                            <p><img alt="icon-smile" height="59" width="59" src="/dfvn/sites/default/files/2019-09/frown.png">
                                                            <br><span>Get lost? You can do a quick search below:</span></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="views-exposed-form block block-views block-views-exposed-filter-blocksearch-results-page-1"
                                                    data-drupal-selector="views-exposed-form-search-results-page-1">
                                                    <div class="search-results-form">
                                                        <form action="/vi/search-results" method="get" id="views-exposed-form-search-results-page-1" accept-charset="UTF-8">
                                                            <div class="js-form-item form-item js-form-type-textfield form-item-search-api-fulltext js-form-item-search-api-fulltext">
                                                                <label for="edit-search-api-fulltext">Fulltext search</label>
                                                                <input placeholder="Nhập từ khóa" type="text" id="search-Val" name="searchVal" value="" size="30" maxlength="128" class="form-text">
                                                            </div>
                                                            <input type="submit" id="edit-submit-search-results" value="Search" class="button js-form-submit form-submit">
                                                        </form>
                                                    </div>
                                                </div>
                                                <div class="block block-block-content block-block-content4af8d640-725c-49cb-9cf6-1fd0efabebd0">
                                                    <div class="content">
                                                        <div>
                                                            <p class="title-error">Useful Link</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="content">
                                                    <ul class="clearfix bar-link">
                                                        <li>
                                                            <a href="/who-we-are/about-us">About Us</a>
                                                        </li>
                                                        <li>
                                                            <a href="/who-we-are/contact-us">Contact Us</a>
                                                        </li>
                                                        <li>
                                                            <a href="/investment-solutions/fund-management/dfvn-caf">DFVN-CAF</a>
                                                        </li>
                                                        <li>
                                                            <a href="/investment-solutions/frequent-asked-questions">FAQs</a>
                                                        </li>
                                                        <li>
                                                            <a href="/investor-relations/news" >News &amp; Events</a>
                                                        </li>
                                                    </ul>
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
