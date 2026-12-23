<?php
$listMenu = [];
if ($menus){
    foreach ($menus as $key => $menu){
        $t = [];
        if (!empty($menu)){
            foreach ($menu as $i => $j){
                $temp = [
                    'name' => $i,
                    $j
                ];
                array_push($t, $temp);
            }
        }
        $temp = [
            [
                'name' => explode('_', $key)[0],
                'slug' => explode('_', $key)[1],
                'id' => explode('_', $key)[2],
            ],
            $t
        ];

        array_push($listMenu, $temp);
    }
}

?>
<header>
    <!-- menu desktop -->
    <div class="d-none d-lg-block">
        <!-- top menu -->
        <div class="main-header-top-area bg-color-0">
            <div class="top-header-area">
                <div class="content-top-menu">
                    <div class="top-header-content-left">
                        <a class="custom-a" rel="nofollow" target="_blank" href="https://e.daiichilife.com.vn/?lang=vi">Mua bảo hiểm trực tuyến</a><span class="mx-1 mx-xl-2">|</span>
                        <a class="custom-a" href="{{ route('frontend.contact', ['contact' => Lang::get('routes.contact')]).'#mang-luoi' }}">Mạng lưới văn phòng</a><span class="mx-1 mx-xl-2">|</span>
                        <a class="custom-a" href="{{ route('frontend.info_quy', ['thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu')]) }}">Lãi suất sản phẩm</a>
                    </div>
                    <div class="top-header-content-right">
                        <p class="m-0">
                            <a class="custom-a svg-secondary-stroke" href="tel:{!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}">
                                @include('frontend/partials/svg/phone')
                                {!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}</a><span class="mx-1 mx-xl-2">|</span>

                            <a class="custom-a svg-secondary-stroke" href="mailto:{!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}">
                                @include('frontend/partials/svg/email')
                                {!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}</a><span class="mx-1 mx-xl-2">|</span>

                            @include('layouts.common.switch_lang') <span class="mx-1 mx-xl-2">|</span>
                            <a class="custom-a cursor-pointer icon-search" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearchAdvance"
                               aria-controls="offcanvasTop">@include('frontend/partials/svg/search-menu')</a>
                        </p>

                        <span class="mx-1 mx-xl-2">|</span>
                        <div class="toogle-dark-mode">
                            <div class="one-quarter" id="switch">
                                <input type="checkbox" class="checkbox" id="dark_mode_checkbox" />
                                <label class="label" for="dark_mode_checkbox" id="switch_mode_label">
                                    <span class="moon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--mdi" width="20" height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path fill="currentColor" d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z"></path></svg>
                                    </span>
                                    <span class="sun">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--system-uicons" width="20" height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21"><g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2" opacity=".3"></path><g transform="translate(-210 -1)"><path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path><circle cx="220.5" cy="11.5" r="4"></circle><path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path></g></g></svg>
                                    </span>
                                    <div class="ball" id="ball"></div>
                                </label>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- end top menu -->

        <!-- main menu -->
        <div class="main-header-area desk bg-color-2">
            <div class="classy-nav-container">
                <nav class="classy-navbar">
                    <a class="nav-brand" href="{{ route('frontend.home') }}">
                        <img width="auto" height="auto" alt="main logo" src="{!! getSetting('menu_logo',['value' => '/static/main-logo-menu.svg']) !!}">
{{--                        @include('frontend/partials/svg/main-logo-menu')--}}
                        @include('frontend/partials/svg/sub-logo')
                    </a>
                    <ul id="nav" class="main">
                        @if(!empty($listMenu))
                            <li class="cn-dropdown-item has-down item-menu">
                            <a class="main custom-a text-color-only-dark" href="{{ route('frontend.GPBH_index',['giai_phap_bao_hiem' => \Illuminate\Support\Facades\Lang::get('routes.giai_phap_bao_hiem')]) }}">Giải pháp bảo hiểm
                                @include('frontend/partials/svg/chevron-down')
                            </a>
                            <div class="dropdown">
                                <div class="swap-dropdown">
                                    <div class="tab">
                                        <div class="tab__list">
                                            @foreach($listMenu as $k => $value)
                                                <div class="tab__item {{ count($listMenu) == $k +1 ? 'last':'' }}">
                                                    <a class="custom-a" href="{{ route('frontend.listing',
                                                           ['cateSlug' => $value[0]['slug'], 'cateId' => $value[0]['id']]).'?flow=nav' }}">
                                                        {{ $value[0]['name'] }}
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="tab__content">
                                            <div class="tab__content-item tab">
                                                <div class="tab__list">
                                                    @if($listMenu[0][1][0]['name'])
                                                        <div class="tab__item lv2">
                                                            <a>
                                                                <lord-icon class="me-2"
                                                                           src="{{ url('vendor/lordicon/bonds.json')}}"
                                                                           trigger="hover"
                                                                           target=".lv2"
                                                                           colors="primary:#121331,secondary:#de181f"
                                                                           colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                           style="width:28px;height:28px">
                                                                </lord-icon>
                                                                {{ $listMenu[0][1][0]['name'] }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                    @if(isset($listMenu[0][1][1]['name']))
                                                        <div class="tab__item lv2">
                                                            <a>
                                                                <lord-icon class="me-2"
                                                                           src="{{ url('vendor/lordicon/omnichannel.json')}}"
                                                                           trigger="hover"
                                                                           target=".lv2"
                                                                           colors="primary:#121331,secondary:#de181f"
                                                                           colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                           style="width:28px;height:28px">
                                                                </lord-icon>
                                                                {{ $listMenu[0][1][1]['name'] }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="tab__content">
                                                    <div class="tab__content-item">
                                                        <ul>
                                                            @if(!empty($listMenu[0][1][0][0]))
                                                                @foreach($listMenu[0][1][0][0] as $j => $v)
                                                                    <li class="{{ count($listMenu[0][1][0][0]) === $j+1 ? 'last':'' }}">
                                                                        <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[0][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[0][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                            @include('frontend/partials/svg/double-chevron-menu')
                                                                            {{ $v->name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            @endif
                                                        </ul>
                                                    </div>
                                                    <div class="tab__content-item">
                                                        <ul>
                                                            @if(!empty($listMenu[0][1][1][0]))
                                                                @foreach($listMenu[0][1][1][0] as $j => $v)
                                                                    <li class="{{ count($listMenu[0][1][1][0]) === $j+1 ? 'last':'' }}">
                                                                        <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[0][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[0][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                            @include('frontend/partials/svg/double-chevron-menu')
                                                                            {{ $v->name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab__content-item tab">
                                                <div class="tab__list">
                                                    @if(isset($listMenu[1][1][0]['name']))
                                                        <div class="tab__item lv2">
                                                            <a>
                                                                <lord-icon class="me-2"
                                                                           src="{{ url('vendor/lordicon/wired-outline-1218-medical-report.json')}}"
                                                                           trigger="hover"
                                                                           target=".lv2"
                                                                           colors="primary:#121331,secondary:#de181f"
                                                                           colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                           style="width:28px;height:28px">
                                                                </lord-icon>
                                                                {{ $listMenu[1][1][0]['name'] }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][1]['name']))
                                                        <div class="tab__item lv2">
                                                            <a>
                                                                <lord-icon class="me-2"
                                                                           src="{{ url('vendor/lordicon/wired-outline-1255-first-aid-kit.json')}}"
                                                                           trigger="hover"
                                                                           target=".lv2"
                                                                           colors="primary:#121331,secondary:#de181f"
                                                                           colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                           style="width:28px;height:28px">
                                                                </lord-icon>
                                                                {{ $listMenu[1][1][1]['name'] }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][2]['name']))
                                                        <div class="tab__item lv2">
                                                            <a>
                                                                <lord-icon class="me-2"
                                                                           src="{{ url('vendor/lordicon/wired-outline-723-virus.json')}}"
                                                                           trigger="hover"
                                                                           target=".lv2"
                                                                           colors="primary:#121331,secondary:#de181f"
                                                                           colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                           style="width:28px;height:28px">
                                                                </lord-icon>

                                                                {{ $listMenu[1][1][2]['name'] }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][3]['name']))
                                                        <div class="tab__item lv2">
                                                            <a>
                                                                <lord-icon class="me-2"
                                                                           src="{{ url('vendor/lordicon/wired-outline-1225-electrocardiogram.json')}}"
                                                                           trigger="hover"
                                                                           target=".lv2"
                                                                           colors="primary:#121331,secondary:#de181f"
                                                                           colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                           style="width:28px;height:28px">
                                                                </lord-icon>
                                                                {{ $listMenu[1][1][3]['name'] }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][4]['name']))
                                                        <div class="tab__item lv2">
                                                            <a>
                                                                <lord-icon class="me-2"
                                                                           src="{{ url('vendor/lordicon/wired-outline-999-money-check.json')}}"
                                                                           trigger="hover"
                                                                           target=".lv2"
                                                                           colors="primary:#121331,secondary:#de181f"
                                                                           colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                           style="width:28px;height:28px">
                                                                </lord-icon>
                                                                {{ $listMenu[1][1][4]['name'] }}
                                                            </a>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="tab__content">
                                                    @if(isset($listMenu[1][1][0][0]))
                                                        <div class="tab__content-item">
                                                        <ul>
                                                            @foreach($listMenu[1][1][0][0] as $j => $v)
                                                                <li class="{{ count($listMenu[1][1][0][0]) === $j+1 ? 'last':'' }}">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                            'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                            'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                            'postSlug' => $v->alias,
                                                                            'postId' => $v->id
                                                                        ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/double-chevron-menu')
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][1][0]))
                                                        <div class="tab__content-item">
                                                        <ul>
                                                            @foreach($listMenu[1][1][1][0] as $j => $v)
                                                                <li class="{{ count($listMenu[1][1][1][0]) === $j+1 ? 'last':'' }}">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                            'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                            'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                            'postSlug' => $v->alias,
                                                                            'postId' => $v->id
                                                                        ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/double-chevron-menu')
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][2][0]))
                                                        <div class="tab__content-item">
                                                            <ul>
                                                                @foreach($listMenu[1][1][2][0] as $j => $v)
                                                                    <li class="{{ count($listMenu[1][1][2][0]) === $j+1 ? 'last':'' }}">
                                                                        <a href="{{ route('frontend.post_detail', [
                                                                        'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                        'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                        'postSlug' => $v->alias,
                                                                        'postId' => $v->id
                                                                    ]).'?flow=nav' }}">
                                                                            @include('frontend/partials/svg/double-chevron-menu')
                                                                            {{ $v->name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][3][0]))
                                                        <div class="tab__content-item">
                                                            <ul>
                                                                @foreach($listMenu[1][1][3][0] as $j => $v)
                                                                    <li class="{{ count($listMenu[1][1][3][0]) === $j+1 ? 'last':'' }}">
                                                                        <a href="{{ route('frontend.post_detail', [
                                                                    'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                    'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                    'postSlug' => $v->alias,
                                                                    'postId' => $v->id
                                                                ]).'?flow=nav' }}">
                                                                            @include('frontend/partials/svg/double-chevron-menu')
                                                                            {{ $v->name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                    @if(isset($listMenu[1][1][4][0]))
                                                        <div class="tab__content-item">
                                                            <ul>
                                                                @foreach($listMenu[1][1][4][0] as $j => $v)
                                                                    <li class="{{ count($listMenu[1][1][4][0]) === $j+1 ? 'last':'' }}">
                                                                        <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                            @include('frontend/partials/svg/double-chevron-menu')
                                                                            {{ $v->name }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="tab__content-item">
                                                <ul>
                                                    @if(isset($listMenu[2][1][0][0]))
                                                        @foreach($listMenu[2][1][0][0] as $j => $v)
                                                            <li class="{{ count($listMenu[2][1][0][0]) === $j+1 ? 'last':'' }}">
                                                                <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[2][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[2][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                    @include('frontend/partials/svg/double-chevron-menu')
                                                                    {{ $v->name }}
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex dropdown-bottom justify-content-around">
                                        <a class="d-flex align-item-center a-tinhphi" href="{{ route('frontend.calculate_tool', ['calculate_tool' => Lang::get('routes.calculate_tool')]) }}">
                                            <lord-icon
                                                src="{{ url('vendor/lordicon/calculator.json')}}"
                                                trigger="hover"
                                                target=".align-item-center"
                                                colors="primary:#121331,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:28px;height:28px">
                                            </lord-icon>
                                            Lập kế hoạch bảo hiểm

                                            <div class="ms-2">@include('frontend/partials/svg/hightline')</div>
                                        </a>
                                        <a target="_blank" class="d-flex align-item-center" href="https://e.daiichilife.com.vn/?lang=vi">
                                            <lord-icon
                                                src="{{ url('vendor/lordicon/wired-outline-1359-online-shopping.json')}}"
                                                trigger="hover"
                                                target=".align-item-center"
                                                colors="primary:#121331,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:28px;height:28px">
                                            </lord-icon>
                                             Mua bảo hiểm trực tuyến
                                        </a>
                                        <a class="d-flex align-item-center" href="{{route('frontend.tuyensinh', ['tuyensinh' => Lang::get('routes.tuyensinh')])}}">
                                            <lord-icon
                                                src="{{ url('vendor/lordicon/study-graduation.json')}}"
                                                trigger="hover"
                                                target=".align-item-center"
                                                colors="primary:#121331,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:28px;height:28px">
                                            </lord-icon>
                                             Chương trình ưu tiên tuyển sinh
                                        </a>
                                        <a class="d-flex align-item-center" href="{{ route('frontend.info_quy', ['thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu')]) }}">
                                            <lord-icon
                                                src="{{ url('vendor/lordicon/receipt.json')}}"
                                                trigger="hover"
                                                target=".align-item-center"
                                                colors="primary:#121331,secondary:#de181f"
                                                colors-hover="primary:#ffffff,secondary:#ffffff"
                                                style="width:28px;height:28px">
                                            </lord-icon>
                                            Thông tin các quỹ đầu tư
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endif
                        <li class="cn-dropdown-item has-down item-menu item-small">
                            <a class="main custom-a text-color-only-dark" href="{{ route('frontend.cs', ['cs' => \Illuminate\Support\Facades\Lang::get('routes.cs')]) }}">Dịch vụ khách hàng
                                @include('frontend/partials/svg/chevron-down')
                            </a>
                            <div class="dropdown dropdown-small">
                                <div class="swap-dropdown">
                                    <ul>
                                        <li><a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/utilities/policy-payment-la">Đóng phí bảo hiểm</a></li>
                                        <li><a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/utilities/claim-guide">Giải quyết quyền lợi bảo hiểm</a></li>
                                        <li><a target="_blank" href="/dich-vu-19/danh-sach-bao-lanh-vien-phi-2342">Dịch vụ bảo lãnh viện phí</a></li>
                                        <li><a href="{{ route('frontend.contact', ['contact' => Lang::get('routes.contact')]).'#mang-luoi' }}">Mạng lưới văn phòng</a></li>
                                        <li><a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/utilities/policy-trans">Giao dịch hợp đồng</a></li>
                                        <li><a target="_blank" href="https://kh.daiichilife.com.vn/point">Điểm thưởng "Gắn bó dài lâu"</a></li>
                                        <li class="last-child"><a target="_blank" href="https://kh.daiichilife.com.vn/utilities">Dịch vụ và tiện ích khác</a></li>
                                    </ul>
                                </div>

                            </div>
                        </li>
                        <li class="cn-dropdown-item has-down item-menu item-small">
                            <a class="main custom-a text-color-only-dark" href="{{ route('frontend.post', ['cateSlug' => 'tin-tuc']) }}">Tin tức
                                @include('frontend/partials/svg/chevron-down')
                            </a>
                            <div class="dropdown dropdown-small">
                                <div class="swap-dropdown">
                                    <ul>
                                        <li><a href="{{ route('frontend.listing', ['cateSlug' => 'hoat-dong-kinh-doanh','cateId' => 15]) }}">Hoạt động kinh doanh</a></li>
                                        <li><a href="{{ route('frontend.listing', ['cateSlug' => 'hoat-dong-cong-dong','cateId' => 16]) }}">Hoạt động cộng đồng</a></li>
                                        <li><a href="{{ route('frontend.listing', ['cateSlug' => 'thong-bao','cateId' => 17]) }}">Thông báo</a></li>
                                        <li class="last-child"><a href="{{ route('frontend.listing', ['cateSlug' => 'ban-tin-khach-hang','cateId' => 21]) }}">Bản tin khách hàng</a></li>
                                    </ul>
                                </div>

                            </div>
                        </li>
                        <li class="cn-dropdown-item has-down item-menu item-small">
                            <a class="main custom-a text-color-only-dark" href="{{ route('frontend.tuyendung', ['tuyendung' => Lang::get('routes.tuyendung')]) }}">Tuyển dụng
                                @include('frontend/partials/svg/chevron-down')
                            </a>
                            <div class="dropdown dropdown-small">
                                <div class="swap-dropdown">
                                    <ul>
                                        <li><a href="{{ route('frontend.tuyendung', ['tuyendung' => Lang::get('routes.tuyendung')]) }}">Môi trường làm việc</a></li>
{{--                                        <li class="last-child"><a href="{{ route('frontend.tuyendung_listing', ['tuyendung_listing' => Lang::get('routes.tuyendung_listing')]) }}">Cơ hội nghề nghiệp</a></li>--}}

                                        <li class="{{getSetting('global_vieclam_ldp') == 0 ? 'last-child' : '' }}"><a href="{{ route('frontend.tuyendung_listing', ['tuyendung_listing' => Lang::get('routes.tuyendung_listing')]) }}">Cơ hội nghề nghiệp</a></li>
                                        @if((int) getSetting('global_vieclam_ldp') == 1)
                                            <li class="last-child"><a href="{{ route('frontend.tuyendung_landing_page', ['tuyendung_landing_page' => Lang::get('routes.tuyendung_landing_page')]) }}">Chương trình Thực tập sinh</a></li>
                                        @endif
                                    </ul>
                                </div>

                            </div>
                        </li>
                        <li class="cn-dropdown-item has-down item-menu item-small">
                            <a class="main custom-a text-color-only-dark" href="{{ route('frontend.about', ['about'=> Lang::get('routes.about')]) }}">Giới thiệu
                                @include('frontend/partials/svg/chevron-down')
                            </a>
                            <div class="dropdown dropdown-small">
                                <div class="swap-dropdown">
                                    <ul>
                                        <li><a href="{{ route('frontend.tap_doan', ['tap_doan' => Lang::get('routes.tap_doan')]) }}">Tập đoàn Daiichi Life</a></li>
                                        <li><a href="{{ route('frontend.about', ['about'=> Lang::get('routes.about')]) }}">Daiichi Life Việt Nam</a></li>
                                        <li><a href="{{ route('frontend.dfvn', ['dfvn' => Lang::get('routes.dfvn')]) }}">Daiichi Life Vietnam Fund<br> Management - DFVN</a></li>
                                        <li><a href="{{ route('frontend.thanh_tuu', ['thanh_tuu' => Lang::get('routes.thanh_tuu')]) }}">Thành tựu và Giải thưởng</a></li>
                                        <li><a href="{{ route('frontend.listing', ['cateSlug' => 'bao-cao-tai-chinh','cateId' => 32]) }}">Báo cáo tài chính</a></li>
                                        <li class="last-child">
                                            <a href="{{ route('frontend.quy_vi_cuoc_song_tuoi_dep', ['quy_vi_cuoc_song_tuoi_dep'=> Lang::get('routes.quy_vi_cuoc_song_tuoi_dep')]) }}">
                                                Quỹ Vì cuộc sống tươi đẹp
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                            </div>
                        </li>
                    </ul>
                    <div class="connect-swap d-flex">
                        <a target="_blank" rel="nofollow" href="https://d-success.daiichilife.com.vn/" class="connect-btn">
                            <div class="media media-1 body-color-dark">
                                <div class="img align-self-center">
                                    @include('frontend/partials/svg/success')
                                </div>
                                <div class="media-body align-self-center">
                                    <span class="m-0">Dành cho Tư vấn Tài chính</span>
                                    <p>Daiichi Success</p>
                                </div>
                            </div>
                        </a>
                        <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/" class=" connect-btn">
                            <div class="media connect media-2 bg-dark">
                                <div class="img align-self-center">
                                    @include('frontend/partials/svg/connect')
                                </div>
                                <div class="media-body align-self-center">
                                    <span class="m-0">Dành cho Khách hàng</span>
                                    <p>Daiichi Connect</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
        <!-- main menu -->
    </div>

    <!-- end menu desktop -->

    <!-- menu moble -->
    <div class="d-block d-lg-none menu-mobile">
        <div class="main-header-top-area bg-color-0">
            <div class="top-header-area">
                <div class="content-top-menu">
                    <div class="top-header-content-left">
                        <a class="custom-a" rel="nofollow" target="_blank" href="https://e.daiichilife.com.vn/?lang=vi">Mua bảo hiểm trực tuyến</a><span class="mx-1 mx-xl-2">|</span>
                        <a class="custom-a" href="{{ route('frontend.contact', ['contact' => Lang::get('routes.contact')]).'#mang-luoi' }}">Mạng lưới văn phòng</a>
                    </div>
                    <div class="top-header-content-right">
                        <p class="m-0 d-flex align-items-center">
                            <a class="icon-phone svg-title-fill-stroke" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSupport1"
                               aria-controls="offcanvasSupport">
                                @include('frontend/partials/svg/sp')
                            </a>
                            <div class="offcanvas offcanvas-end" data-bs-scroll="true" data-bs-backdrop="false"
                                 tabindex="-1" id="offcanvasSupport1" aria-labelledby="offcanvasSupport1">
                                <div class="list-icon">
                                    <a href="tel:{!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}" class="item">@include('frontend/partials/svg/phone-sp')</a>
                                    <a href="mailto:{!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}" class="item">@include('frontend/partials/svg/mail-sp')</a>
                                    <div class="item">@include('frontend/partials/svg/chat-sp')</div>
                                </div>
                            </div>
                            <span class="mx-1 mx-xl-2">|</span>
                            <a class="custom-a cursor-pointer icon-search" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearchAdvance"
                               aria-controls="offcanvasTop">@include('frontend/partials/svg/search-menu')</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="main-header-area m-menu bg-color-2">
            <div class="classy-nav-container light left breakpoint-on">
                <nav class="classy-navbar justify-content-between">

                    <a class="nav-brand" href="{{ route('frontend.home') }}">
                        {{--                        @include('frontend/partials/svg/main-logo-menu')--}}
                        <div class="main-logo">
                            <img width="auto" height="auto" alt="main logo" src="{!! getSetting('menu_logo',['value' => '/static/main-logo-menu.svg']) !!}">
{{--                            @include('frontend/partials/svg/main-logo-menu')--}}
                        </div>
                        <div class="sub-logo primary-fill">@include('frontend/partials/svg/sub-logo')</div>
                    </a>

                    <div class="d-flex align-items-center">
                        <div class="connect-swap s-menu d-flex justify-content-around">
                            <a target="_blank" rel="nofollow" href="https://d-success.daiichilife.com.vn/" class=" connect-btn me-2">
                                <div class="media">
                                    <div class="img align-self-center">
                                        @include('frontend/partials/svg/success')
                                    </div>
                                    <div class="media-body d-grid align-self-center px-2">
                                        <span class="m-0">Dành cho Tư vấn Tài chính</span>
                                        <p>Daiichi Success</p>
                                    </div>
                                </div>
                            </a>
                            <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/" class=" connect-btn">
                                <div class="media connect">
                                    <div class="img align-self-center">
                                        @include('frontend/partials/svg/connect')
                                    </div>
                                    <div class="media-body d-grid align-self-center px-2">
                                        <span class="m-0">Dành cho Khách hàng</span>
                                        <p>Daiichi Connect</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="d-flex icon-top align-items-center">

                            <a class="icon-phone svg-title-fill-stroke" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSupport" aria-controls="offcanvasSupport">
                                @include('frontend/partials/svg/sp')
                            </a>
                            <div class="offcanvas offcanvas-start" data-bs-scroll="true" data-bs-backdrop="false"
                                 tabindex="-1" id="offcanvasSupport" aria-labelledby="offcanvasSupport">
                                <div class="list-icon">
                                    <a href="tel:{!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}" class="item">@include('frontend/partials/svg/phone-sp')</a>
                                    <a href="mailto:{!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}" class="item">@include('frontend/partials/svg/mail-sp')</a>
                                    <a href="{!! route('frontend.contact', ['contact' => Lang::get('routes.contact')]).'#mang-luoi"' !!}" class="item">@include('frontend/partials/svg/chat-sp')</a>
                                </div>
                            </div>

                            <a class="icon-phone svg-title-stroke" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSearchAdvance"
                               aria-controls="offcanvasTop">
                                @include('frontend/partials/svg/search-menu-m')
                            </a>

                            <div class="classy-navbar-toggler" data-bs-toggle="offcanvas" data-bs-target="#offcanvasTop" aria-controls="offcanvasTop">
                                <span class="navbarToggler svg-secondary-fill svg-secondary-stroke">
                                    <span class="btn-toggler">@include('frontend/partials/svg/navbar-toggler')</span>
                                    <span class="toggle-close">@include('frontend/partials/svg/close')</span>
                                </span>
                            </div>
                        </div>
                    </div>


                    <div class="offcanvas offcanvas-top" data-bs-backdrop="false" id="offcanvasTop" aria-labelledby="offcanvasTopLabel">
                        <div class="offcanvas-body">
                            <div class="connect-swap m-menu d-flex mb-3 justify-content-between">
                                <a target="_blank" rel="nofollow" href="https://d-success.daiichilife.com.vn/" class=" connect-btn">
                                    <div class="media">
                                        <div class="img align-self-center">
                                            @include('frontend/partials/svg/success')
                                        </div>
                                        <div class="media-body d-grid align-self-center px-2">
                                            <span class="m-0">Dành cho Tư vấn Tài chính</span>
                                            <p>Daiichi Success</p>
                                        </div>
                                    </div>
                                </a>
                                <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/" class=" connect-btn">
                                    <div class="media connect">
                                        <div class="img align-self-center">
                                            @include('frontend/partials/svg/connect')
                                        </div>
                                        <div class="media-body d-grid align-self-center px-2">
                                            <span class="m-0">Dành cho Khách hàng</span>
                                            <p>Daiichi Connect</p>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="accordion accordion-flush" id="accordionFlushExample">
                                @if(!empty($listMenu))
                                    <div class="accordion-item">
                                        <p class="accordion-header position-relative" id="flush-heading1">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#flush-collapse1" aria-expanded="false" aria-controls="flush-collapse1">
                                            </button>
                                            <a href="{{ route('frontend.GPBH_index',['giai_phap_bao_hiem' => \Illuminate\Support\Facades\Lang::get('routes.giai_phap_bao_hiem')]) }}">Giải pháp bảo hiểm</a>
                                        </p>
                                        <div id="flush-collapse1" class="accordion-collapse collapse" aria-labelledby="flush-heading1"
                                             data-bs-parent="#accordionFlushExample">
                                            <div class="accordion-body">
                                                <ul class="list-group">
                                                    @foreach($listMenu as $k => $value)
                                                        <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                            <a href="{{ route('frontend.listing',
                                                                ['cateSlug' => $value[0]['slug'], 'cateId' => $value[0]['id']]) .'?flow=nav'}}">
                                                                {{ $value[0]['name'] }}
                                                            </a>
                                                            <div class="open-offcanvasRight" data-content="{{ $value[0]['slug'] }}">
                                                                @include('frontend/partials/svg/chevron-right')
                                                            </div>
                                                        </li>
                                                    @endforeach

                                                    <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                        <a href="{{ route('frontend.calculate_tool', ['calculate_tool' => Lang::get('routes.calculate_tool')]) }}" class="bottom-small a-tinhphi">
                                                            <lord-icon class="me-2"
                                                                       src="{{ url('vendor/lordicon/calculator.json')}}"
                                                                       trigger="hover"
                                                                       target=".list-group-item"
                                                                       colors="primary:#121331,secondary:#de181f"
                                                                       colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                       style="width:28px;height:28px">
                                                            </lord-icon>
                                                            Lập kế hoạch bảo hiểm
                                                            <div class="position-absolute icon-hightline">@include('frontend/partials/svg/hightline')</div>
                                                        </a>
                                                    </li>
                                                    <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                        <a rel="nofollow" target="_blank" href="https://e.daiichilife.com.vn/?lang=vi" class="bottom-small">
                                                            <lord-icon class="me-2"
                                                                       src="{{ url('vendor/lordicon/wired-outline-1359-online-shopping.json')}}"
                                                                       trigger="hover"
                                                                       target=".list-group-item"
                                                                       colors="primary:#121331,secondary:#de181f"
                                                                       colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                       style="width:28px;height:28px">
                                                            </lord-icon>
                                                            Mua bảo hiểm trực tuyến
                                                        </a>
                                                    </li>
                                                    <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                        <a href="{{ route('frontend.tuyensinh', ['tuyensinh' => Lang::get('routes.tuyensinh')]) }}" class="bottom-small">
                                                            <lord-icon class="me-2"
                                                                   src="{{ url('vendor/lordicon/study-graduation.json')}}"
                                                                   trigger="hover"
                                                                   target=".list-group-item"
                                                                   colors="primary:#121331,secondary:#de181f"
                                                                   colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                   style="width:28px;height:28px">
                                                            </lord-icon>
                                                            Chương trình ưu tiên tuyển sinh
                                                        </a>
                                                    </li>
                                                    <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                        <a href="{{ route('frontend.info_quy', ['thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu')]) }}" class="bottom-small">
                                                            <lord-icon class="me-2"
                                                                   src="{{ url('vendor/lordicon/receipt.json')}}"
                                                                   trigger="hover"
                                                                   target=".list-group-item"
                                                                   colors="primary:#121331,secondary:#de181f"
                                                                   colors-hover="primary:#ffffff,secondary:#ffffff"
                                                                   style="width:28px;height:28px">
                                                            </lord-icon>
                                                            Thông tin các quỹ đầu tư
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="accordion-item">
                                    <p class="accordion-header position-relative" id="flush-heading2">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-collapse2" aria-expanded="false" aria-controls="flush-collapse2">
                                        </button>
                                        <a href="{{ route('frontend.cs', ['cs' => \Illuminate\Support\Facades\Lang::get('routes.cs')]) }}">
                                            Dịch vụ khách hàng
                                        </a>
                                    </p>
                                    <div id="flush-collapse2" class="accordion-collapse collapse" aria-labelledby="flush-heading2"
                                         data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <ul class="list-group">
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/utilities/policy-payment-la">Đóng phí bảo hiểm</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/utilities/claim-guide">Giải quyết quyền lợi bảo hiểm</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a target="_blank" href="/dich-vu-19/danh-sach-bao-lanh-vien-phi-2342">Dịch vụ bảo lãnh viện phí</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.contact', ['contact' => Lang::get('routes.contact')]).'#mang-luoi' }}">Mạng lưới văn phòng</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/utilities/policy-trans">Giao dịch hợp đồng</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a target="_blank" href="https://kh.daiichilife.com.vn/point">Điểm thưởng "Gắn bó dài lâu"</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a target="_blank" href="https://kh.daiichilife.com.vn/utilities">Dịch vụ và tiện ích khác</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <p class="accordion-header position-relative" id="flush-heading5">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-collapse5" aria-expanded="false" aria-controls="flush-collapse5">
                                        </button>
                                        <a href="{{ route('frontend.post', ['cateSlug' => 'tin-tuc']) }}">Tin tức</a>
                                    </p>
                                    <div id="flush-collapse5" class="accordion-collapse collapse" aria-labelledby="flush-heading5"
                                         data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <ul class="list-group">
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.listing', ['cateSlug' => 'hoat-dong-kinh-doanh','cateId' => 15]) }}">
                                                        Hoạt động kinh doanh
                                                    </a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.listing', ['cateSlug' => 'hoat-dong-cong-dong','cateId' => 16]) }}">
                                                        Hoạt động cộng đồng
                                                    </a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.listing', ['cateSlug' => 'thong-bao','cateId' => 17]) }}">
                                                        Thông báo
                                                    </a>
                                                </li>
                                                <li class="list-group-item open-offcanvasRight border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.listing', ['cateSlug' => 'ban-tin-khach-hang','cateId' => 21]) }}">
                                                        Bản tin khách hàng
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <p class="accordion-header position-relative" id="flush-heading6">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-collapse6" aria-expanded="false" aria-controls="flush-collapse6">
                                        </button>
                                        <a href="{{ route('frontend.tuyendung', ['tuyendung' => Lang::get('routes.tuyendung')]) }}">Tuyển dụng</a>
                                    </p>
                                    <div id="flush-collapse6" class="accordion-collapse collapse" aria-labelledby="flush-heading6"
                                         data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <ul class="list-group">
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.tuyendung', ['tuyendung' => Lang::get('routes.tuyendung')]) }}">Môi trường làm việc</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.tuyendung_listing', ['tuyendung_listing' => Lang::get('routes.tuyendung_listing')]) }}">Cơ hội nghề nghiệp</a>
                                                </li>
                                                @if((int) getSetting('global_vieclam_ldp') == 1)
                                                    <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                        <a href="{{ route('frontend.tuyendung_landing_page', ['tuyendung_landing_page' => Lang::get('routes.tuyendung_landing_page')]) }}">Chương trình Thực tập sinh</a>
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <p class="accordion-header position-relative" id="flush-heading3">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-collapse3" aria-expanded="false" aria-controls="flush-collapse3">
                                        </button>
                                        <a href="{{ route('frontend.about', ['about'=> Lang::get('routes.about')]) }}">Giới thiệu</a>
                                    </p>
                                    <div id="flush-collapse3" class="accordion-collapse collapse" aria-labelledby="flush-heading3"
                                         data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            <ul class="list-group">
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.tap_doan', ['tap_doan' => Lang::get('routes.tap_doan')]) }}">Tập đoàn Daiichi Life</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.about', ['about'=> Lang::get('routes.about')]) }}">Daiichi Life Việt Nam</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.dfvn', ['dfvn' => Lang::get('routes.dfvn')]) }}">Daiichi Life Vietnam Fund<br> Management - DFVN</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.thanh_tuu', ['thanh_tuu' => Lang::get('routes.thanh_tuu')]) }}">Thành tựu và Giải thưởng</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.listing', ['cateSlug' => 'bao-cao-tai-chinh','cateId' => 32]) }}">Báo cáo tài chính</a>
                                                </li>
                                                <li class="list-group-item border-0 d-flex justify-content-between align-items-center">
                                                    <a href="{{ route('frontend.quy_vi_cuoc_song_tuoi_dep', ['quy_vi_cuoc_song_tuoi_dep'=> Lang::get('routes.quy_vi_cuoc_song_tuoi_dep')]) }}">Quỹ Vì cuộc sống tươi đẹp</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <ul class="list-group group-m-bottom mt-3">
                                <li class="list-group-item border-0 m-menu"><a href="{{ route('frontend.contact', ['contact' => Lang::get('routes.contact')]).'#mang-luoi' }}">Mạng lưới văn phòng</a></li>
                                <li class="list-group-item border-0"><a href="{{ route('frontend.info_quy', ['thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu')]) }}">Lãi suất sản phẩm</a></li>
                                <li class="list-group-item border-0"><a href="{{ route('frontend.contact', ['contact' => Lang::get('routes.contact')]) }}">Liên hệ</a></li>
                                <li class="list-group-item border-0">
                                    @include('layouts.common.switch_lang')
                                </li>
                            </ul>

                            <div class="toogle-dark-mode mt-3 ms-3">
                                <div class="one-quarter" id="switch_mobile">
                                    <input type="checkbox" class="checkbox" id="dark_mode_checkbox_mobile" />
                                    <label class="label" for="dark_mode_checkbox_mobile" id="switch_mode_label_mobile">
                                    <span class="moon">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--mdi" width="20" height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path fill="currentColor" d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.53-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02a12.08 12.08 0 0 1-7.8-3.47c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z"></path></svg>
                                    </span>
                                        <span class="sun">
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" class="iconify iconify--system-uicons" width="20" height="20" preserveAspectRatio="xMidYMid meet" viewBox="0 0 21 21"><g fill="none" fill-rule="evenodd" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2" opacity=".3"></path><g transform="translate(-210 -1)"><path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path><circle cx="220.5" cy="11.5" r="4"></circle><path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path></g></g></svg>
                                    </span>
                                        <div class="ball" id="ball_mobile"></div>
                                    </label>
                                </div>
                            </div>

                            <p class="copyright mt-3">{!! getSetting('global_copyright',['value' => '© 2023 Bản quyền thuộc về Công ty TNHH<br class="d-block d-sm-none"> Bảo hiểm Nhân thọ <b>Daiichi Việt Nam</b>']) !!}</b></p>


                        </div>
                    </div>

                    <div class="offcanvas offcanvas-end" data-bs-backdrop="false" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                        <div class="offcanvas-body">
                            <div class="connect-swap m-menu d-flex mb-3 justify-content-around">
                                <a target="_blank" rel="nofollow" href="https://d-success.daiichilife.com.vn/" class=" connect-btn">
                                    <div class="media">
                                        <div class="img align-self-center">
                                            @include('frontend/partials/svg/success')
                                        </div>
                                        <div class="media-body d-grid align-self-center px-2">
                                            <span class="m-0">Dành cho Tư vấn Tài chính</span>
                                            <p>Daiichi Success</p>
                                        </div>
                                    </div>
                                </a>
                                <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/" class=" connect-btn">
                                    <div class="media connect">
                                        <div class="img align-self-center">
                                            @include('frontend/partials/svg/connect')
                                        </div>
                                        <div class="media-body d-grid align-self-center px-2">
                                            <span class="m-0">Dành cho Khách hàng</span>
                                            <p>Daiichi Connect</p>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="card position-relative">
                                    <span class="btn-back text-reset position-absolute" data-bs-dismiss="offcanvas" aria-label="Close">
                                        @include('frontend/partials/svg/long-arrow-left')
                                    </span>


                                <div id="{{ $listMenu[0][0]['slug'] }}" class="box-content-2 d-none">
                                    <div class="card-body">
                                        <p class="card-title d-flex justify-content-between align-items-center">
                                            {{ $listMenu[0][0]['name'] }}
                                        </p>
                                    </div>
                                    <div class="accordion accordion-flush" id="accordion-an-toan-tai-chinh">
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-heading-an-toan-tai-chinh-1">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapse-an-toan-tai-chinh-1" aria-expanded="false"
                                                        aria-controls="flush-collapse-an-toan-tai-chinh-1">
                                                    <lord-icon class="me-2" src="/vendor/lordicon/bonds.json" trigger="hover"
                                                               target=".accordion-header" colors="primary:#121331,secondary:#de181f"
                                                               colors-hover="primary:#ffffff,secondary:#ffffff"
                                                               style="width:28px;height:28px">
                                                    </lord-icon>
                                                    {{ $listMenu[0][1][0]['name'] }}
                                                </button>
                                            </p>
                                            <div id="flush-collapse-an-toan-tai-chinh-1" class="accordion-collapse collapse" aria-labelledby="flush-heading-an-toan-tai-chinh-1"
                                                 data-bs-parent="#accordion-an-toan-tai-chinh">
                                                <div class="accordion-body">
                                                    <ul class="list-group">
                                                        @if(!empty($listMenu[0][1][0][0]))
                                                            @foreach($listMenu[0][1][0][0] as $j => $v)
                                                                <li class="list-group-item border-0">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[0][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[0][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/chevron-right-double')
                                                                        <span class="mx-1"></span>
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-heading-an-toan-tai-chinh-2">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapse-an-toan-tai-chinh-2" aria-expanded="false"
                                                        aria-controls="flush-collapse-an-toan-tai-chinh-2">
                                                    <lord-icon class="me-2" src="/vendor/lordicon/omnichannel.json" trigger="hover"
                                                               target=".accordion-header" colors="primary:#121331,secondary:#de181f"
                                                               colors-hover="primary:#ffffff,secondary:#ffffff"
                                                               style="width:28px;height:28px">
                                                    </lord-icon>
                                                    {{ isset($listMenu[0][1][1]['name']) ? $listMenu[0][1][1]['name'] : '' }}
                                                </button>
                                            </p>
                                            <div id="flush-collapse-an-toan-tai-chinh-2" class="accordion-collapse collapse" aria-labelledby="flush-heading-an-toan-tai-chinh-2"
                                                 data-bs-parent="#accordion-an-toan-tai-chinh">
                                                <div class="accordion-body">
                                                    <ul class="list-group">
                                                        @if(!empty($listMenu[0][1][1][0]))
                                                            @foreach($listMenu[0][1][1][0] as $j => $v)
                                                                <li class="list-group-item border-0">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[0][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[0][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/chevron-right-double')
                                                                        <span class="mx-1"></span>
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php if (isset($listMenu[1][0]['slug'])) :?>
                                    <div id="{{ $listMenu[1][0]['slug'] }}" class="box-content-2 d-none">
                                    <div class="card-body">
                                        <p class="card-title d-flex justify-content-between align-items-center">
                                            {{ $listMenu[1][0]['name'] }}
                                        </p>
                                    </div>
                                    <div class="accordion accordion-flush" id="accordionFlusp">
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-headingFlusp-2">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapseFlusp-2" aria-expanded="false"
                                                        aria-controls="flush-collapseFlusp-2">
                                                    <lord-icon class="me-2" src="/vendor/lordicon/wired-outline-1218-medical-report.json"
                                                               trigger="hover" target=".accordion-header" colors="primary:#121331,secondary:#de181f"
                                                               colors-hover="primary:#ffffff,secondary:#ffffff"
                                                               style="width:28px;height:28px">
                                                    </lord-icon>
                                                    {{ $listMenu[1][1][0]['name'] }}
                                                </button>
                                            </p>
                                            <div id="flush-collapseFlusp-2" class="accordion-collapse collapse" aria-labelledby="flush-headingFlusp-2"
                                                 data-bs-parent="#accordionFlusp">
                                                <div class="accordion-body">
                                                    <ul class="list-group">
                                                        @if(!empty($listMenu[1][1][0][0]))
                                                            @foreach($listMenu[1][1][0][0] as $j => $v)
                                                                <li class="list-group-item border-0">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/chevron-right-double')
                                                                        <span class="mx-1"></span>
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-headingFlusp-1">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapseFlusp-1" aria-expanded="false"
                                                        aria-controls="flush-collapseFlusp-1">
                                                    <lord-icon class="me-2" src="/vendor/lordicon/wired-outline-1255-first-aid-kit.json"
                                                               trigger="hover" target=".accordion-header" colors="primary:#121331,secondary:#de181f"
                                                               colors-hover="primary:#ffffff,secondary:#ffffff"
                                                               style="width:28px;height:28px">
                                                    </lord-icon>
                                                    {{ $listMenu[1][1][1]['name']??'' }}
                                                </button>
                                            </p>
                                            <div id="flush-collapseFlusp-1" class="accordion-collapse collapse" aria-labelledby="flush-headingFlusp-1"
                                                 data-bs-parent="#accordionFlusp">
                                                <div class="accordion-body">
                                                    <ul class="list-group">
                                                        @if(!empty($listMenu[1][1][1][0]))
                                                            @foreach($listMenu[1][1][1][0] as $j => $v)
                                                                <li class="list-group-item border-0">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/chevron-right-double')
                                                                        <span class="mx-1"></span>
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-headingFlusp-3">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapseFlusp-3" aria-expanded="false"
                                                        aria-controls="flush-collapseFlusp-3">
                                                    <lord-icon class="me-2" src="/vendor/lordicon/wired-outline-723-virus.json"
                                                               trigger="hover" target=".accordion-header" colors="primary:#121331,secondary:#de181f"
                                                               colors-hover="primary:#ffffff,secondary:#ffffff"
                                                               style="width:28px;height:28px">
                                                    </lord-icon>
                                                    {{ $listMenu[1][1][2]['name'] ?? '' }}
                                                </button>
                                            </p>
                                            <div id="flush-collapseFlusp-3" class="accordion-collapse collapse" aria-labelledby="flush-headingFlusp-3"
                                                 data-bs-parent="#accordionFlusp">
                                                <div class="accordion-body">
                                                    <ul class="list-group">
                                                        @if(!empty($listMenu[1][1][2][0]))
                                                            @foreach($listMenu[1][1][2][0] as $j => $v)
                                                                <li class="list-group-item border-0">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/chevron-right-double')
                                                                        <span class="mx-1"></span>
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-headingFlusp-4">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapseFlusp-4" aria-expanded="false"
                                                        aria-controls="flush-collapseFlusp-4">
                                                    <lord-icon class="me-2"
                                                               src="/vendor/lordicon/wired-outline-1225-electrocardiogram.json" trigger="hover"
                                                               target=".accordion-header"
                                                               colors="primary:#121331,secondary:#de181f"
                                                               colors-hover="primary:#ffffff,secondary:#ffffff"
                                                               style="width:28px;height:28px">
                                                    </lord-icon>
                                                    {{ $listMenu[1][1][3]['name'] ?? '' }}
                                                </button>
                                            </p>
                                            <div id="flush-collapseFlusp-4" class="accordion-collapse collapse" aria-labelledby="flush-headingFlusp-4"
                                                 data-bs-parent="#accordionFlusp">
                                                <div class="accordion-body">
                                                    <ul class="list-group">
                                                        @if(!empty($listMenu[1][1][3][0]))
                                                            @foreach($listMenu[1][1][3][0] as $j => $v)
                                                                <li class="list-group-item border-0">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/chevron-right-double')
                                                                        <span class="mx-1"></span>
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-headingFlusp-5">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapseFlusp-5" aria-expanded="false"
                                                        aria-controls="flush-collapseFlusp-5">
                                                    <lord-icon class="me-2"
                                                               src="/vendor/lordicon/wired-outline-999-money-check.json" trigger="hover"
                                                               target=".accordion-header"
                                                               colors="primary:#121331,secondary:#de181f"
                                                               colors-hover="primary:#ffffff,secondary:#ffffff"
                                                               style="width:28px;height:28px">
                                                    </lord-icon>
                                                    {{ $listMenu[1][1][4]['name'] ?? '' }}
                                                </button>
                                            </p>
                                            <div id="flush-collapseFlusp-5" class="accordion-collapse collapse" aria-labelledby="flush-headingFlusp-5"
                                                 data-bs-parent="#accordionFlusp">
                                                <div class="accordion-body">
                                                    <ul class="list-group">
                                                        @if(!empty($listMenu[1][1][4][0]))
                                                            @foreach($listMenu[1][1][4][0] as $j => $v)
                                                                <li class="list-group-item border-0">
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                                'cateSlug' => $listMenu[1][0]['slug'] ?? $v->cate_alias,
                                                                                'cateId'=> $listMenu[1][0]['id'] ?? $v->cate_id,
                                                                                'postSlug' => $v->alias,
                                                                                'postId' => $v->id
                                                                            ]).'?flow=nav' }}">
                                                                        @include('frontend/partials/svg/chevron-right-double')
                                                                        <span class="mx-1"></span>
                                                                        {{ $v->name }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                                @if(isset($listMenu[2]))
                                    <div id="{{ $listMenu[2][0]['slug'] }}" class="box-content-2 d-none">
                                    <div class="card-body">
                                        <p class="card-title d-flex justify-content-between align-items-center">
                                            {{ $listMenu[2][0]['name'] }}
                                        </p>
                                    </div>
                                    <ul class="list-group single-group">
                                        @if(!empty($listMenu[2][1][0][0]))
                                            @foreach($listMenu[2][1][0][0] as $j => $v)
                                                <li class="list-group-item border-0">
                                                    <a href="{{ route('frontend.post_detail', [
                                                            'cateSlug' => $listMenu[2][0]['slug'] ?? $v->cate_alias,
                                                            'cateId'=> $listMenu[2][0]['id'] ?? $v->cate_id,
                                                            'postSlug' => $v->alias,
                                                            'postId' => $v->id
                                                        ]).'?flow=nav' }}">
                                                        @include('frontend/partials/svg/chevron-right-double')
                                                        <span class="mx-1"></span>
                                                        {{ $v->name }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endif
                                    </ul>
                                </div>
                                @endif
                                <div id="hoat-dong-kinh-doanh" class="box-content-2 d-none">
                                    <div class="card-body">
                                        <p class="card-title d-flex justify-content-between align-items-center">
                                            Hoạt động kinh doanh
                                        </p>
                                    </div>
{{--                                    <ul class="list-group single-group">--}}
{{--                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Tin 1</a></li>--}}
{{--                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Tin 2</a></li>--}}
{{--                                    </ul>--}}
                                </div>
                                <div id="hoat-dong-cong-dong" class="box-content-2 d-none">
                                    <div class="card-body">
                                        <p class="card-title d-flex justify-content-between align-items-center">
                                            Hoạt động cộng đồng
                                        </p>
                                    </div>
{{--                                    <ul class="list-group single-group">--}}
{{--                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Tin 1</a></li>--}}
{{--                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Tin 2</a></li>--}}
{{--                                    </ul>--}}
                                </div>
                                <div id="thong-bao" class="box-content-2 d-none">
                                    <div class="card-body">
                                        <p class="card-title d-flex justify-content-between align-items-center">
                                            Thông báo
                                        </p>
                                    </div>
                                    <div class="accordion accordion-flush" id="accordion-thong-bao">
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-heading-thong-bao-1">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapse-thong-bao-1" aria-expanded="false"
                                                        aria-controls="flush-collapse-thong-bao-1">
                                                    Thông báo về Công ty
                                                </button>
                                            </p>
                                            <div id="flush-collapse-thong-bao-1" class="accordion-collapse collapse" aria-labelledby="flush-heading-thong-bao-1"
                                                 data-bs-parent="#accordion-thong-bao">
                                                <div class="accordion-body">
{{--                                                    <ul class="list-group">--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 1</a></li>--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 2</a></li>--}}
{{--                                                    </ul>--}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-heading-thong-bao-2">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapse-thong-bao-2" aria-expanded="false"
                                                        aria-controls="flush-collapse-thong-bao-2">
                                                    Thông báo về Dịch vụ
                                                </button>
                                            </p>
                                            <div id="flush-collapse-thong-bao-2" class="accordion-collapse collapse" aria-labelledby="flush-heading-thong-bao-2"
                                                 data-bs-parent="#accordion-thong-bao">
                                                <div class="accordion-body">
{{--                                                    <ul class="list-group">--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 1</a></li>--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 2</a></li>--}}
{{--                                                    </ul>--}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-heading-thong-bao-3">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapse-thong-bao-3" aria-expanded="false"
                                                        aria-controls="flush-collapse-thong-bao-3">
                                                    Thông báo về Sản phẩm
                                                </button>
                                            </p>
                                            <div id="flush-collapse-thong-bao-3" class="accordion-collapse collapse" aria-labelledby="flush-heading-thong-bao-3"
                                                 data-bs-parent="#accordion-thong-bao">
                                                <div class="accordion-body">
{{--                                                    <ul class="list-group">--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 1</a></li>--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 2</a></li>--}}
{{--                                                    </ul>--}}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <p class="accordion-header" id="flush-heading-thong-bao-4">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#flush-collapse-thong-bao-4" aria-expanded="false"
                                                        aria-controls="flush-collapse-thong-bao-4">
                                                    Thông báo Chương trình khuyến mại
                                                </button>
                                            </p>
                                            <div id="flush-collapse-thong-bao-4" class="accordion-collapse collapse" aria-labelledby="flush-heading-thong-bao-4"
                                                 data-bs-parent="#accordion-thong-bao">
                                                <div class="accordion-body">
{{--                                                    <ul class="list-group">--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 1</a></li>--}}
{{--                                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Thông báo 2</a></li>--}}
{{--                                                    </ul>--}}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div id="ban-tin-khach-hang" class="box-content-2 d-none">
                                    <div class="card-body">
                                        <p class="card-title d-flex justify-content-between align-items-center">
                                            Bản tin khách hàng
                                        </p>
                                    </div>
{{--                                    <ul class="list-group single-group">--}}
{{--                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Bản Tin 1</a></li>--}}
{{--                                        <li class="list-group-item border-0"><a href="#">@include('frontend/partials/svg/chevron-right-double')<span class="mx-1"></span>Bản Tin 2</a></li>--}}
{{--                                    </ul>--}}
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- end menu mobile -->
</header>
