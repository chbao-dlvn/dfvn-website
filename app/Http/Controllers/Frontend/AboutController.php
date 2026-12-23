<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Page;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class AboutController extends Controller
{
    private $cateBaoCaoTaiChinh = 32;
    private $cateNewsThanhTuu = 42;

    public function index()
    {

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_ABOUT, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_ABOUT)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort','asc')
            ->with('detail', function($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        $listBanner = [];

        if ($banner){
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $page->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-about-us',
                'breadcrumb' =>[
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name??'',//require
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
        $mSlide = new Slide();
        $listSlide = $mSlide->getSlideByType(getCurrentLangId(), EnumCommon::TYPE_SLIDE_PAGE_ABOUT_SECTION_2);

        $currentYear = (int)date('Y');
        $listBC = [];

        for ($i = $currentYear; $i >= 0; $i--){
            $listBaoCao = $mPage->getBaoCaoTaiChinh(getCurrentLangId(), $this->cateBaoCaoTaiChinh, $i);
            if ($listBaoCao)
                $listBC[$i] = $listBaoCao;

            if (count($listBC) == 3)
                break;
        }

        return view('frontend.about.about',['data' => $page, 'banner' => $listBanner, 'slide' => $listSlide, 'listBC' => $listBC]);
    }

    public function dfvn(){

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_DFVN, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_DFVN)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort','asc')
            ->with('detail', function($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        $listBanner = [];

        if ($banner){
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $page->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'banner-simple',
                'breadcrumb' =>[
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name??'',//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $banner[0]['detail'][0]['title'] ?? $page->name??''
                ],
                'h1' => true
            ];

        }

        return view('frontend.about.dfvn',['page' => $page, 'listBanner' => $listBanner]);
    }

    public function thanhTuu(){

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_THANH_TUU, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_THANH_TUU)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort','asc')
            ->with('detail', function($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        $listBanner = [];

        if ($banner){
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $page->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-thanh-tuu',
                'breadcrumb' =>[
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name??'',//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $banner[0]['detail'][0]['title'] ?? $page->name??'',
                    'desc' => $banner[0]['detail'][0]['note']??'',
                ],
                'h1' => true
            ];

        }

        $news = $mPage->getNewsByCate($this->cateNewsThanhTuu, getCurrentLangId(), 100000);

        $listNews = [];
        if ($news){
            foreach ($news as $new){
                $listNews[date('Y', strtotime($new->published_at))][] = $new;
            }
        }

        return view('frontend.about.thanh-tuu',['page' => $page, 'listBanner' => $listBanner, 'listNews' => $listNews]);
    }

    public function tapDoan(){

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TAP_DOAN, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_TAP_DOAN)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort','asc')
            ->with('detail', function($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        $listBanner = [];

        if ($banner){
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $page->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-thanh-tuu',
                'breadcrumb' =>[
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name??'',//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $banner[0]['detail'][0]['title'] ?? $page->name??'',
                    'desc' => $banner[0]['detail'][0]['note']??'',
                ],
                'h1' => true
            ];

        }
        $mSlide = new Slide();
        $listQuocGia = $mSlide->getSlideByType(getCurrentLangId(), EnumCommon::TYPE_SLIDE_QUOC_GIA);

        $listCotMoc = $mSlide->getSlideByType(getCurrentLangId(), EnumCommon::TYPE_SLIDE_COT_MOC, 'desc');

        $dataCotMoc = [];
        if ($listCotMoc){
            foreach ($listCotMoc as $value){
                $dataCotMoc[$value->year][] = $value;
            }
        }

        return view('frontend.about.tap-doan',[
            'page' => $page,
            'listBanner' => $listBanner,
            'listQuocGia' => $listQuocGia,
            'dataCotMoc' => $dataCotMoc
        ]);
    }
}
