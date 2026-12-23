<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Page;
use App\Models\Slide;
use App\Models\Banner;
use App\Models\Options;
use App\Models\Category;
use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;

class TuyenDungController extends Controller
{
    private $cateNewId = 29;
    private $limitcateNewId = 4;
    private $cateId = 28;
    private $limitcateId = 6;
//    private $perPage = 14;
    private $perPage = 6;

    private $perPageList = 6;
    private $linkLimit = 6;

    public function index()
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TUYENDUNG, getCurrentLangId());

        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_TUYENDUNG)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort', 'asc')
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        $listBanner = [];
        $temps = Category::where(['id' => $this->cateId])->first();
        $cate = $temps->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
        $temps = Category::where(['id' => $this->cateNewId])->first();
        $cateNew = $temps->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
        if ($banner) {
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $page->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-tuyen-dung',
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

        //get tuyen dung
        $tintuyendung = $mPage->getArrayNewsByCate($this->cateNewId, getCurrentLangId(), $this->limitcateNewId);

        // get option featured
        $optionArr = config('global.type_career_category');
        $option = [];
        foreach ($optionArr as $key => $val) {
            $tmp = $mPage->getNewsByType($key, getCurrentLangId(), $this->limitcateId);
            foreach ($tmp as $k => $t) {
                $pageTmp = Page::where(['id' => $t['id']])->first();
                foreach ($pageTmp->option()->get() as $v) {
                    $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
                    $top['type'] = $v->type;
                    if ($v->type == 3)
                        $tmp[$k]['optionDiadiem'] = $top;
                    $tmp[$k]['option'][] = $top;
                }

            }
            $option[$key]['detail'][] = [
                'options_id' => $key,
                'name' => $val
            ];
            $option[$key]['list'] = $tmp;
        }
        //dd($option);
        // get option all
        $optionAll = $mPage->getArrayNewsByCate($this->cateId, getCurrentLangId(), $this->limitcateId);

        foreach ($optionAll as $key => $val) {
            $pageTmp = Page::where(['id' => $val['id']])->first();
            foreach ($pageTmp->option()->get() as $k => $v) {
                $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
                $top['type'] = $v->type;
                $optionAll[$key]['option'][] = $top;
                if ($v->type == 3)
                    $optionAll[$key]['optionDiadiem'] = $top;
                if ($k == 0)
                    $optionAll[$key]['options_name'] = $top['name'];
            }
        }

        return view('frontend.tuyen_dung.tuyendung', [
            'page' => $page,
            'banner' => $listBanner,
            'cateNew' => $cateNew,
            'cate' => $cate,
            'tintuyendung' => $tintuyendung,
            'option' => $option,
            'optionAll' => $optionAll,
        ]);
    }

    public function listing(Request $request)
    {

        $idActive = $request->get('id', null);
        $diadiem = $request->get('location', null);
        $phongban = $request->get('phong-ban', null);
        $currentPage = (int) $request->query('page', 1);
        $linkLimit = $this->linkLimit;

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TUYENDUNG_LISTING, getCurrentLangId());

        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_TUYENDUNG_LISTING)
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
                'page_class' => 'child banner-tuyen-dung child-short',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => 'Tuyển dụng',//require
                        'name-route' => 'frontend.tuyendung', //require
                        'params' => [
                            'tuyendung' => Lang::get('routes.tuyendung')
                        ],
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

        //get option phong ban
        $optionPhongBanObj = Options::where(['status' => EnumCommon::STATUS_ACTIVE, 'type' => EnumCommon::TYPE_CAREER_PHONGBAN])
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        foreach ($optionPhongBanObj as $key => $val) {
            $optionPhongBan[$val['id']] = $val['detail'][0]['name'];
        }

        $optionPhongBan[0] = 'Tất cả';
        ksort($optionPhongBan);

        //get option diadiem
        $optionDiadiemObj = Options::where(['status' => EnumCommon::STATUS_ACTIVE, 'type' => EnumCommon::TYPE_CAREER_DIADIEM])
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        foreach ($optionDiadiemObj as $key => $val) {
            $optionDiadiem[$val['id']] = $val['detail'][0]['name'];
        }
        $optionDiadiem[0] = 'Tất cả';
        ksort($optionDiadiem);

        // get option featured
        $optionArr = config('global.type_career_category');
        $option = [];
        foreach ($optionArr as $key => $val) {
            $option[$key]['detail'][] = [
                'id' => $key,
                'name' => $val
            ];
            $option[$key]['id'] = $key;
        }

        // get option all
        $optionAll = $mPage->getNewsByCateActive($idActive,$diadiem, $phongban, $this->cateId, getCurrentLangId(), $this->perPageList, $currentPage);

        foreach ($optionAll as $key => $val) {

            $pageTmp = Page::where(['id' => $val['id']])->first();
            foreach ($pageTmp->option()->get() as $k => $v) {
                $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();

                $top['type'] = $v->type;
                $optionAll[$key]['option'][] = $top;
                if ($v->type == 3)
                    $optionAll[$key]['optionDiadiem'] = $top;
                if ($v->type == 1) {
                    $optionAll[$key]['options_name'] = $top['name'];
                }
                if ($k == 0)
                    $optionAll[$key]['options_name'] = $top['name'];
            }
        }

        $optionAll->withPath(route('frontend.tuyendung_listing', [
            'phong-ban'=> $phongban,
            'location'=> $diadiem ,
            'tuyendung_listing' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_listing'
            )]));

        return view('frontend.tuyen_dung.listing', compact(
            'idActive',
            'optionAll',
            'option',
            'page',
            'currentPage',
            'linkLimit',
            'listBanner',
            'optionPhongBan',
            'optionDiadiem',
            'diadiem',
            'phongban',
        ));
    }

    public function detail(Request $request)
    {
        $slug = $request->route('slug', null);
        $id = $request->route('id', null);



        $mPage = new Page();
        //get detail Page
        $detail = $mPage->getDetailPageById($id, getCurrentLangId());
        $domain = $_SERVER['SERVER_NAME'];

        if (!$detail){
            if(str_contains($domain, 'cms') || str_contains($domain, 'dlvnuat') || str_contains($domain, 'dlvnwebuat') || str_contains($domain, 'uat.starseed.fr') || str_contains($domain, 'laravel-starseed.com') || str_contains($domain, 'daichi.starseed.fr') || str_contains($domain, '127.0.0.1')){
                Session::put('beforeLogin', $request->url());
                return redirect()->route('admin.login');
            }

            return redirect()->route('frontend.tuyendung_listing', [
                'tuyendung_listing' => Lang::get('routes.tuyendung_listing')
            ]);
        }

        if($slug != $detail->alias)
            return redirect()->route('frontend.tuyendung_detail', [
                'slug' => $detail->alias,
                'id' => $detail->id,
                'tuyendung_listing' => Lang::get('routes.tuyendung_listing')
            ]);

        $detailOBj= Page::where(['id' => $id])->first();
        $option = [];

        foreach ($detailOBj->option()->get() as $k => $v) {
            $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
            $option[$v->type] = $top;
        }

            // get option all
        $otherPage = $mPage->getArrayNewsByCate($this->cateId, getCurrentLangId(), 3, $detail->id);

        foreach ($otherPage as $key => $val) {
            $pageTmp = Page::where(['id' => $val['id']])->first();
            foreach ($pageTmp->option()->get() as $k => $v) {
                $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
                $top['type'] = $v->type;
                $otherPage[$key]['option'][] = $top;
                if ($v->type == 3)
                    $otherPage[$key]['optionDiadiem'] = $top;
                if ($k == 0)
                    $otherPage[$key]['options_name'] = $top['name'];
            }
        }

        return view('frontend.tuyen_dung.detail', compact('otherPage','option','detail'));
    }

    public function landingPage()
    {
        $mPage = new Page();
        $pageMain = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_LDP_TUYEN_DUNG, getCurrentLangId());

        if(!$pageMain)
            return redirect()->route('frontend.notFound');


        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_LANDING_PAGE_TUYEN_DUNG)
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
                    'alt' => $pageMain->name ??'', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-GPBH banner-about-us',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $pageMain->name ?? '',//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.cs')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $banner[0]['detail'][0]['title'],
                    'desc' => $banner[0]['detail'][0]['note'],
                    'external_link_1' =>  $banner[0]['link_to'] ?? '',
                    'external_link_1_title' => 'Ứng tuyển ngay!', //TODO check it $dataLayout['layout_product_detail__sec0_text_link']??'',
                    'external_link_icon' => 'arrow-right'
                ],
                'h1' => true
            ];

        }

        // get option featured
        $optionArr = config('global.type_career_category');
        $option = [];
        foreach ($optionArr as $key => $val) {
            $tmp = $mPage->getNewsByType($key, getCurrentLangId(), $this->limitcateId, 1);
            foreach ($tmp as $k => $t) {
                $pageTmp = Page::where(['id' => $t['id']])->first();
                foreach ($pageTmp->option()->get() as $v) {
                    $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
                    $top['type'] = $v->type;
                    if ($v->type == 3)
                        $tmp[$k]['optionDiadiem'] = $top;
                    $tmp[$k]['option'][] = $top;
                }

            }
            $option[$key]['detail'][] = [
                'options_id' => $key,
                'name' => $val
            ];
            $option[$key]['list'] = $tmp;
        }

        // get option all
        $optionAll = $mPage->getArrayNewsByCate($this->cateId, getCurrentLangId(), $this->limitcateId, 0, 1);

        foreach ($optionAll as $key => $val) {
            $pageTmp = Page::where(['id' => $val['id']])->first();
            foreach ($pageTmp->option()->get() as $k => $v) {
                $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
                $top['type'] = $v->type;
                $optionAll[$key]['option'][] = $top;
                if ($v->type == 3)
                    $optionAll[$key]['optionDiadiem'] = $top;
                if ($k == 0)
                    $optionAll[$key]['options_name'] = $top['name'];
            }
        }

        $mSlide = new Slide();
        $listSlideAlbum = $mSlide->getSlideByType(getCurrentLangId(), EnumCommon::TYPE_SLIDE_ALBUM_LDP_TUYEN_DUNG);

        $list = [];
        if ($listSlideAlbum){
            foreach ( $listSlideAlbum as $value){
                $list[] = $value->image;
            }
        }

        return view('frontend.tuyen_dung.landing_page', [
            'data' => $pageMain, 'banner' => $listBanner,
            'option' => $option,
            'optionAll' => $optionAll,
            'img_container_class' => 'container ldp-tuyen-dung-banner',
            'listSlideAlbum' => $list,
            //'desc_class' => 'qvcstd-banner-desc',
            //'title_class' => 'qvcstd-banner-title'
        ]);
    }

    public function listingLandingPage(Request $request)
    {
        $idActive = $request->get('id', null);
        $diadiem = $request->get('location', null);
        $phongban = $request->get('phong-ban', null);
        $currentPage = (int) $request->query('page', 1);
        $linkLimit = $this->linkLimit;

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TUYENDUNG_LISTING_LDP, getCurrentLangId());
        $pageMain = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_LDP_TUYEN_DUNG, getCurrentLangId());

        if(!$pageMain)
            return redirect()->route('frontend.notFound');


        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_LANDING_PAGE_TUYENDUNG_LISTING)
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
                'page_class' => 'child banner-tuyen-dung child-short',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $pageMain->name,//require
                        'name-route' => 'frontend.tuyendung_landing_page', //require
                        'params' => [
                            'tuyendung_landing_page' => Lang::get('routes.tuyendung_landing_page')
                        ],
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

        //get option phong ban
        $optionPhongBanObj = Options::where(['status' => EnumCommon::STATUS_ACTIVE, 'type' => EnumCommon::TYPE_CAREER_PHONGBAN])
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        foreach ($optionPhongBanObj as $key => $val) {
            $optionPhongBan[$val['id']] = $val['detail'][0]['name'];
        }
        $optionPhongBan[0] = 'Tất cả';
        ksort($optionPhongBan);
        //get option diadiem
        $optionDiadiemObj = Options::where(['status' => EnumCommon::STATUS_ACTIVE, 'type' => EnumCommon::TYPE_CAREER_DIADIEM])
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get()->toArray();
        foreach ($optionDiadiemObj as $key => $val) {
            $optionDiadiem[$val['id']] = $val['detail'][0]['name'];
        }
        $optionDiadiem[0] = 'Tất cả';
        ksort($optionDiadiem);

        // get option featured
        $optionArr = config('global.type_career_category');
        $option = [];
        foreach ($optionArr as $key => $val) {
            $option[$key]['detail'][] = [
                'id' => $key,
                'name' => $val
            ];
            $option[$key]['id'] = $key;
        }

        // get option all
        $optionAll = $mPage->getNewsByCateActive($idActive,$diadiem, $phongban, $this->cateId, getCurrentLangId(), $this->perPageList, $currentPage, 1);

        foreach ($optionAll as $key => $val) {

            $pageTmp = Page::where(['id' => $val['id']])->first();
            foreach ($pageTmp->option()->get() as $k => $v) {
                $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
                $top['type'] = $v->type;
                $optionAll[$key]['option'][] = $top;
                if ($v->type == 3)
                    $optionAll[$key]['optionDiadiem'] = $top;
                if ($v->type == 1) {
                    $optionAll[$key]['options_name'] = $top['name'];
                    continue;
                }
                if ($k == 0)
                    $optionAll[$key]['options_name'] = $top['name'];
            }
        }

        $optionAll->withPath(route('frontend.tuyendung_listing_landing_page', [
            'phong-ban'=> $phongban,
            'location'=> $diadiem ,
            'tuyendung_listing_landing_page' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_listing_landing_page'
            )]));

        return view('frontend.tuyen_dung.listing_landing_page', compact(
            'idActive',
            'optionAll',
            'option',
            'page',
            'currentPage',
            'linkLimit',
            'listBanner',
            'optionPhongBan',
            'optionDiadiem',
            'diadiem',
            'phongban',
        ));
    }

    public function detailLandingPage(Request $request)
    {
        $slug = $request->route('slug', null);
        $id = $request->route('id', null);

        $mPage = new Page();
        //get detail Page
        $detail = $mPage->getDetailPageById($id, getCurrentLangId());
        $pageMain = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TUYENDUNG_LISTING_LDP, getCurrentLangId());
        $domain = $_SERVER['SERVER_NAME'];

        if(!$detail){
            if(str_contains($domain, 'cms') || str_contains($domain, 'dlvnuat') || str_contains($domain, 'dlvnwebuat') || str_contains($domain, 'uat.starseed.fr') || str_contains($domain, 'laravel-starseed.com') || str_contains($domain, 'daichi.starseed.fr') || str_contains($domain, '127.0.0.1')){
                Session::put('beforeLogin', $request->url());
                return redirect()->route('admin.login');
            }
            return redirect()->route('frontend.tuyendung_listing_landing_page', [
                'tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')
            ]);
        }

        if($slug != $detail->alias)
            return redirect()->route('frontend.tuyendung_detail_landing_page', [
                'slug' => $detail->alias,
                'id' => $detail->id,
                'tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')
            ]);

        $detailOBj= Page::where(['id' => $id])->first();
        $option = [];
        foreach ($detailOBj->option()->get() as $k => $v) {
            $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
            $option[$v->type] = $top;
        }

        // get option all
        $otherPage = $mPage->getArrayNewsByCate($this->cateId, getCurrentLangId(), 3,  $detail->id, 1);

        foreach ($otherPage as $key => $val) {
            $pageTmp = Page::where(['id' => $val['id']])->first();
            foreach ($pageTmp->option()->get() as $k => $v) {
                $top = $v->detail()->where('language_id', '=', getCurrentLangId())->first()->toArray();
                $top['type'] = $v->type;
                $otherPage[$key]['option'][] = $top;
                if ($v->type == 3)
                    $otherPage[$key]['optionDiadiem'] = $top;
                if ($k == 0)
                    $otherPage[$key]['options_name'] = $top['name'];
            }
        }

        return view('frontend.tuyen_dung.detail_landing_page', compact('pageMain','otherPage','option','detail'));
    }

    public function tuyenSinh(){


        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CHUONG_TRINH_UU_TIEN_TUYEN_SINH, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_CHUONG_TRINH_UU_TIEN_TUYEN_SINH)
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

        $mSlide = new Slide();
        $listUniversity = $mSlide->getSlideByType(getCurrentLangId(), EnumCommon::TYPE_LIST_UNIVERSITY);

        return view('frontend.tuyen_dung.tuyen-sinh', compact('page', 'listBanner', 'listUniversity'));
    }
}
