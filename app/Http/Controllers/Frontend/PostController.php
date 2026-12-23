<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tag;
use App\Models\Page;
use App\Models\Quys;
use App\Models\Banner;
use App\Models\Layout;
use App\Models\QuyData;
use App\Models\Category;
use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;


class PostController extends Controller
{
    private $cateSlug;
    private $cateId;

    private $pageId;

    private $pageSize = 17;
    private $pageSizeOther = 16;

    private $currentPage = 1;
    private $thongBaoId = 17;

    private $listBC = [
        36 => 33, //quy đơn vị
        37 => 34, //quy lk chung
        38 => 35 //quy hưu trí tự nguyện
    ];

    public function index(Request $request)
    {

        $cateSlug = $request->route('cateSlug', null);
        if (!$cateSlug)
            return redirect()->route('frontend.notFound');

        $this->cateSlug = $cateSlug;

        $mCategory = new Category();
        $cate = $mCategory->getCategoryBySlug($this->cateSlug, getCurrentLangId());

        if (!$cate)
            return redirect()->route('frontend.notFound');

        if ($cate->parent_id !== 0)
            return redirect()->route('frontend.notFound');

        $layout = null;
        if ($cate->layout !== null || $cate->layout !== 0) {
            $layout = Layout::where(['id' => $cate->layout])->get()->first();
        }

        if (!$layout)
            return redirect()->route('frontend.notFound');

        $mPage = new Page();
        $productCate = [];
        $cateChild = null;
        $listHotNews = [];
        if ($cate->parent_id === 0) {
            $cateChild = $mCategory->getListCateChildInOverView($cate->id, getCurrentLangId(), EnumCommon::TYPE_CATEGORY_NEWS, 4)->toArray();

            if (count($cateChild) !== 4)
                return redirect()->route('frontend.notFound');

            foreach ($cateChild as $k => $value) {
                $this->cateId = $value->id;
                if ($k == 2) {
                    $cateChild2 = $mCategory->getListCateChild($this->cateId, getCurrentLangId(), EnumCommon::TYPE_CATEGORY_NEWS)->toArray();

                    if ($cateChild2) {
                        foreach ($cateChild2 as $m => $n) {
                            $this->cateId = $n->id;
                            $page2 = $mPage->getNewsByCate($this->cateId, getCurrentLangId(), 3);
                            $productCate[$k][$this->cateId] = $page2;
                        }
                    }
                } else {
                    $page2 = $mPage->getNewsByCate($this->cateId, getCurrentLangId(), 4);
                    $productCate[$k] = $page2;
                }
            }
            $listHotNews = $mPage->getHotNews(getCurrentLangId(), 5);
        }

        $mBanner = new Banner();
        $banner = $mBanner->getBannerByPosition(EnumCommon::POSITION_BANNER_NEWS, getCurrentLangId());
        $listBanner = [];

        if ($banner) {
            $listBanner = [
                'image' => [
                    'src' => $banner[0]['detail'][0]['image2'],
                    'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                    'image-bg' => $banner[0]['detail'][0]['image'],
                    'alt' => $cate->name ?? 'Daiichi Life Việt Nam', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => '',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ', //require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $cate->name, //require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $cate->name,
                    'desc' => $banner[0]['detail'][0]['note'],
                ],
                'h1' => true
            ];
        }

        $listCateChildD = $this->getCateChildDetail($mCategory, $this->thongBaoId, EnumCommon::TYPE_CATEGORY_NEWS);

        return view(
            'frontend.news.layout_news',
            compact('layout', 'cate', 'cateChild', 'productCate', 'listBanner', 'listHotNews', 'listCateChildD')
        );
    }

    public function listing(Request $request)
    {

        $cateSlug = $request->route('cateSlug', null);
        $cateId = $request->route('cateId', null);
        $this->currentPage = $request->query('page', 1);
        $tab = $request->query('tab', 'all');

        if (!$cateSlug || !$cateId)
            return redirect()->route('frontend.notFound');

        $this->cateSlug = $cateSlug;
        $this->cateId = $cateId;

        $mCategory = new Category();
        $mPage = new Page();
        $page = $mCategory->getCategoryById($this->cateId, getCurrentLangId());

        if (!$page)
            return redirect()->route('frontend.notFound');

        if ($page->alias !== $cateSlug)
            return redirect()->route(
                'frontend.listing',
                ['cateSlug' => $page->alias, 'cateId' => $this->cateId]
            );

        $productCate = [];
        $cateChild = null;

        //lấy cate con
        $listCateChild = $this->getCateChild($mCategory, $this->cateId, EnumCommon::TYPE_CATEGORY_NEWS);
        if ($cateId == 21) { // ban tin khach hang
            $data = $mPage->getAllNewsByCatePaging($listCateChild, getCurrentLangId(), $this->currentPage == 1 ? $this->pageSize : $this->pageSizeOther, 1);
        } else {
            $data = $mPage->getAllNewsByCatePaging($listCateChild, getCurrentLangId(),  $this->currentPage == 1 ? $this->pageSize : $this->pageSizeOther);
        }

        if (isset($page->type) && $page->type === EnumCommon::TYPE_CATEGORY_REPORT) {
            $pageSize = 15;
            if ($page->id == 31)
                $pageSize = 40;
            $listCateChild = $this->getCateChild($mCategory, $this->cateId, EnumCommon::TYPE_CATEGORY_REPORT);
            $data = $mPage->getAllNewsByCatePaging($listCateChild, getCurrentLangId(), $pageSize);
        }

        $mBanner = new Banner();
        if (isset($page->type) && $page->type === EnumCommon::TYPE_CATEGORY_NEWS) {
            $banner = $mBanner->getBannerByPosition(EnumCommon::POSITION_BANNER_NEWS, getCurrentLangId());
        }

        $currentPage = $this->currentPage;

        if (isset($page->type) && $page->type === EnumCommon::TYPE_CATEGORY_NEWS) { //news
            $listBanner = [];

            if ($banner) {
                $listBanner = [
                    'image' => [
                        'src' => $banner[0]['detail'][0]['image2'],
                        'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                        'image-bg' => $banner[0]['detail'][0]['image'],
                        'alt' => $page->name ?? 'Daiichi Life Việt Nam', //option
                        'class' => 'img-banner' //option
                    ],
                    'page_class' => $page->type === EnumCommon::TYPE_CATEGORY_NEWS ? '' : 'child',
                    'breadcrumb' => [
                        [
                            'title' => 'Về trang chủ', //require
                            'name-route' => 'frontend.home', //require
                            // 'params' => [], //option
                            'disable' => false //require
                        ],
                        [
                            'title' => 'Tin tức', //require
                            'name-route' => 'frontend.post', //require
                            'params' => [
                                'cateSlug' => 'tin-tuc'
                            ],
                            'disable' => false //require
                        ],
                        [
                            'title' => $page->name, //require
                            'name-route' => 'frontend.about', //require
                            'params' => [
                                'about' => Lang::get('routes.about')
                            ],
                            'disable' => true //require
                        ]
                    ],
                    'breadcrumbShowMobile' => true, //require
                    'content' => [
                        'title-2' => $page->name,
                        'desc' => $banner[0]['detail'][0]['note'],
                    ],
                    'h1' => true
                ];
                if (!isset($page->cate_id)) {
                    unset($listBanner['breadcrumb'][1]);
                }
            }

            if (count($listCateChild) > 1 && $page->id === $this->thongBaoId) { // là thông báo

                $hotNews = $mPage->getHotNewsByCate($listCateChild, getCurrentLangId(), 5);
                $listCateChildD = $this->getCateChildDetail($mCategory, $this->cateId, EnumCommon::TYPE_CATEGORY_NEWS);

                if ($tab !== 'all') {
                    $data = $mPage->getAllNewsByCatePaging([$tab], getCurrentLangId(),  $this->currentPage == 1 ? $this->pageSize : $this->pageSizeOther);
                }

                return view(
                    'frontend.news.layout_news_listing_thongbao',
                    compact('tab', 'page', 'cateChild', 'productCate', 'listBanner', 'currentPage', 'data', 'hotNews', 'listCateChild', 'listCateChildD')
                );
            } else {
                return view(
                    'frontend.news.layout_news_listing',
                    compact('page', 'cateChild', 'productCate', 'listBanner', 'currentPage', 'data')
                );
            }
        }
        if (isset($page->type) && $page->type === EnumCommon::TYPE_CATEGORY_PRODUCT) { //product
            $dataLayout = json_decode($page->data_layout, true);

            $listBanner = [
                'image' => [
                    'src' => $dataLayout['layout_product_overview__sec0_image_desktop'] ?? '',
                    'src-mobile' => $dataLayout['layout_product_overview__sec0_image_mobile'] ?? '',
                    'image-bg' => $dataLayout['layout_product_overview__sec0_image_bg'] ?? '',
                    'alt' => $page->name ?? '', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => $page->type === EnumCommon::TYPE_CATEGORY_NEWS ? '' : 'child',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ', //require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => 'Tin tức', //require
                        'name-route' => 'frontend.post', //require
                        'params' => [
                            'cateSlug' => 'tin-tuc'
                        ],
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name ?? '', //require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-1' => $dataLayout['layout_product_overview__sec0_sub_title'] ?? $page->name ?? '',
                    'title-2' => $dataLayout['layout_product_overview__sec0_title'] ?? $page->name ?? '',
                    'desc' => $dataLayout['layout_product_overview__sec0_description'] ?? '',
                ],
                'h1' => true
            ];
            if (!isset($page->cate_id)) {
                unset($listBanner['breadcrumb'][1]);
            }

            //lấy cate con
            $listCateChild = $this->getCateChild($mCategory, $cateId, EnumCommon::TYPE_CATEGORY_PRODUCT);
            $product = $mPage->getAllProductByCate($listCateChild, getCurrentLangId());

            $listProduct = [];
            $listRelated = [];
            if ($product) {
                foreach ($product as $k => $value) {

                    if ($value->parent_id !== 0) {
                        $cateParent = $mCategory->getCategoryParent($value->parent_id, getCurrentLangId());

                        if ($cateParent && $cateParent->parent_id !== 0) {
                            $listRelated[$k] = [$value, ['id' => $cateParent->id, 'parent_cate_slug' => $cateParent->alias]];
                        } else {
                            $listRelated[$k] = [$value, ['id' => $cateId, 'parent_cate_slug' => $cateSlug]];
                        }
                    } else
                        $listRelated[$k] = [$value];
                }
            }

            $listProduct['Tất cả'] = $listRelated;
            foreach ($listRelated as $k => $pro) {
                $listProduct[$pro[0]->cate_name][] = $pro;
            }

            //            $listNews = [];
            //            if($page->id == 5  || $page->id == 7){
            //                $listNews = curlGet(config('global.link_sv').'/v1/healthcms/news/list-all-hots-by-category/1/5/INVESTMENT');
            //            }
            //            if($page->id == 6){
            //                $listNews = curlGet(config('global.link_sv').'/v1/healthcms/news/list-all-hots/1/5');
            //            }
            //
            //
            //            if($listNews)
            //                $listNews = json_decode($listNews, true);

            return view(
                'frontend.products.layout_product_overview_frontend',
                compact('page', 'listBanner', 'dataLayout', 'listProduct')
            );
        }
        if (isset($page->type) && $page->type === EnumCommon::TYPE_CATEGORY_REPORT) { //report
            $listBanner = [];
            $banner = $mBanner->getBannerByPosition(EnumCommon::POSITION_BANNER_NEWS, getCurrentLangId());
            if ($banner) {
                $listBanner = [
                    'image' => [
                        'src' => $banner[0]['detail'][0]['image2'],
                        'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                        'image-bg' => $banner[0]['detail'][0]['image'],
                        'alt' => $page->name ?? 'Daiichi Life Việt Nam', //option
                        'class' => 'img-banner' //option
                    ],
                    'page_class' => $page->type === EnumCommon::TYPE_CATEGORY_REPORT ? '' : 'child',
                    'breadcrumb' => [
                        [
                            'title' => 'Về trang chủ', //require
                            'name-route' => 'frontend.home', //require
                            // 'params' => [], //option
                            'disable' => false //require
                        ],
                        [
                            'title' => $page->name, //require
                            'name-route' => 'frontend.about', //require
                            'params' => [
                                'about' => Lang::get('routes.about')
                            ],
                            'disable' => true //require
                        ]
                    ],
                    'breadcrumbShowMobile' => true, //require
                    'content' => [
                        'title-2' => $page->name,
                        'desc' => $banner[0]['detail'][0]['note'],
                    ],
                    'h1' => true
                ];
            }

            return view(
                'frontend.news.layout_report_listing',
                compact('page', 'cateChild', 'productCate', 'listBanner', 'currentPage', 'data')
            );
        }
        if (isset($page->type) && $page->type === EnumCommon::TYPE_CATEGORY_QUY) { //Quỹ
            $dataLayout = json_decode($page->data_layout, true);
            $listBanner = [
                'image' => [
                    'src' => $dataLayout['layout_quy_detail__sec0_image_desktop'] ?? '',
                    'src-mobile' => $dataLayout['layout_quy_detail__sec0_image_mobile'] ?? '',
                    'image-bg' => $dataLayout['layout_quy_detail__sec0_image_bg'] ?? '',
                    'alt' => $page->name ?? '', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-thanh-tuu',
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ', //require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => '...', //require
                        'name-route' => 'frontend.info_quy', //require
                        'params' => [
                            'thong_tin_quy_dau_tu' => Lang::get('routes.thong_tin_quy_dau_tu')
                        ],
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name, //require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $dataLayout['layout_quy_detail__sec0_title'] ?? '',
                    'desc' => $dataLayout['layout_quy_detail__sec0_description'] ?? '',
                ],
                'h1' => true
            ];

            $mQuy = new Quys();
            $mQuyData = new QuyData();
            $listSubQuy = $mQuy->getListQuyByCate($cateId);
            $listColor = config('global.list_color_chart');
            $dataQuy = [];
            if ($listSubQuy) {
                foreach ($listSubQuy as $k => $value) {
                    $data = $mQuyData->getLastData($value->id);
                    array_push($dataQuy, [$value, $data, $listColor[$k] ?? []]);
                }
            }
            $currentYear = (int)date('Y');
            $listBC = [];

            if (isset($this->listBC[$page->id])) {
                for ($i = $currentYear; $i > 1990; $i--) {
                    $listBaoCao = $mPage->getBaoCaoTaiChinh(getCurrentLangId(), $this->listBC[$page->id], $i);
                    if ($listBaoCao)
                        $listBC[$i] = $listBaoCao;
                }
            }

            return view(
                'frontend.quy.quy_detail',
                compact('page', 'listBanner', 'dataLayout', 'dataQuy', 'listBC')
            );
        }
    }

    public function detail(Request $request)
    {

        $postSlug = $request->route('postSlug', null);
        $postId = $request->route('postId', null);
        $cateSlug = $request->route('cateSlug', null);
        $cateId = $request->route('cateId', null);

        $domain = $_SERVER['SERVER_NAME'];

        // Redirect HCO to HCO3
        if ($postSlug == 'bao-hiem-cham-soc-suc-khoe-toan-cau' && $postId == 52 && $cateSlug == 'bao-ve-va-cham-soc-suc-khoe' && $cateId == 6)
            return redirect()->route('frontend.post_detail', ['cateSlug' => $cateSlug, 'cateId' => $cateId, 'postSlug' => 'bao-hiem-cham-soc-suc-khoe-toan-cau-24-7', 'postId' =>  2755]);


        if (!$postSlug || !$postId || !$cateSlug || !$cateId)
            return redirect()->route('frontend.notFound');

        $flag = true;
        $mCate = new Category();

        $category = $mCate->getCategoryById($cateId, getCurrentLangId());
        if (!$category)
            return redirect()->route('frontend.notFound');

        if ($category->alias !== $cateSlug)
            $flag = false;

        $mPage = new Page();
        $page = $mPage->getPageById($postId, getCurrentLangId());

        if (!$page) {
            if (str_contains($domain, 'cms') || str_contains($domain, 'dlvnuat') || str_contains($domain, 'dlvnwebuat') || str_contains($domain, 'uat.starseed.fr') || str_contains($domain, 'laravel-starseed.com') || str_contains($domain, 'daichi.starseed.fr') || str_contains($domain, '127.0.0.1')) {
                Session::put('beforeLogin', $request->url());
                return redirect()->route('admin.login');
            }
            return redirect()->route('frontend.notFound');
        }

        if ($page->alias !== $postSlug)
            $flag = false;

        if ($flag === false) {
            return redirect()->route(
                'frontend.post_detail',
                ['cateSlug' => $category->alias, 'cateId' => $cateId, 'postSlug' => $page->alias, 'postId' => $postId]
            );
        }

        $this->pageId = $page->id;

        $tags = Tag::whereHas('page', function ($query) {
            $query->where('page_id', $this->pageId);
        })->with('detail', function ($query) {
            $query->where('language_id', getCurrentLangId());
        })->get()->toArray();

        $layout = null;
        if ($page->layout !== null || $page->layout !== 0) {
            $layout = Layout::where(['id' => $page->layout])->get()->first();
        }

        if (!$layout)
            return redirect()->route('frontend.notFound');

        if ($page->type === 4 && $page->type_layout == EnumCommon::TYPE_LAYOUT_PAGE_TEXT) {
            if ($page->alias !== $page->alias)
                return redirect()->route(
                    'frontend.post_detail',
                    ['cateSlug' => $category->alias, 'cateId' => $cateId, 'postSlug' => $page->alias, 'postId' => $postId]
                );

            $mBanner = new Banner();
            if ((isset($page->type) && $page->type === EnumCommon::TYPE_CATEGORY_NEWS) || $page->type == 0) {
                $banner = $mBanner->getBannerByPosition(EnumCommon::POSITION_BANNER_NEWS, getCurrentLangId());
            }

            $listBanner = [];

            if ($banner) {
                $listBanner = [
                    'image' => [
                        'src' => $banner[0]['detail'][0]['image2'],
                        'src-mobile' => $banner[0]['detail'][0]['image_mobile'],
                        'image-bg' => $banner[0]['detail'][0]['image'],
                        'alt' => $page->name ?? 'Daiichi Life Việt Nam', //option
                        'class' => 'img-banner' //option
                    ],
                    'page_class' =>  'banner-simple',
                    'breadcrumb' => [
                        [
                            'title' => 'Về trang chủ', //require
                            'name-route' => 'frontend.home', //require
                            // 'params' => [], //option
                            'disable' => false //require
                        ],
                        [
                            'title' => $page->name, //require
                            'name-route' => 'frontend.about', //require
                            'params' => [
                                'about' => Lang::get('routes.about')
                            ],
                            'disable' => true //require
                        ]
                    ],
                    'breadcrumbShowMobile' => true, //require
                    'content' => [
                        'title-2' => $page->name,
                        'desc' => $banner[0]['detail'][0]['note'],
                    ],
                    'h1' => true
                ];
                if (!isset($page->cate_id)) {
                    unset($listBanner['breadcrumb'][1]);
                }
            }

            return view(
                'frontend.news.layout_text_page',
                compact('page', 'listBanner')
            );
        }
        if ($page->type === 2) { //product

            $dataLayout = json_decode($page->data_layout, true);

            $listBanner = [
                'image' => [
                    'src' => $dataLayout['layout_product_detail__sec0_image_desktop'] ?? '',
                    'src-mobile' => $dataLayout['layout_product_detail__sec0_image_mobile'] ?? '',
                    'image-bg' => $dataLayout['layout_product_detail__sec0_image_bg'] ?? '',
                    'alt' => $page->name ?? '', //option
                    'class' => 'img-banner' //option
                ],
                'page_class' => 'child banner-about-us page-' . $page->id,
                'breadcrumb' => [
                    [
                        'title' => 'Về trang chủ', //require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name ?? '', //require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-1' => $dataLayout['layout_product_detail__sec0_sup_title'] ?? $page->name ?? '',
                    'title-2' => $dataLayout['layout_product_detail__sec0_title'] ?? $page->name ?? '',
                    'desc' => $dataLayout['layout_product_detail__sec0_description'] ?? '',
                    'external_link_1' => $dataLayout['layout_product_detail__sec0_link'] ?? '',
                    'external_link_1_title' => $dataLayout['layout_product_detail__sec0_text_link'] ?? ''
                ],
                'h1' => true
            ];

            $related = $mPage->getChild($page->id, getCurrentLangId());

            $listRelated = [];
            if ($related) {
                foreach ($related as $k => $value) {

                    if ($value->parent_id !== 0) {
                        $cateParent = $mCate->getCategoryParent($value->parent_id, getCurrentLangId());
                        if ($cateParent) {
                            $listRelated[$k] = [$value, ['id' => $cateParent->id, 'parent_cate_slug' => $cateParent->alias]];
                        }
                    } else
                        $listRelated[$k] = [$value];
                }
            }

            $kenhPP = [];
            for ($i = 1; $i <= 20; $i++) {
                if (
                    isset($dataLayout['layout_product_detail__sec5_slide' . $i]) &&
                    $dataLayout['layout_product_detail__sec5_slide' . $i] !== null
                ) {
                    array_push($kenhPP, $dataLayout['layout_product_detail__sec5_slide' . $i]);
                }
            }

            return view(
                'frontend.products.layout_product_detail_frontend',
                compact('layout', 'page', 'listBanner', 'tags', 'dataLayout', 'listRelated', 'kenhPP')
            );
        }
        if ($page->type === 3) { //tuyendung
            return view('backend.partials.form.layout.' . $layout['path'], compact('layout', 'page', 'tags', 'related'));
        }
        if ($page->type === 4 || $page->type === 5) { //news
            $listTags = [];
            if ($tags) {
                foreach ($tags as $tag) {
                    array_push($listTags, $tag['id']);
                }
            }
            $related = $mPage->getRelatedPage($listTags, $this->pageId, $cateId, getCurrentLangId(), 4);

            if ($layout->toArray()['type'] === EnumCommon::TYPE_LAYOUT_BAN_TIN_KH)
                return view('frontend.news.layout_bantinkhachhang', compact('layout', 'page', 'tags', 'related'));
            else
                return view('frontend.news.layout_news_detail', compact('layout', 'page', 'tags', 'related'));
        }
    }
    public function viewfile(Request $request)
    {
        $postId = $request->route('postId', null);

        if (!$postId)
            return redirect()->route('frontend.notFound');

        if (!is_numeric($postId)) {
            $postId = str_replace('@', '/', $postId);
            if (!base64_decode($postId, true))
                return redirect()->route('frontend.notFound');

            $layout = null;
            $page = new Page();
            $pathFile = $this->defs(base64_decode($postId, true), 15);
            $page->thumbnail_product = $pathFile;
            return view('frontend.news.layout_view_file', compact('layout', 'page'));
        }

        $mPage = new Page();
        $page = $mPage->getPageById($postId, getCurrentLangId());


        if (!$page) {
            if (str_contains($domain, 'cms') || str_contains($domain, 'dlvnuat') || str_contains($domain, 'dlvnwebuat') || str_contains($domain, 'uat.starseed.fr') || str_contains($domain, 'laravel-starseed.com') || str_contains($domain, 'daichi.starseed.fr') || str_contains($domain, '127.0.0.1')) {
                Session::put('beforeLogin', $request->url());
                return redirect()->route('admin.login');
            }
            return redirect()->route('frontend.notFound');
        }

        $layout = null;
        if ($page->layout !== null || $page->layout !== 0) {
            $layout = Layout::where(['id' => $page->layout])->get()->first();
        }

        if (!$layout)
            return redirect()->route('frontend.notFound');


        return view(
            'frontend.news.layout_view_file',
            compact('layout', 'page')
        );
    }

    public function redirect(Request $request)
    {
        $postId = $request->route('postId', null);
        $cateId = $request->route('cateId', null);

        if ($cateId !== null && $postId !== null) {
            // redirect to post

            $mCate = new Category();
            $category = $mCate->getCategoryByOldId($cateId, getCurrentLangId());

            if (!$category)
                return redirect()->route('frontend.notFound');

            $mPage = new Page();
            $page = $mPage->getPageByOldId($postId, getCurrentLangId());

            if (!$page)
                return redirect()->route('frontend.notFound');

            return redirect()->route('frontend.post_detail', [
                'cateSlug' => $category->alias,
                'cateId' => $category->id,
                'postSlug' => $page->alias,
                'postId' => $page->id
            ]);
        } else {
            // redirect to cate
            $mCate = new Category();
            $category = $mCate->getCategoryByOldId($cateId, getCurrentLangId());

            if (!$category)
                return redirect()->route('frontend.notFound');

            return redirect()->route('frontend.listing', [
                'cateSlug' => $category->alias,
                'cateId' => $category->id
            ]);
        }
    }

    private function getCateChild(Category $mCategory, $cateId, $type)
    {
        $temp = [];
        $cateChild = $mCategory->getListCateChild($cateId, getCurrentLangId(), $type)->toArray();

        if ($cateChild) {
            foreach ($cateChild as $c) {
                array_push($temp, (int)$c->id);
                $this->getCateChild($mCategory, $c->id, $type);
            }
        } else {
            array_push($temp, (int)$cateId);
        }
        return $temp;
    }

    private function getCateChildDetail(Category $mCategory, $cateId, $type)
    {
        $temp = [];
        $cateChild = $mCategory->getListCateChild($cateId, getCurrentLangId(), $type)->toArray();

        if ($cateChild) {
            foreach ($cateChild as $c) {
                array_push($temp, [(int)$c->id, $c->name]);
                $this->getCateChildDetail($mCategory, $c->id, $type);
            }
        } else {
            array_push($temp, (int)$cateId);
        }
        return $temp;
    }

    private function obfs($value, $key, $n = 126)
    {
        if (!(is_numeric($key) && $key % 1 === 0)) {
            return $value;
        }
        $chars = str_split($value);
        foreach ($chars as $i => $c) {
            $c_ord = ord($c);
            if ($c_ord <= $n) {
                $chars[$i] = chr(($c_ord + $key) % $n);
            }
        }
        return implode('', $chars);
    }

    private function defs($value, $key, $n = 126)
    {
        if (!(is_numeric($key) && $key % 1 === 0)) {
            return $value;
        }
        return $this->obfs($value, $n - $key, $n);
    }
}
