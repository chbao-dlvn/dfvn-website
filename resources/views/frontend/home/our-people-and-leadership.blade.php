@extends('layouts.app_dfvn_new')
@section('title', $page->seo_title ?? $page->name ?? 'Daiichi Life Fund Management Company')
@section('description', $page->seo_description ?? 'Daiichi Life Fund Management Company')
@section('keyword', $page->seo_keywords ?? 'Daiichi Life Fund Management Company')
@section('image', env('APP_URL') . $page?->image ?? 'Daiichi Life Fund Management Company')

@section('styles')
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
                                                    </ol>
                                                </nav>
                                            </div>
                                            <div class="ourpeople-submenu">
                                                <div class="container-custom">
                                                    <ul class="clearfix">
                                                        <li class="dropdown">
                                                            <a href="{{$lang}}/who-we-are/our-people-and-leadership"
                                                                title="{{ __('our-people-and-leadership.submenu_board_of_members') }}"
                                                                class="is-active">{{ __('our-people-and-leadership.submenu_board_of_members') }}</a>
                                                        </li>
                                                        <li class="dropdown">
                                                            <a href="{{$lang}}/who-we-are/our-people-and-leadership/executive-officers"
                                                                title="{{ __('our-people-and-leadership.submenu_executive_officers') }}">{{ __('our-people-and-leadership.submenu_executive_officers') }}</a>
                                                        </li>
                                                        <li class="dropdown">
                                                            <a
                                                                href="##">{{ __('our-people-and-leadership.submenu_team') }}</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div
                                                class="views-element-container block block-views block-views-blockleadership-list-block-1">
                                                <div class="people-list">
                                                    <div
                                                        class="js-view-dom-id-eec8b0f856272cb9f4cac8b85d534ede95c6b2ef52996bac2c0adf1891434260">
                                                        <table class="cols-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li> <img
                                                                                    src="/dfvn/sites/default/files/styles/our_people_260_x_290_/public/2023-08/MR%20QUAN_0.jpg?itok=Mmul3M53"
                                                                                    width="156" height="164"
                                                                                    alt="{{ __('our-people-and-leadership.president_daiichi_life_vn') }}"
                                                                                    typeof="foaf:Image">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h4>&nbsp;</h4>
                                                                            <h4>{{ __('our-people-and-leadership.president_name_daiichi_life_vn') }}
                                                                            </h4>
                                                                            <p>&nbsp;</p>
                                                                            <h6><em>{{ __('our-people-and-leadership.president_daiichi_life_vn') }}</em>
                                                                            </h6>
                                                                            <h6><em>{{ __('our-people-and-leadership.president_daiichi_life_vn_fund') }}</em>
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
                                                                                    src="/dfvn/sites/default/files/styles/our_people_260_x_290_/public/2023-08/Hai-san_1_0.jpg?itok=w79LBBZ9"
                                                                                    width="156" height="164"
                                                                                    alt="{{ __('our-people-and-leadership.ceo_daiichi_life_vn') }}"
                                                                                    typeof="foaf:Image">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h4>&nbsp;</h4>
                                                                            <h4>{{ __('our-people-and-leadership.ceo_name_daiichi_life_vn') }}
                                                                            </h4>
                                                                            <h6><br>&nbsp;</h6>
                                                                            <h6><em>{{ __('our-people-and-leadership.ceo_daiichi_life_vn') }}</em>
                                                                            </h6>
                                                                            <h4>&nbsp;</h4>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li>
                                                                                <img src="{{ Vite::asset('resources/frontend/images/who-we-are/Masato_Inagaki.png') }}"
                                                                                    width="156" height="164"
                                                                                    alt="{{ __('our-people-and-leadership.ceo_daiichi_life_vn') }}"
                                                                                    typeof="foaf:Image"
                                                                                    style="width: 156px; max-height: 164px; object-position: top; object-fit: cover;">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h4>&nbsp;</h4>
                                                                            <h4>{{ __('our-people-and-leadership.executive_vp_name') }}
                                                                            </h4>
                                                                            <h6><br>&nbsp;</h6>
                                                                            <h6><em>{{ __('our-people-and-leadership.executive_vp') }}</em>
                                                                            </h6>
                                                                            <h4>&nbsp;</h4>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li>
                                                                                <img src="{{ Vite::asset('resources/frontend/images/who-we-are/Yusuke_Sato.png') }}"
                                                                                    width="156" height="164"
                                                                                    alt="{{ __('our-people-and-leadership.ceo_daiichi_life_vn') }}"
                                                                                    typeof="foaf:Image"
                                                                                    style="width: 156px; max-height: 164px; object-position: top; object-fit: cover;">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h4>&nbsp;</h4>
                                                                            <h4>{{ __('our-people-and-leadership.leadership_member_name') }}
                                                                            </h4>
                                                                            <h6><br>&nbsp;</h6>
                                                                            <h6><em>{{ __('our-people-and-leadership.leadership_member_position') }}</em>
                                                                            </h6>
                                                                            <h4>&nbsp;</h4>
                                                                            <p>&nbsp;</p>
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-image views-align-left">
                                                                        <ul>
                                                                            <li>
                                                                                <img src="/dfvn/sites/default/files/styles/our_people_260_x_290_/public/2024-06/MR%20TRAN%20CHAU%20DANH%202_0.png?itok=Ow44r8vC"
                                                                                    width="156" height="164"
                                                                                    alt="{{ __('our-people-and-leadership.ceo_daiichi_life_vn') }}"
                                                                                    typeof="foaf:Image"
                                                                                    style="width: 156px; max-height: 164px; object-position: top; object-fit: cover;">
                                                                            </li>
                                                                        </ul>
                                                                    </td>
                                                                    <td
                                                                        class="views-field views-field-field-leadership-summary views-align-left">
                                                                        <div class="people-info">
                                                                            <h4>&nbsp;</h4>
                                                                            <h4>{{ __('our-people-and-leadership.fund_management_ceo_name') }}
                                                                            </h4>
                                                                            <h6><br>&nbsp;</h6>
                                                                            <h6><em>{{ __('our-people-and-leadership.fund_management_ceo') }}</em>
                                                                            </h6>
                                                                            <h4>&nbsp;</h4>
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
