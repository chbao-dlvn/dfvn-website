<?php
namespace App\Http\Controllers\Frontend;

use App\Models\Slide;
use Illuminate\Http\Request;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class DFVNController extends Controller
{

    public function index(){

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_QUY_MO_DFVN, getCurrentLangId());

        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_QUY_DAU_TU_MO_DFVN)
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
                'page_class' => 'child dfvn-banner',
                'breadcrumb' =>[
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $banner[0]['detail'][0]['title'],//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.cs')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-1' => $banner[0]['detail'][0]['description'],
                    'title-2' => $banner[0]['detail'][0]['title'],
                    'desc' => $banner[0]['detail'][0]['note'],
                    'external_link_1' =>  $banner[0]['link_to'] ?? '',
                    'external_link_1_title' => $banner[0]['detail'][0]['text_cta'] ?? '', //TODO check it $dataLayout['layout_product_detail__sec0_text_link']??'',
                    //'external_link_icon' => 'arrow-right'
                ],
                'h1' => true
            ];

        }

        return view('frontend.dfvn.index',[
            'page' => $page, 'banner' => $listBanner,
            'img_container_class' => 'container dfvn-banner',
            'desc_class' => 'dfvn-banner-desc',
            'title_class' => 'dfvn-banner-title',
        ]);

    }
}
