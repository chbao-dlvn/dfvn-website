@extends('layouts.app_dfvn_new')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/core/themes/stable/css/system/components/hidden.module.css?rjw6w1" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/search-form.css?rjw6w1" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/search-results.css?rjw6w1" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-otherpages/searchresults.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-pagination.css" />
@endsection

@section('js')
<script src="/dfvn/themes/dfvn/js/search-result.js"></script>
@endsection

@section('content')
<div class="views-exposed-form block block-views block-views-exposed-filter-blocksearch-results-page-1" data-drupal-selector="views-exposed-form-search-results-page-1" id="block-exposedformsearch-resultspage-1">
   <h2 id="search_title">Tìm kiếm {{$searchVal}}</h2>
   <div class="search-results-form">
      <form action="{{$lang}}/search-results" method="get" id="views-exposed-form-search-results-page-1" accept-charset="UTF-8">
         <div class="js-form-item form-item js-form-type-textfield form-item-search-api-fulltext js-form-item-search-api-fulltext">
            <label for="edit-search-api-fulltext">Fulltext search</label>
            <input placeholder="Nhập từ khóa" type="text" id="search-Val" name="searchVal" value="{{$searchVal}}" size="30" maxlength="128" class="form-text">
         </div>
         {{-- <input data-drupal-selector="edit-anon-token" type="hidden" name="anon_token" value="F--1cry2P6rSOvzSSTguLN_IMKPTlEw9hycxWGmY7qM"> --}}
       <input data-drupal-selector="edit-submit-search-results" type="submit" id="edit-submit-search-results" value="Search" class="button js-form-submit form-submit">
      </form>
   </div>
</div>
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix search-results">
   <div id="main" class="layout-main clearfix">
      <div>
         <div id="block-breadcrumbs" class="settings-tray-editable block block-system block-system-breadcrumb-block" data-drupal-settingstray="editable">
            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
               <h2 id="system-breadcrumb" class="visually-hidden">Breadcrumb</h2>
               <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                     <a href="{{$lang}}">Trang chủ </a>
                  </li>
                  <li class="breadcrumb-item">
                     <a href="{{$lang}}/search-results">Search Results </a>
                  </li>
               </ol>
            </nav>
         </div>
      </div>
      <main id="content" class="column main-content" role="main">
         <section class="section">
            <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
               <div class="content">
                  <div class="js-view-dom-id-57e1ae8667fb51d8c51b47ba4a8e36945c2e7c40978efec3c26b9b8aedfa47c3">
                     <header style="margin-top: 45px;">
                        <h2>Kết Quả Tìm Kiếm</h2>
                     </header>

                     @if (!empty($items))
                           @foreach ($items as $key => $item)    
                           <div class="views-row">
                              <div data-history-node-id="{{$item->id}}" class="node node--type-investors-relations-news node--view-mode-search-result ds-1col clearfix">
                                 <div>
                                    <a href="{{$lang}}/node/{{$item->id}}">{{$item->name}}</a>
                                 </div>
                                 {{-- … TCBS hợp tác phân phối chứng chỉ quỹ mở <strong>DFVN</strong> 22/08/2024 Hà Nội, ngày 27/06/2024 – Công ty Cổ phần
                                 … và Công ty TNHH MTV Quản lý Quỹ Daiichi Life Việt Nam (<strong>DFVN</strong>) đã tổ chức Lễ ký kết hợp tác phân phối chứng chỉ quỹ mở
                                 … Life Việt Nam quản lý bao gồm Quỹ đầu tư Tăng trưởng <strong>DFVN</strong> (“<strong>DFVN</strong>-CAF”) và Quỹ đầu tư Trái phiếu <strong>DFVN</strong> (“<strong>DFVN</strong>-FIX”). … --}}
                                    {!!$item->search_result_html!!}
                              </div>
                           </div>
                        @endforeach
                        <div class="custom-pagination">
                           {{ $paginate->appends(['searchVal' => $searchVal])->links('pagination::bootstrap-4') }}
                        </div>
                     @else
                        <h3>Không tìm thấy kết quả tìm kiếm</h3>
                     @endif
                  </div>
               </div>
            </div>
         </section>
      </main>
   </div>
</div>
@endsection
