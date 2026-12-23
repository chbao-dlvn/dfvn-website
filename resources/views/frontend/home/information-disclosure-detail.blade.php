@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-investorrelations/informationdisclosurenews.css" />
@endsection

@section('js')
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        @include('layouts/common/investor-relations/dfvn-breadcrumb')
        <main id="content" class="column main-content" role="main">
            <section class="section">
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div data-history-node-id="4239" class="layout layout--onecol">
                                <div class="layout__region layout__region--content">
                                    <div class="content">
                                        <div>
                                            <h2>{{ $informationDisclosureDetail->name }}</h2>
                                        </div>
                                        <div>{{date('d-m-Y', strtotime($informationDisclosureDetail->document_date))}}</div>
                                        <ul class="social-media-links--platforms platforms vertical">
                                            @if (!empty($informationDisclosureDetail->social_media_email))
                                            <li><a href="mailto:{{$informationDisclosureDetail->social_media_email}}"><span class="fa fa-envelope fa-2x"></span></a></li>
                                            @endif
                                            @if (!empty($informationDisclosureDetail->social_media_linkedin))
                                            <li><a href="https://www.linkedin.com/{{$informationDisclosureDetail->social_media_linkedin}}"><span class="fa fa-linkedin fa-2x"></span></a></li>
                                            @endif
                                            @if (!empty($informationDisclosureDetail->social_media_twitter))
                                            <li><a href="https://www.twitter.com/{{$informationDisclosureDetail->social_media_twitter}}"><span class="fa fa-twitter fa-2x"></span></a></li>
                                            @endif
                                            @if (!empty($informationDisclosureDetail->social_media_facebook))
                                            <li><a href="https://www.facebook.com/{{$informationDisclosureDetail->social_media_facebook}}"><span class="fa fa-facebook fa-2x"></span></a></li>
                                            @endif
                                        </ul>
                                        <div>
                                            <p>{!! $informationDisclosureDetail->body_info_disclosure_value !!}</p>
                                        </div>
                                        <div>
                                            @if(json_decode($informationDisclosureDetail->document_uri, true))
                                                @foreach (json_decode($informationDisclosureDetail->document_uri) as $item)
                                                <div>
                                                    <span class="file file--mime-application-pdf file--application-pdf">
                                                        <a href="{{$item}}" type="application/pdf;" target="_blank" rel="noopener">{{ basename($item) }}</a>
                                                    </span>
                                                </div>
                                                @endforeach
                                            @else
                                            <div>
                                                <span>
                                                    {{ __('information-disclosure-dfvn.no_attachments') }}
                                                </span>
                                            </div>
                                            @endif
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
