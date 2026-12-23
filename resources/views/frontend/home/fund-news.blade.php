@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/modules/ds/css/ds-3col-stacked-fluid.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/investment-consulting.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/news.css">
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
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div>
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div class="group-one-sidebar ds-3col-stacked-fluid clearfix">
                                <div class="group-header">
                                    <div class="block-region-header">
                                        @include('layouts/common/investor-relations/dfvn-breadcrumb')
                                        <div class="block block-block-content block-block-contentb4c07200-6c27-4db1-b266-40a93890f189">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        <h2>{{ __('investor-relations-news.news_sticky_title') }}</h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="group-middle caffundchart fundmanagement-content">
                                    <div class="block-region-middle">
                                        @if (!empty($investorsRelationsNewsSticky))
                                        <div class="views-element-container contextual-region block block-views block-views-blockinvestors-relations-news-highlights-block-1">
                                            <div class="content">
                                                <div class="views-row">
                                                    <div class="views-field views-field-field-image-invest">
                                                        <div class="field-content">
                                                            <a href="{{$lang}}/node/{{$investorsRelationsNewsSticky->id}}"><img src="{{ json_decode($investorsRelationsNewsSticky->image, true)[0] ?? '' }}" width="385" height="245" alt="{{$investorsRelationsNewsSticky->name}}" typeof="foaf:Image"></a>
                                                        </div>
                                                    </div>
                                                    <div class="views-field views-field-title"><span class="field-content"><a href="{{$lang}}/node/{{$investorsRelationsNewsSticky->id}}">{{$investorsRelationsNewsSticky->name}}</a></span></div>
                                                    <div class="views-field views-field-field-post-date">
                                                        <div class="field-content">{{ $investorsRelationsNewsSticky->published_at ? date('d/m/Y', strtotime($investorsRelationsNewsSticky->published_at)) : '' }}</div>
                                                    </div>
                                                    <div class="views-field views-field-body">
                                                        <div class="field-content">
                                                            {!!$investorsRelationsNewsSticky->summary!!}
                                                        </div>
                                                    </div>
                                                    <div class="views-field views-field-field-button-re">
                                                        <div class="field-content"><a href="{{$lang}}/node/{{$investorsRelationsNewsSticky->id}}">{{ __('investor-relations-news.read_more') }}</a></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif

                                        @if(!empty($investorsRelationsNewsHighlights))
                                        <div class="views-element-container block block-views block-views-blockinvestors-relations-news-block-1">
                                            <div class="content">
                                                @foreach ($investorsRelationsNewsHighlights as $investorsRelationsNew)
                                                <div class="views-row">
                                                    <div class="views-field views-field-field-image-invest">
                                                        <div class="field-content">
                                                            <a href="{{$lang}}/node/{{$investorsRelationsNew->id}}"><img src="{{ json_decode($investorsRelationsNew->image, true)[0] ?? '' }}" width="437" height="119" alt="{{$investorsRelationsNew->name}}" typeof="foaf:Image"></a>
                                                        </div>
                                                    </div>
                                                    <div class="views-field views-field-title"><span class="field-content"><a href="{{$lang}}/node/{{$investorsRelationsNew->id}}">{{$investorsRelationsNew->name}}</a></span></div>
                                                    <div class="views-field views-field-field-post-date">
                                                        <div class="field-content">{{ $investorsRelationsNew->published_at ? date('d/m/Y', strtotime($investorsRelationsNew->published_at)) : ''}}</div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        @endif

                                        <div class="views-element-container block block-views block-views-blocknews-lastest-news-block-1">
                                            <h2>{{ __('investor-relations-news.relations_news_title') }}</h2>
                                            <div class="content">
                                                @foreach ($investorsRelationsNews as $investorsRelationsNew)
                                                <div class="views-row">
                                                    <div class="views-field views-field-title"><span class="field-content"><a href="{{$lang}}/node/{{$investorsRelationsNew->id}}">{{$investorsRelationsNew->name}}</a></span></div>
                                                    <div class="views-field views-field-field-post-date">
                                                        <div class="field-content">{{ $investorsRelationsNew->published_at ? date('d/m/Y', strtotime($investorsRelationsNew->published_at)) : '' }}</div>
                                                    </div>
                                                    <div class="views-field views-field-body">
                                                        <div class="field-content field-description">
                                                            {!!$investorsRelationsNew->description!!}
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="group-right">
                                    <div class="block-region-right">
                                        <div role="complementary" class="block block-aggregator block-aggregator-feed-block">
                                            <h2>{{ __('investor-relations-news.rss_news_title') }}</h2>
                                            <div class="content">
                                                <ul>
                                                    @foreach (array_slice($rssItems, 0, 10) as $item)
                                                    <li>
                                                        <a href="{{ $item['link'] }}" target="_blank" rel="noopener">{{ $item['title'] }}</a>
                                                    </li>
                                                    @endforeach
                                                </ul><a href="{{$lang}}/aggregator/sources/4" title="{{ __('investor-relations-news.rss_read_more_title') }}">{{ __('investor-relations-news.rss_read_more') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="group-footer">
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
