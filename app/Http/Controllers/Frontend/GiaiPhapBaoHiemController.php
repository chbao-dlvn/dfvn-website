<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class GiaiPhapBaoHiemController extends Controller
{
    private $listCateChild = [];
    private $langIdDefault;
    public function index(){
        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_GPBH, $this->langIdDefault);
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_GPBH)
            ->where('date_from', '<', $now)
            ->where('date_to', '>', $now)
            ->orderBy('sort','asc')
            ->with('detail', function($query) {
                $query->where('language_id', $this->langIdDefault);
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
                'page_class' => 'child banner-GPBH banner-about-us',
                'breadcrumb' =>[
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $page->name ??'',//require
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
                ],
                'h1' => true
            ];

        }

        $mCategory = new Category();
        $cateParent = $mCategory->getCategoryProductParent($this->langIdDefault);

        if (!$cateParent)
            return redirect()->route('frontend.home');

        $cate = $mCategory->getListCateChild($cateParent->id, $this->langIdDefault, EnumCommon::TYPE_CATEGORY_PRODUCT, 3);

        if(count($cate) !== 3)
            return redirect()->route('frontend.home');

        $productByCate = [];
        foreach ($cate as $value){
            //lấy cate con
            $listCateChild = $this->getCateChild($mCategory, $value->id);

            $product = $mPage->getAllProductByCate($listCateChild, $this->langIdDefault);
            $productByCate[$value->alias.'_'.$value->id] = $product;
        }

        $list = [];

        foreach ($productByCate as $k => $pro){

            $list[$k]['Tất cả'] = $pro;
            foreach ($pro as $j => $i){
                $list[$k][$i->cate_name][] = $i;
            }
        }

        return view('frontend/products/giai-phap-bao-hiem',['data' => $page, 'banner' => $listBanner, 'listProduct' => $list]);
    }

    private function getCateChild(Category $mCategory,$cateId){

        $temp = [];
        $cateChild = $mCategory->getListCateChild2($cateId, $this->langIdDefault, EnumCommon::TYPE_CATEGORY_PRODUCT)->toArray();

        if ($cateChild){
            foreach ( $cateChild as $c) {
                array_push($temp, (int)$c->id);
                $this->getCateChild($mCategory, $c->id);
            }
        }
        else{
            array_push($temp, (int)$cateId);
        }

        return $temp;
    }

}
