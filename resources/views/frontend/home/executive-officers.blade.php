@extends('layouts.app_dfvn_new')
@section('title', $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company')
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL') . $page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
    <link rel="stylesheet" media="all" href="/dfvn/core/themes/stable/css/views/views.module.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-wealthcreation/manageaccount-atalance.css">
    <link rel="stylesheet" media="all" href="/dfvn/themes/dfvn/css/dfvn-whoweare/our-people.css">
@endsection

@section('js')
@endsection

@section('content')
    <section id="block-ourpeopleandleadershipheaderbanneren" class="settings-tray-editable"
        data-drupal-settingstray="editable">
        <div class="banner banner-ourpeopleleadership">
            <div class="long-banner">
                <div> <img
                        src="/dfvn/sites/default/files/styles/slideshow/public/2019-09/banner-ourpeople.jpg?itok=HG_m6uVy"
                        width="1920" height="897" alt="banner-people" typeof="foaf:Image">
                </div>
            </div>
            <div>
                <div class="banner-body">
                    <h1>{{ __('our-people-and-leadership.title') }}</h1>
                </div>
            </div>
        </div>
    </section>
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
                                            <div class="block block-system block-system-breadcrumb-block">
                                                <nav class="breadcrumb" role="navigation"
                                                    aria-labelledby="system-breadcrumb">
                                                    <ol class="breadcrumb">
                                                        <li class="breadcrumb-item">
                                                            <a
                                                                href="{{$lang}}">{{ __('our-people-and-leadership.breadcrumb_home') }}</a>
                                                        </li>
                                                        <li class="breadcrumb-item">
                                                            <a
                                                                href="{{$lang}}/who-we-are/about-us">{{ __('our-people-and-leadership.breadcrumb_about_us') }}</a>
                                                        </li>
                                                        <li class="breadcrumb-item">
                                                            <a
                                                                href="{{$lang}}/who-we-are/our-people-and-leadership">{{ __('our-people-and-leadership.breadcrumb_our_people') }}</a>
                                                        </li>
                                                        <li class="breadcrumb-item">
                                                            <a
                                                                href="{{$lang}}/who-we-are/our-people-and-leadership/executive-officers">{{ __('our-people-and-leadership.breadcrumb_executive_officers') }}</a>
                                                        </li>
                                                    </ol>
                                                </nav>
                                            </div>
                                            <div class="ourpeople-submenu">
                                                <div class="container-custom">
                                                    <ul class="clearfix">
                                                        <li class="dropdown">
                                                            <a href="{{$lang}}/who-we-are/our-people-and-leadership"
                                                                title="{{ __('our-people-and-leadership.submenu_board_of_members') }}">{{ __('our-people-and-leadership.submenu_board_of_members') }}</a>
                                                        </li>
                                                        <li class="dropdown">
                                                            <a href="{{$lang}}/who-we-are/our-people-and-leadership/executive-officers"
                                                                title="{{ __('our-people-and-leadership.submenu_executive_officers') }}"
                                                                class="is-active">{{ __('our-people-and-leadership.submenu_executive_officers') }}</a>
                                                        </li>
                                                        <li class="dropdown">
                                                            <a href="##">Team</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div
                                                class="views-element-container block block-views block-views-blockleadership-list-eo-block-1">
                                                <div class="people-list">
                                                    <div
                                                        class="js-view-dom-id-510ecdd3a1cba427884af4f6d992f62c3650f88baf773087b38af739dd2d4010">
                                                        <table class="cols-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li> <img
                                                                                    src="{{ Vite::asset('resources/frontend/images/who-we-are/Tran_Chau_Danh.png') }}"
                                                                                    width="156" height="164"
                                                                                    alt="Investment Director"
                                                                                    typeof="foaf:Image">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h6>&nbsp;</h6>
                                                                            <h4>{{ __('our-people-and-leadership.chief_executive_officer_name') }}
                                                                            </h4>
                                                                            <h6>{{ __('our-people-and-leadership.chief_executive_officer') }}
                                                                            </h6>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li> <img
                                                                                    src="/dfvn/sites/default/files/styles/our_people_260_x_290_/public/2023-06/MicrosoftTeams-image%20%2831%29.png?itok=FAw346Uk"
                                                                                    width="156" height="164"
                                                                                    alt="Investment Director"
                                                                                    typeof="foaf:Image">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h6>&nbsp;</h6>
                                                                            <h4>{{ __('our-people-and-leadership.director_of_investment_name') }}
                                                                            </h4>
                                                                            <h6>{{ __('our-people-and-leadership.director_of_investment') }}
                                                                            </h6>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li> <img
                                                                                    src="/dfvn/sites/default/files/styles/our_people_260_x_290_/public/2024-02/KIDA%20SAN.jpg?itok=jWn6TrjM"
                                                                                    width="156" height="164" alt="KIDA SAN"
                                                                                    typeof="foaf:Image">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h6>&nbsp;</h6>
                                                                            <h4>{{ __('our-people-and-leadership.head_of_corporate_planning_and_risk_management_name') }}
                                                                            </h4>
                                                                            <h6>{{ __('our-people-and-leadership.head_of_corporate_planning_and_risk_management') }}
                                                                            </h6>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>

                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li> <img
                                                                                    src="{{ Vite::asset('resources/frontend/images/who-we-are/Tran_Thi_Anh_Tram.png') }}"
                                                                                    width="156" height="164"
                                                                                    alt="Investment Director"
                                                                                    typeof="foaf:Image">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h6>&nbsp;</h6>
                                                                            <h4>{{ __('our-people-and-leadership.senior_manager_fund_management_operations_name') }}
                                                                            </h4>
                                                                            <h6>{{ __('our-people-and-leadership.senior_manager_fund_management_operations') }}
                                                                            </h6>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li> <img
                                                                                    src="{{ Vite::asset('resources/frontend/images/who-we-are/Pham_Ngoc_Minh_Thu.png') }}"
                                                                                    width="156" height="164"
                                                                                    alt="Investment Director"
                                                                                    typeof="foaf:Image">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h6>&nbsp;</h6>
                                                                            <h4>{{ __('our-people-and-leadership.senior_manager_legal_name') }}
                                                                            </h4>
                                                                            <h6>{{ __('our-people-and-leadership.senior_manager_legal') }}
                                                                            </h6>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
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
