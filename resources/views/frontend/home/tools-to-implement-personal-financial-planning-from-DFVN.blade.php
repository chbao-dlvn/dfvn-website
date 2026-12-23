@extends('layouts.app_dfvn_new')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company' )
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL').$page?->image ?? 'Daiichi Life Fund Management Company')  

@section('styles')
<link rel="stylesheet" media="all" href="/dfvn/core/modules/layout_discovery/layouts/twocol/twocol.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/components/main-content.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/investment-consulting.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/learningtoinvestdetail.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/financiabasicsdetail.css">
<link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-learningtoinvest/openendeddetail.css">
@endsection

@section('js')
@endsection

@section('content')
<div id="main-wrapper" class="layout-main-wrapper layout-container clearfix">
    <div id="main" class="layout-main clearfix">
        @include('layouts/common/learning-to-invest/dfvn-breadcrumb')
        <main id="content" class="column main-content" role="main">
            <section class="section">
                <div>
                    <div id="block-dfvn-content" class="block block-system block-system-main-block container-custom">
                        <div class="content">
                            <div data-history-node-id="151" class="layout layout--twocol">
                                <div class="layout__region layout__region--top">
                                    <div>{{ __('tools-to-implement-personal-financial-planning-from-DFVN.basic_knowledge') }}</div>
                                </div>
                                <div class="layout__region layout__region--first">
                                    <div>
                                        <h2>
                                            {{ __('tools-to-implement-personal-financial-planning-from-DFVN.title') }}
                                        </h2>
                                    </div>
                                    <div>
                                        <p>{{ __('tools-to-implement-personal-financial-planning-from-DFVN.start_plan') }}</p>
                                        <table border="1" cellpadding="1" cellspacing="1">
                                            <tbody style="background-color: lightgreen;">
                                                <tr>
                                                    <td class="text-align-justify" style="font-size: 16px;">
                                                        {!! __('tools-to-implement-personal-financial-planning-from-DFVN.investment_program') !!}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div><a href="{{$lang}}/who-we-are/contact-us">{{ __('tools-to-implement-personal-financial-planning-from-DFVN.contact_us') }}</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @include('layouts/common/learning-to-invest/dfvn-financial-basics-menu-left')
                </div>
            </section>
        </main>
    </div>
</div>
@endsection
