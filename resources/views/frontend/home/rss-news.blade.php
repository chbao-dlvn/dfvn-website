@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/custom/custom-pagination.css" />
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/news.css" />
@endsection

@section('js')
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
   <div id="main" class="layout-main clearfix">
      <main id="content" class="column main-content" role="main">
         <section class="section">
            <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                <div class="content">
                    <div class="layout layout--onecol">
                    <div class="layout__region layout__region--content">
                        <div class="content">
                            @foreach (array_slice($rssItems, 0, 20) as $item)
                            <article class="aggregator-item">
                                <h3 class="feed-item-title">
                                <a href="{{ $item['link'] }}" target="_blank">{{  $item['title'] }}</a>
                                </h3>
                                <div><a href="{{$lang}}/aggregator/sources/4">VN Economy</a></div>
                                <div>{{ $item['pubDate'] }}</div>
                                <div class="item-description">{!! Str::replaceMatches('/<img[^>]*>/i', '', $item['description']) !!}</div>
                            </article>
                            @endforeach
                            <a href="https://vnexpress.net/rss/kinh-doanh.rss" class="feed-image" target="_blank" rel="noopener"><img src="https://s.vnecdn.net/vnexpress/i/v20/logos/vne_logo_rss.png" alt="VN Economy" typeof="foaf:Image">
                            </a>
                            <div class="feed-description">VnExpress RSS</div>
                            <div><a href="https://vnexpress.net/rss/kinh-doanh.rss" target="_blank" rel="noopener">https://vnexpress.net/rss/kinh-doanh.rss</a></div>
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
