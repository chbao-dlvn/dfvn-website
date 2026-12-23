<?php

use App\Enums\EnumCommon;

return [
    "common_status" => [
        EnumCommon::STATUS_INACTIVE => 'INACTIVE',
        EnumCommon::STATUS_ACTIVE => 'ACTIVE'
    ],

    "login_type" => [
        EnumCommon::STATUS_INACTIVE => 'CMS',
        //EnumCommon::STATUS_ACTIVE => 'LDAP'
    ],

    "type_setting" => [
        EnumCommon::SETTING_TEXT => 'TEXT',
        EnumCommon::SETTING_TEXTAREA => 'TEXTAREA',
        //        EnumCommon::SETTING_EDITOR => 'EDITOR',
        EnumCommon::SETTING_IMG => 'IMAGE',
        EnumCommon::SETTING_VIDEO => 'VIDEO',
        EnumCommon::SETTING_FILE => 'FILE'
    ],
    "type_setting_value" => [
        EnumCommon::SETTING_TEXT => 'input',
        EnumCommon::SETTING_TEXTAREA => 'textarea',
        //        EnumCommon::SETTING_EDITOR => 'textarea',
        EnumCommon::SETTING_IMG => 'input_image',
        EnumCommon::SETTING_VIDEO => 'input_video',
        EnumCommon::SETTING_FILE => 'input_file'
    ],
    "type_layout" => [
        EnumCommon::TYPE_LAYOUT_PAGES => 'LAYOUT NEWS',
        EnumCommon::TYPE_LAYOUT_PRODUCT => 'LAYOUT PRODUCT',
        EnumCommon::TYPE_LAYOUT_HOMEPAGE => 'LAYOUT HOMEPAGE',
        EnumCommon::TYPE_LAYOUT_ABOUT => 'LAYOUT ABOUT',
        EnumCommon::TYPE_LAYOUT_CS => 'LAYOUT CS',
        EnumCommon::TYPE_LAYOUT_ATSH => 'LAYOUT ATSH',
        EnumCommon::TYPE_LAYOUT_GPBH => 'LAYOUT GPBH',
        EnumCommon::TYPE_LAYOUT_RECRUITMENT => 'LAYOUT RECRUITMENT',
        EnumCommon::TYPE_LAYOUT_PAGE_DETAIL => 'LAYOUT NEWS DETAIL',
        EnumCommon::TYPE_LAYOUT_PAGE_TEXT => 'LAYOUT TEXT PAGE',
        EnumCommon::TYPE_LAYOUT_BAN_TIN_KH => 'LAYOUT BAN TIN KH',
        EnumCommon::TYPE_LAYOUT_TUYENDUNG => 'LAYOUT TUYEN DUNG OVERVIEW',
        EnumCommon::TYPE_LAYOUT_TUYENDUNG_LISTING => 'LAYOUT TUYEN DUNG LISTING',
        EnumCommon::TYPE_LAYOUT_TUYENDUNG_DETAIL => 'LAYOUT TUYEN DUNG DETAIL',
        EnumCommon::TYPE_LAYOUT_PRODUCT_OVERVIEW => 'LAYOUT PRODUCT OVERVIEW',
        EnumCommon::TYPE_LAYOUT_PRODUCT_DETAIL => 'LAYOUT PRODUCT DETAIL',
        EnumCommon::TYPE_LAYOUT_DFVN => 'LAYOUT DFVN',
        EnumCommon::TYPE_LAYOUT_THANH_TUU => 'LAYOUT THANH TUU',
        EnumCommon::TYPE_LAYOUT_TAP_DOAN => 'LAYOUT TAP DOAN',
        EnumCommon::TYPE_LAYOUT_QUY_VCSTD => 'LAYOUT QUY VCSTD',
        EnumCommon::TYPE_LAYOUT_LDP_TUYEN_DUNG => 'LAYOUT LDP TUYEN DUNG',
        EnumCommon::TYPE_LAYOUT_TAG_PAGE => 'LAYOUT TAGS',
        EnumCommon::TYPE_LAYOUT_CONTACT => 'LAYOUT CONTACT',
        EnumCommon::TYPE_LAYOUT_TUYENDUNG_LISTING_LDP => 'LAYOUT TUYEN DUNG LISTING LANDING PAGE',
        EnumCommon::TYPE_LAYOUT_THONG_TIN_QUY_DAU_TU => 'LAYOUT THONG TIN QUY DAU TU',
        EnumCommon::TYPE_LAYOUT_GROUP_PAGE_QUY => 'LAYOUT NHÓM PAGE QUỸ',
        EnumCommon::TYPE_LAYOUT_SEARCH => 'LAYOUT SEARCH',
        EnumCommon::TYPE_LAYOUT_404 => 'LAYOUT 404',
        EnumCommon::TYPE_LAYOUT_CHUONG_TRINH_UU_TIEN_TUYEN_SINH => 'layout CHƯƠNG TRÌNH ƯU TIÊN TUYỂN SINH',
        EnumCommon::TYPE_LAYOUT_CALCULATE => 'layout CALCULATE',
        EnumCommon::TYPE_LAYOUT_QUY_MO_DFVN => 'layout Quy DFVN',
    ],

    "position_banner" => [
        EnumCommon::POSITION_BANNER_HOME => 'BANNER HOME',
        EnumCommon::POSITION_BANNER_ABOUT => 'BANNER ABOUT',
        EnumCommon::POSITION_BANNER_NEWS => 'BANNER NEWS',
        EnumCommon::POSITION_BANNER_PRODUCT => 'BANNER PRODUCT',
        EnumCommon::POSITION_BANNER_CARIE => 'BANNER CARIE',
        EnumCommon::POSITION_BANNER_CS => 'BANNER CS',
        EnumCommon::POSITION_BANNER_OVERVIEW => 'BANNER OVERVIEW',
        EnumCommon::POSITION_BANNER_ATSH => 'BANNER ATSH',
        EnumCommon::POSITION_BANNER_GPBH => 'BANNER GPBH',
        EnumCommon::POSITION_BANNER_TUYENDUNG => 'BANNER TUYEN DUNG OVERVIEW',
        EnumCommon::POSITION_BANNER_TUYENDUNG_LISTING => 'BANNER TUYEN DUNG LISTING',
        EnumCommon::POSITION_BANNER_QUY_VI_CUOC_SONG_TUOI_DEP  => 'BANNER QUY VI CUOC SONG TUOI DEP',
        EnumCommon::POSITION_BANNER_LANDING_PAGE_TUYEN_DUNG => 'BANNER LANDING PAGE TUYEN DUNG',
        EnumCommon::POSITION_BANNER_LANDING_PAGE_TUYENDUNG_LISTING => 'BANNER LISTING LANDING PAGE TUYEN DUNG',
        EnumCommon::POSITION_BANNER_DFVN => 'BANNER DFVN',
        EnumCommon::POSITION_BANNER_THANH_TUU => 'BANNER THANH TUU',
        EnumCommon::POSITION_BANNER_TAP_DOAN => 'BANNER TAP DOAN',
        EnumCommon::POSITION_BANNER_TAG_PAGE => 'BANNER TAGS',
        EnumCommon::POSITION_BANNER_CONTACT => 'BANNER CONTACT',
        EnumCommon::POSITION_BANNER_THONG_TIN_QUY_DAU_TU => 'BANNER THONG TIN QUY DAU TU',
        EnumCommon::POSITION_BANNER_QUY_DAU_TU_MO_DFVN  => 'BANNER QUY DAU TU MO DFVN',
        EnumCommon::POSITION_BANNER_CHUONG_TRINH_UU_TIEN_TUYEN_SINH  => 'BANNER CHƯƠNG TRÌNH ƯU TIÊN TUYỂN SINH',
    ],

    "type_tag" => [
        EnumCommon::TYPE_TAG_PAGES => 'TAG PAGES',
        EnumCommon::TYPE_TAG_PRODUCT => 'TAG PRODUCT',
        EnumCommon::TYPE_TAG_TUYENDUNG => 'TAG TUYEN DUNG',
        EnumCommon::TYPE_TAG_NEWS => 'TAG NEWS'
    ],

    "type_category" => [
        EnumCommon::TYPE_CATEGORY_PAGES => 'CATEGORY PAGES',
        //EnumCommon::TYPE_CATEGORY_PRODUCT => 'CATEGORY PRODUCT',
        //EnumCommon::TYPE_CATEGORY_TUYENDUNG => 'CATEGORY TUYEN DUNG',
        EnumCommon::TYPE_CATEGORY_NEWS => 'CATEGORY NEWS',
        //EnumCommon::TYPE_CATEGORY_REPORT => 'CATEGORY REPORT',
        //EnumCommon::TYPE_CATEGORY_QUY => 'CATEGORY QUỸ'
    ],

    "status_seen" => [
        EnumCommon::STATUS_NOT_SEEN => 'CHƯA XEM',
        EnumCommon::STATUS_SEEN => 'ĐÃ XEM'
    ],

    "position_page" => [
        EnumCommon::POSITION_PAGE_HOME => 'HOMEPAGE',
        EnumCommon::POSITION_PAGE_HOT_IN_PAGE => 'TOP HOT IN PAGE'
    ],
    "type_career" => [
        EnumCommon::TYPE_CAREER_PHONGBAN => 'Phòng Ban',
        EnumCommon::TYPE_CAREER_CAPBAC => 'Cấp bậc',
        EnumCommon::TYPE_CAREER_DIADIEM => 'Địa điểm',
        EnumCommon::TYPE_CAREER_HINHTHUC => 'Hình thức'
    ],
    "position_category" => [
        EnumCommon::POSITION_CATEGORY_IN_OVERVIEW => 'Trang Overview',
        EnumCommon::POSITION_CATEGORY_IN_HOMEPAGE => 'Trang chủ',
        EnumCommon::POSITION_CATEGORY_IN_OVERVIEW_HOT => 'Nổi bật trong Overview'
    ],
    "type_career_category" => [
        EnumCommon::TYPE_CAREER_NHANVIEN => 'Nhân viên',
        EnumCommon::TYPE_CAREER_TUVANTAICHINH => 'Tư vấn tài chính',
        EnumCommon::TYPE_CAREER_THUCTAPSINH => 'Thực tập sinh'
    ],
    "link_sv" => env('LINK_SV', 'https://kh.daiichilife.com.vn:8080'),

    "iam" => [
        1 => 'đang là',
        2 => 'chưa là'
    ],
    "type_contact" => [
        1 => 'Form Tính Phí',
        2 => 'Form Tư Vấn',
    ],

    "gender" => [
        0 => 'Nữ',
        1 => 'Nam',
    ],

    "list_type_slide" => [
        EnumCommon::TYPE_SLIDE_HOME => 'SLIDE HOME',
    ],

    "list_sub_category_form_literature" => [
        EnumCommon::SUB_CATEGORY_INVESTOR_GUIDE => 'Investor Guide',
        EnumCommon::SUB_CATEGORY_FORMS  => 'Form',
        EnumCommon::SUB_CATEGORY_FUND_DOCS  => 'Fund Docs',
    ],

    "list_category_form_literature" => [
        EnumCommon::CATEGORY_DFVN_CAF => 'DFVN-CAF',
        EnumCommon::CATEGORY_DFVN_EMF => 'DFVN-EMF',
        EnumCommon::CATEGORY_DFVN_FIX => 'DFVN-FIX',
        EnumCommon::CATEGORY_MANAGED_ACCOUNTS  => 'Managed Accounts',
    ],

    "list_caf_fund_document_category" => [
        EnumCommon::CATEGORY_INFORMATION_DISCLOSURE => 'Công bố thông tin',
        EnumCommon::CATEGORY_FORM => 'Biểu mẫu',
        EnumCommon::CATEGORY_INVESTOR_GUIDE => 'Hướng dẫn giao dịch',
        EnumCommon::CATEGORY_FUND_DOCUMENT  => 'Tài liệu Quỹ',
    ],

    "list_publish_year" => [
        EnumCommon::PUBLISH_YEAR_2014 => '2014',
        EnumCommon::PUBLISH_YEAR_2015 => '2015',
        EnumCommon::PUBLISH_YEAR_2016 => '2016',
        EnumCommon::PUBLISH_YEAR_2017 => '2017',
        EnumCommon::PUBLISH_YEAR_2018 => '2018',
        EnumCommon::PUBLISH_YEAR_2019 => '2019',
        EnumCommon::PUBLISH_YEAR_2020 => '2020',
        EnumCommon::PUBLISH_YEAR_2021 => '2021',
        EnumCommon::PUBLISH_YEAR_2022 => '2022',
        EnumCommon::PUBLISH_YEAR_2023 => '2023',
        EnumCommon::PUBLISH_YEAR_2024 => '2024',
        EnumCommon::PUBLISH_YEAR_2025 => '2025',
        EnumCommon::PUBLISH_YEAR_2026 => '2026',
        EnumCommon::PUBLISH_YEAR_2027 => '2027',
        EnumCommon::PUBLISH_YEAR_2028 => '2028',
        EnumCommon::PUBLISH_YEAR_2029 => '2029',
        EnumCommon::PUBLISH_YEAR_2030 => '2030',
        EnumCommon::PUBLISH_YEAR_2031 => '2031',
    ],

    "type_value_quy" => [
        'vnd' => 'VNĐ',
        'percent'  => '%'
    ],

    "list_color_chart" => [
        '#D2A143',
        '#5185EC',
        '#CF5F50',
        '#069000',
        '#B64AD1',
        '#46ACC3',
        '#6739C8',
        '#ff0000',
        '#04092f',
        '#e713d5',
        '#681adf',
        '#1adf3d'
    ],
    'alt_default' => '',
    'title_img_default' => '',

    'vip_role_name' => ['super admin', 'moderator', 'approver', 'creator', 'admin', 'administrator'],
    'vip_role_name_publisher' => ['super admin', 'admin', 'administrator', 'moderator'],
    'vip_role_name_admin' => ['super admin', 'admin', 'administrator'],
    'vip_role_id' => [1, 2, 3, 5],

    "list_information_disclosure_category" => [
        1 => 'Bất thường',
        2 => 'Định kỳ',
    ],

    "list_information_disclosure_fund_category" => [
        EnumCommon::CATEGORY_DFVN => 'DFVN',
        EnumCommon::CATEGORY_DFVN_CAF => 'DFVN-CAF',
        EnumCommon::CATEGORY_DFVN_EMF => 'DFVN-EMF',
        EnumCommon::CATEGORY_DFVN_FIX => 'DFVN-FIX',
    ],

];
