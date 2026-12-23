@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-otherpages/otherpages.css">
@endsection

@section('js')
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        <main id="content" class="column main-content" role="main">
            <section class="other-content">
                <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                    <div class="content">
                        <div class="layout layout--onecol">
                            <div class="layout__region layout__region--content">
                                <div class="content">
                                    <div class="block-region-content">
                                        <div class="block block-system block-system-breadcrumb-block">
                                            <nav class="breadcrumb" role="navigation" aria-labelledby="system-breadcrumb">
                                                <ol class="breadcrumb">
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}">{{ __('disclaimers.breadcrumb_home') }}</a>
                                                    </li>
                                                    <li class="breadcrumb-item">
                                                        <a href="{{$lang}}/disclaimers">{{ __('disclaimers.breadcrumb_disclaimers') }}</a>
                                                    </li>
                                                </ol>
                                            </nav>
                                        </div>
                                        <div class="block block-block-content block-block-content2d9655de-d425-4dff-ae51-a651af646bf2">
                                            <div class="content">
                                                <div class="content-basic">
                                                    <div>
                                                        <h2>{{ __('disclaimers.title') }}</h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="disclaimers">
                                            <div class="block block-block-content block-block-content88b96489-896c-41e3-9e95-9c3b69263500">
                                                <div class="content">
                                                    <div class="content-basic">
                                                        <div>
                                                            <p>{{ __('disclaimers.content_1') }}</p>
                                                            <p>{{ __('disclaimers.content_2') }}</p>
                                                            <p>{{ __('disclaimers.content_3') }}</p>
                                                        </div>
                                                    </div>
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
