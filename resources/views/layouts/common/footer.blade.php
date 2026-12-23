<footer>
    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" loading="lazy" alt="{{ config('global.alt_default') }}" class="d-block d-sm-none img-fluid w-100" src="{{ Vite::asset('resources/frontend/images/common/bg2-mobile.png') }}"/>
    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" loading="lazy" alt="{{ config('global.alt_default') }}" class="d-none d-sm-block img-f-1440 img-fluid w-100" src="{{ Vite::asset('resources/frontend/images/common/bg-footer.png') }}"/>
    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" loading="lazy" alt="{{ config('global.alt_default') }}" class="d-none img-f-1920 img-fluid w-100" src="{{ Vite::asset('resources/frontend/images/common/footer-1920.svg') }}"/>
    <div class="content-f">
        <div class="container">
            <div class="row f-first">
                <div class="r-1 col-12 d-lg-flex">
                    <div class="f-logo f-logo-1">
                        <img width="auto" height="auto" title="{!! config('global.title_img_default') !!}" alt="{{ config('global.alt_default')??'logo' }}" src="{!! getSetting('footer_logo',['value' => '/static/footer-logo.svg']) !!}">
                    </div>
                    <div class="c-2-main d-lg-flex justify-content-between">
                        <div class="f-logo d-block d-sm-flex d-lg-none f-logo-1 m-c1-custom">
                            <div class="w-100 mt-sm-4 mt-lg-0 m-c11-custom">
                                <p class="text-uppercase title-f">{!! getSetting('f_title_social') !!}</p>
                                <a rel="nofollow" target="_blank" href="https://www.facebook.com/DaiichiLife.Vietnam/" class="mx-1 custom-1">
                                    @include('frontend/partials/svg/fb')
                                </a>
                                <a rel="nofollow" target="_blank" href="https://www.linkedin.com/company/dai-ichi-life-vietnam/" class="mx-1 custom-2">
                                    @include('frontend/partials/svg/in')
                                </a>
                                <a rel="nofollow" target="_blank" href="https://www.youtube.com/DaiichiLifeVietNamOfficial" class="mx-1 custom-3">
                                    @include('frontend/partials/svg/yt')
                                </a>
                                <a rel="nofollow" target="_blank" href="https://zalo.me/3066377449309660018" class="mx-1 custom-4">
                                    @include('frontend/partials/svg/zalo')
                                </a>
                            </div>
                            <div class="w-100 text-center text-sm-start text-lg-center mt-4 c-custom">
                                <p class="text-uppercase mb-4 title-f">Truy cập các nền tảng số</p>
                                <div class="swap-logo">
                                    <a rel="nofollow" target="_blank" href="https://kh.daiichilife.com.vn/" class="custom-a text-center connect-logo">
                                        <div class="connect-logo__box">
                                            @include('frontend.components.lazay.image',[
                                                'class' => 'img-fluid',
                                                'src' => Vite::asset('resources/frontend/images/common/d.png')
                                            ])
                                        </div>
                                        Daiichi Connect
                                    </a>
                                    <a rel="nofollow" target="_blank" href="https://d-success.daiichilife.com.vn/" class="custom-a text-center connect-logo">
                                        <div class="connect-logo__box logo-box-custom">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid" src="{{Vite::asset('resources/frontend/images/common/logo-2.png')}}"/>
                                        </div>
                                        Daiichi Success
                                    </a>
                                    <a rel="nofollow" target="_blank" href="https://itrust.dfvn.com.vn/home" class="custom-a text-center connect-logo">
                                        <div class="connect-logo__box">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid" src="{{Vite::asset('resources/frontend/images/common/itrust-m.png')}}"/>
                                        </div>
                                        iTrust
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="f-logo c-2 d-lg-flex m-c2-custom">
                            <div class="me-5-custom">
                                <p class="text-uppercase title-f">{!! getSetting('f_title_about') !!}</p>
                                <ul>
                                    <li><a class="f-link custom-a" href="{{ route('frontend.tap_doan', ['tap_doan' => Lang::get('routes.tap_doan')]) }}">Tập đoàn Daiichi Life</a></li>
                                    <li><a class="f-link custom-a" href="{{ route('frontend.about', ['about'=> Lang::get('routes.about')]) }}">Daiichi Life Việt Nam</a></li>
                                    <li><a class="f-link custom-a" href="{{ route('frontend.dfvn', ['dfvn' => Lang::get('routes.dfvn')]) }}">Daiichi Life Vietnam Fund Management - DFVN</a></li>
                                </ul>
                            </div>
                            <div class="w-100">
                                <p class="text-uppercase visible title-f">Thông tin</p>
                                <ul class="ul-info">
                                    <li><a class="f-link custom-a" href="{{ route('frontend.thanh_tuu', ['thanh_tuu' => Lang::get('routes.thanh_tuu')]) }}">Thành tựu và Giải thưởng</a></li>
                                    <li><a class="f-link custom-a" href="{{ route('frontend.listing', ['cateSlug' => 'bao-cao-tai-chinh','cateId' => 32]) }}">Báo cáo tài chính</a></li>
                                    <li><a class="f-link custom-a" href="{{ route('frontend.quy_vi_cuoc_song_tuoi_dep', ['quy_vi_cuoc_song_tuoi_dep'=> Lang::get('routes.quy_vi_cuoc_song_tuoi_dep')]) }}">Quỹ Vì cuộc sống tươi đẹp</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="f-logo c-mobile">
                            <div class="w-100-custom">
                                <p class="text-uppercase title-f">{!! getSetting('f_title_contact') !!}</p>
                                <p class="f-link">{!! getSetting('global_address',['value' => 'Tòa nhà Daiichi Life, 149-151 Nguyễn Văn Trỗi, Phường 11,<br class="d-none d-md-block d-lg-none"> Quận Phú Nhuận, TP Hồ Chí Minh']) !!}</p>
                                <p class="f-link">
                                    <a class="f-link custom-a" href="tel:{!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}">
                                        @include('frontend/partials/svg/phone')
                                        {!! getSetting('global_phone',['value' => '(028) 3810 0888']) !!}
                                    </a>
                                    |
                                    <a class="f-link custom-a" href="tel:{!! getSetting('global_phone_b',['value' => '(028) 7308 8880']) !!}">
                                         {!! getSetting('global_phone_b',['value' => '(028) 7308 8880']) !!}
                                    </a>
                                </p>

                                <p class="f-link">
                                    <a class="f-link custom-a" href="mailto:{!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}">
                                        @include('frontend/partials/svg/email')
                                        {!! getSetting('global_email',['value' => 'customer.services@daiichilife.com.vn']) !!}
                                    </a>
                                </p>
                            </div>
                        </div>

                        <div class="f-logo d-none d-lg-block">
                            <div class="w-100 text-end">
                                <p class="text-uppercase mb-2 title-f">{!! getSettingEdit('f_title_social') !!}</p>
                                <a rel="nofollow" target="_blank" href="https://www.facebook.com/DaiichiLife.Vietnam/" class="mx-1 custom-1">
                                    @include('frontend/partials/svg/fb')
                                </a>
                                <a rel="nofollow" target="_blank" href="https://www.linkedin.com/company/dai-ichi-life-vietnam/" class="mx-1 custom-2">
                                    @include('frontend/partials/svg/in')
                                </a>
                                <a rel="nofollow" target="_blank" href="https://www.youtube.com/DaiichiLifeVietNamOfficial" class="mx-1 custom-3">
                                    @include('frontend/partials/svg/yt')
                                </a>
                                <a rel="nofollow" target="_blank" href="https://zalo.me/3066377449309660018" class="mx-1 custom-4">
                                    @include('frontend/partials/svg/zalo')
                                </a>
                            </div>
                            <div class="w-100 text-end mt-4">
                                <p class="text-uppercase mb-2 title-f">Truy cập các nền tảng số</p>
                                <div class="swap-logo">
                                    <a rel="nofollow" target="_blank" href="https://kh.daiichilife.com.vn/" class="custom-a text-center connect-logo">
                                        <div class="connect-logo__box">
                                            @include('frontend.components.lazay.image',[
                                                'class' => 'img-fluid',
                                                'src' => Vite::asset('resources/frontend/images/common/icon-connect.png')
                                            ])
                                        </div>
                                        Daiichi Connect
                                    </a>
                                    <a rel="nofollow" target="_blank" href="https://d-success.daiichilife.com.vn/" class="custom-a text-center connect-logo">
                                        <div class="connect-logo__box">
                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" loading="lazy" alt="{{ config('global.alt_default') }}" class="img-fluid" src="{{Vite::asset('resources/frontend/images/common/success.png')}}"/>
                                        </div>
                                        Daiichi Success
                                    </a>
                                    <a rel="nofollow" target="_blank" href="https://itrust.dfvn.com.vn/home" class="custom-a text-center connect-logo">
                                        <div class="connect-logo__box">
                                            @include('frontend.components.lazay.image',[
                                                'class' => 'img-fluid',
                                                'src' => Vite::asset('resources/frontend/images/common/itrust.png')
                                            ])
                                        </div>
                                        iTrust
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row f-secondary">
                <div class="col-sm-6 col-lg-3 mb-3 m-lg-0">
                    <div class="f-swap">
                        <p class="text-uppercase title-f">{!! getSetting('f_title_solution') !!}</p>
                        <ul>
                            <li><a class="f-link custom-a" href="{{ route('frontend.listing', ['cateSlug' => 'an-toan-va-tich-luy-tai-chinh', 'cateId' => 5]) }}">An toàn và tích lũy tài chính</a></li>
                            <li><a class="f-link custom-a" href="{{ route('frontend.listing', ['cateSlug' => 'bao-ve-va-cham-soc-suc-khoe', 'cateId' => 6]) }}">Bảo vệ và chăm sóc sức khoẻ</a></li>
                            <li><a class="f-link custom-a" href="{{ route('frontend.listing', ['cateSlug' => 'phuc-loi-nhan-vien-doanh-nghiep', 'cateId' => 7]) }}">Phúc lợi nhân viên - Doanh nghiệp</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3 m-lg-0">
                    <div class="f-swap">
                        <p class="text-uppercase title-f">{!! getSetting('f_title_service') !!}</p>
                        <ul>
                            <li><a class="f-link custom-a" target="_blank"  href="https://kh.daiichilife.com.vn/utilities/policy-payment-la">Đóng phí bảo hiểm</a></li>
                            <li><a class="f-link custom-a" target="_blank"  href="https://kh.daiichilife.com.vn/utilities/claim-guide">Giải quyết quyền lợi bảo hiểm</a></li>
                            <li><a class="f-link custom-a" target="_blank"  href="/dich-vu-19/danh-sach-bao-lanh-vien-phi-2342">Dịch vụ bảo lãnh viện phí</a></li>
                            <li><a class="f-link custom-a" target="_blank"  href="https://kh.daiichilife.com.vn/utilities/policy-trans">Giao dịch hợp đồng</a></li>
                            <li><a class="f-link custom-a" target="_blank"  href="https://kh.daiichilife.com.vn/point">Điểm thưởng "Gắn bó dài lâu"</a></li>
                            <li><a class="f-link custom-a" target="_blank"  href="https://kh.daiichilife.com.vn/utilities">Dịch vụ và tiện ích khác</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3 m-lg-0">
                    <div class="f-swap">
                        <p class="text-uppercase title-f">{!! getSetting('f_title_news') !!}</p>
                        <ul class="mb-3 m-lg-0">
                            <li><a class="f-link custom-a" href="/thong-bao-17">Thông báo</a></li>
                            <li><a class="f-link custom-a" href="/hoat-dong-cong-dong-16">Hoạt động cộng đồng</a></li>
                            <li><a class="f-link custom-a" href="/hoat-dong-kinh-doanh-15">Hoạt động kinh doanh</a></li>
                            <li><a class="f-link custom-a" href="/ban-tin-khach-hang-21">Bản tin khách hàng</a></li>
                        </ul>

                        <p class="text-uppercase mt-40 title-f title-custom">{!! getSetting('f_title_job') !!}</p>
                        <ul>
                            <li><a class="f-link custom-a" href="{{ route('frontend.tuyendung', ['tuyendung' => Lang::get('routes.tuyendung')]) }}">Môi trường làm việc</a></li>
                            <li><a class="f-link custom-a"
                                   href="{{ route('frontend.tuyendung_listing', ['tuyendung_listing' => Lang::get('routes.tuyendung_listing')]) }}">Cơ hội nghề nghiệp
                                </a>
                            </li>
{{--                            <li><a class="f-link custom-a" href="{{ route('frontend.tuyendung_landing_page', ['tuyendung_landing_page' => Lang::get('routes.tuyendung_landing_page')]) }}">Chương trình Thực tập sinh</a></li>--}}
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 mb-3 m-lg-0">
                    <div class="f-swap">
                        <p class="text-uppercase title-f">{!! getSetting('f_title_info') !!}</p>
                        <ul class="mb-3 m-lg-0">
                            <li><a class="f-link custom-a" href="/quy-lien-ket-chung-37">Quỹ liên kết chung</a></li>
                            <li><a class="f-link custom-a" href="/quy-lien-ket-don-vi-36">Quỹ liên kết đơn vị</a></li>
                            <li><a class="f-link custom-a" href="/quy-huu-tri-tu-nguyen-38">Quỹ hưu trí tự nguyện</a></li>
                            <li><a class="f-link custom-a" href="/lai-suat-san-pham-an-phuc-hung-thinh-40">Lãi suất sản phẩm An Phúc Hưng Thịnh</a></li>
                        </ul>

                        <p class="text-uppercase mt-40 title-f title-custom">THÔNG BÁO SẢN PHẨM</p>
                        <ul>
                            <li><a class="f-link custom-a" href="{{ genderUrlDynamic(27, 2222) }}">Thông tin biểu phí</a></li>
                            <li><a class="f-link custom-a" href="{{ genderUrlDynamic(27, 2223) }}">Thông báo về sản phẩm</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="b-footer">
            <div class="container">
                <div class="row bottom-f d-flex align-items-center">
                    <div class="col-lg-6 px-0 px-lg-1 f-bottom">
                        <a class="f-b-link custom-a" href="{{ genderUrlDynamic(27, 1094) }}">Thỏa thuận sử dụng</a> <span class="mx-0 mx-xl-2">|</span>
                        <a class="f-b-link custom-a" href="{{ genderUrlDynamic(27, 35) }}">Bảo mật thông tin</a> <span class="mx-0 mx-xl-2">|</span>
                        <a class="f-b-link custom-a" href="{{ route('frontend.contact', ['contact' => Lang::get('routes.contact')]) }}">Liên hệ</a>
                    </div>
                    <div class="col-lg-6">
                        <p class="copyright text-center text-lg-end">{!! getSetting('global_copyright',['value' => '© 2023 Bản quyền thuộc về Công ty TNHH<br class="d-block d-sm-none"> Bảo hiểm Nhân thọ <b>Daiichi Việt Nam</b>']) !!}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
