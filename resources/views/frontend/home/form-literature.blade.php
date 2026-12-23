@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/investment-consulting.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-formliterature/formliterature.css" />
@endsection

@section('js')
@endsection

@section('content')
<div id="block-form-literature-en" class="settings-tray-editable block block-block-content block-block-content4aeadff8-112c-446f-b148-3ec4766cec96" data-drupal-settingstray="editable">
    <div class="banner banner-investment">
        <div> <img src="/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-literature.jpg?itok=rYg6Tk7W" width="1920" height="897" alt="{{ __('form-literature.banner_image_alt') }}" typeof="foaf:Image">
        </div>
        <div>
            <div class="banner-body">
                <h1>{{ __('form-literature.banner_heading') }}</h1>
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
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        @include('layouts/common/investor-relations/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-content9515694a-bf74-459b-aae4-6f6c2f35ac9b">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        <h3>{{ __('form-literature.title') }}</h3>
                                                        <div class="card">
                                                            <h5>{{ __('form-literature.open_fund') }}</h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @foreach ($listFormLiterature as $key => $category)
                                        <div class="views-element-container block block-views block-views-blockduplicate-offorms-literature-investor-guide-caf-block-1">
                                            <div class="content">
                                                <div class="js-view-dom-id-6736508abd5e181c2a8ebede36fa578e820ddff38695db08a30518edad6f3664">
                                                    <div id="datatable_wrapper" class="dataTables_wrapper no-footer">
                                                        <table id="datatable" class="display cols-3 dataTable no-footer" role="grid">
                                                            <thead class="accordion" onclick="toggleCollapse(this);">
                                                                <tr role="row">
                                                                    <th class="views-align-left views-field views-field-field-forms-literature-document- views-align-left sorting_disabled" id="view-field-forms-literature-document-table-column" scope="col" rowspan="1" colspan="1" aria-label="Investor Guide" style="width: 359.328px;">{{ $key }}</th>
                                                                    <th class="views-align-center views-field views-field-field-forms-literature-doc-date views-align-center sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label="" style="width: 359.328px;"></th>
                                                                    <th class="views-align-right views-field views-field-field-forms-literature-doc-file views-align-right sorting_disabled" scope="col" rowspan="1" colspan="1" aria-label="" style="width: 359.344px;"></th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="datatable_accordion" class="collapse">
                                                                @foreach ($category as $key => $item)
                                                                <tr role="row" class="{{ $key % 2 === 0 ? 'even' : 'odd' }}">
                                                                    <td headers="view-field-forms-literature-document-table-column" class="views-field views-field-field-forms-literature-document- views-align-left">{{$item->field_forms_literature_document}}</td>
                                                                    <td class="views-field views-field-field-forms-literature-doc-date views-align-center">{{ date('d/m/Y', strtotime($item->document_date))}} </td>
                                                                    <td class="views-field views-field-field-forms-literature-doc-file views-align-right"><a href="{{ json_decode($item->document_uri, true)[0] ?? '' }}" target="_blank"><span>Download</span></a> </td>
                                                                </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <script>
                                                        function toggleCollapse(a) {
                                                            console.log(a.parentElement.childNodes)
                                                            var tab = a.parentElement.childNodes[3];
                                                            var tabHead = a.parentElement.childNodes[1];
                                                            var isCollapse = tab.getAttribute("class");
                                                            var isAccordion = tabHead.getAttribute("class");
                                                            tabHead.setAttribute("class", isAccordion.trim() === "accordion" ? "accordion show" : "accordion");
                                                            tab.setAttribute("class", isCollapse.trim() === "collapse" ? "collapse show" : "collapse");
                                                        }
                                                        window.onload = function() {
                                                            if (!document.getElementById("form-literature-page")) return;
                                                            var theads = document.getElementsByTagName("thead");
                                                            var tbodies = document.getElementsByTagName("tbody");
                                                            for (i = 0; i < theads.length; i++) {
                                                                theads[i].setAttribute("onclick", "toggleCollapse(this);");
                                                                theads[i].setAttribute("class", "accordion");
                                                                tbodies[i].setAttribute("class", "collapse");
                                                            }
                                                        }
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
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
