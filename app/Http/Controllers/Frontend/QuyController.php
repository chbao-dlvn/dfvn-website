<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ContactRequest;
use App\Models\Agent;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Page;
use App\Repository\ContactRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Psy\Util\Json;

class QuyController extends Controller
{

    public function thongTinQuyDauTu(Request $request)
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_THONG_TIN_QUY_DAU_TU, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_THONG_TIN_QUY_DAU_TU)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort', 'asc')
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();

        $listBanner = [];
        if ($banner) {
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $page->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-thanh-tuu',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name ?? '',//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $banner[0]['detail'][0]['title'],
                    'desc' => $banner[0]['detail'][0]['note'],
                ],
                'h1' => true
            ];

        }
        $mCategory = new Category();
        $cateList = $mCategory->getCategoryQuy(getCurrentLangId());

        return view('frontend.quy.thong_tin_quy_dau_tu', [
            'page' => $page,
            'banner' => $listBanner,
            'cateList' => $cateList
        ]);
    }

}
