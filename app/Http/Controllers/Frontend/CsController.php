<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class CsController extends Controller
{
    private $langIdDefault;
    public function index(Request $request)
    {
        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CS, $this->langIdDefault);
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_CS)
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
                'page_class' => 'child banner-about-us',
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

        return view('frontend.cs.index',['data' => $page, 'banner' => $listBanner]);
    }
}
