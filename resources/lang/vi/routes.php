<?php
$result = getCached('tuyendung_landing_page');

if(empty($result)){
    $mPage                        = new App\Models\Page();
    $pageMain = $mPage->getLayoutPage(App\Enums\EnumCommon::TYPE_LAYOUT_LDP_TUYEN_DUNG, 1);
    $result = 'tuyendung_landing_page';
    if($pageMain && !empty($pageMain->alias)){
        $result = $pageMain->alias;
    }
    setCached('tuyendung_landing_page', $result, 60 * 60);
}

return [
    'promotion' => 'khuyen-mai',
    'store' => 'sieu-thi',
    'contact' => 'lien-he',
    'chooseStore' => 'dat-lam-yeu-thich',
    'cs' => 'dich-vu-khach-hang',
    'about' => 'gioi-thieu',
    'tuyendung' => 'tuyen-dung',
    'tuyendung_listing' => 'co-hoi-nghe-nghiep',
    'tuyendung_listing_landing_page' => 'viec-lam-ldp',
    'an_toan_tich_luy_tai_chinh' => 'an-toan-tich-luy-tai-chinh',
    'bao_ve_va_cham_soc_suc_khoe' => 'bao-ve-va-cham-soc-suc-khoe',
    'phuc_loi_nv_dn' => 'phuc-loi-nhan-vien-doanh-nghiep',
    'quy_vi_cuoc_song_tuoi_dep' => 'quy-vi-cuoc-song-tuoi-dep',
    'tuyendung_landing_page' => $result,
    'giai_phap_bao_hiem' => 'giai-phap-bao-hiem',
    'dfvn' => 'dfvn',
    'thanh_tuu' => 'thanh-tuu-giai-thuong',
    'tap_doan' => 've-tap-doan-dai-ichi',
    'tags' => 'chu-de',
    'thong_tin_quy_dau_tu' => 'thong-tin-quy-dau-tu',
    'dfvn_quy'=> 'quy-dau-tu-mo-dfvn',
    'tuyensinh'=> 'chuong-trinh-uu-tien-tuyen-sinh',
    'calculate_tool'=> 'lap-ke-hoach-bao-hiem',
    'calculate_tool_v2'=> 'lap-ke-hoach-bao-hiem-v2'
];
