<?php
$result = getCached('tuyendung_landing_page');

if(empty($result)){
    $mPage                        = new App\Models\Page();
    $pageMain = $mPage->getLayoutPage(App\Enums\EnumCommon::TYPE_LAYOUT_LDP_TUYEN_DUNG, 1);
    $result = 'tuyendung_landing_page';
    if($pageMain && !empty($pageMain->alias)) {
        $result = $pageMain->alias;
    }
    setCached('tuyendung_landing_page', $result, 60 * 60);
}

return [
    'promotion' => 'promotion',
    'store' => 'store',
    'contact' => 'contact',
    'chooseStore' => 'choose',
    'cs' => 'dich-vu-khach-hang-en',
    'about' => 'about',
    'tuyendung' => 'tuyen-dung-en',
    'tuyendung_listing' => 'co-hoi-nghe-nghiep-en',
    'tuyendung_listing_landing_page' => 'viec-lam-ldp-en',
    'an_toan_tich_luy_tai_chinh' => 'an-toan-tich-luy-tai-chinh-en',
    'bao_ve_va_cham_soc_suc_khoe' => 'bao-ve-va-cham-soc-suc-khoe-en',
    'phuc_loi_nv_dn' => 'phuc-loi-nhan-vien-doanh-nghiep-en',
    'quy_vi_cuoc_song_tuoi_dep' => 'quy-vi-cuoc-song-tuoi-dep-en',
    'tuyendung_landing_page' => $result,
    'giai_phap_bao_hiem' => 'giai-phap-bao-hiem-en',
    'dfvn' => 'dfvn-en',
    'thanh_tuu' => 'thanh-tuu-giai-thuong-en',
    'tap_doan' => 've-tap-doan-dai-ichi-en',
    'tags' => 'tags',
    'thong_tin_quy_dau_tu' => 'thong-tin-quy-dau-tu-en',
    'dfvn_quy'=> 'quy-dau-tu-mo-dfvn-en',
    'tuyensinh'=> 'chuong-trinh-uu-tien-tuyen-sinh-en',
    'calculate_tool'=> 'lap-ke-hoach-bao-hiem-en',
    'calculate_tool_v2'=> 'lap-ke-hoach-bao-hiem-v2-en'
];
