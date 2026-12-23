@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/newsdetail.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-pagination.css" />
@endsection

@section('js')
<script>
(function ($) {
$(document).ready(function () {
    $(".field-description").each(function () {
        var text = $(this).text().trim();
        if (text.length > 200) {
            $(this).text(text.substring(0, 200) + "...");
        }
    });
});
})(jQuery);
</script>
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        @include('layouts/common/investor-relations/dfvn-breadcrumb')
        <main id="content" class="column main-content" role="main">
            <section class="section">
                @if (!empty($investorsRelationsNewsDetail))
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div data-history-node-id="{{$investorsRelationsNewsDetail->id}}" class="layout layout--twocol">
                            <div class="layout__region layout__region--top">
                                <div>
                                    <h2>{{$investorsRelationsNewsDetail->name}}</h2>
                                </div>
                                <div>{{ $investorsRelationsNewsDetail->published_at ? date('d/m/Y', strtotime($investorsRelationsNewsDetail->published_at)) : '' }}</div>
                                <div> <img src="{{ json_decode($investorsRelationsNewsDetail->image, true)[0] ?? '' }}" width="437" height="119" alt="{{$investorsRelationsNewsDetail->name}}" typeof="foaf:Image">
                                </div>
                                <div>
                                    {!!$investorsRelationsNewsDetail->description!!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @if(!empty($investorsRelationsNews))
                <div class="views-element-container settings-tray-editable block block-views block-views-blocknews-detail-related-news-block-1" id="block-views-block-news-detail-related-news-block-1">
                    <h2>Tin mới</h2>
                    <div class="content">
                        @foreach ($investorsRelationsNews as $investorsRelationsNew)
                        <div class="views-row">
                            <div class="views-field views-field-title">
                                <span class="field-content">
                                    <a href="{{$lang}}/node/{{$investorsRelationsNew->id}}">{{$investorsRelationsNew->name}}</a>
                                </span>
                            </div>
                            <div class="views-field views-field-field-post-date">
                                <div class="field-content">{{ $investorsRelationsNew->published_at ? date('d/m/Y', strtotime($investorsRelationsNew->published_at)) : '' }}</div>
                            </div>
                            <div class="views-field views-field-body ">
                                <div class="field-content field-description">
                                    {!!$investorsRelationsNew->description!!}
                                </div>
                            </div>  
                        </div>
                        @endforeach
                        <div class="custom-pagination">
                            {{ $investorsRelationsNews->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
                @endif
            </section>
        </main>
    </div>
</div>
@endsection
