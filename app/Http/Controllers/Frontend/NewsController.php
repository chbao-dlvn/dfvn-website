<?php
namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Page;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;


class NewsController extends Controller
{

    public function tags(Request $request)
    {

        $tagName = $request->route('tagName', null);
        if ($tagName == null)
            return redirect()->route('frontend.home');


        $mTag = new Tag();
        $tagByAlias = $mTag->getTagByAlias($tagName);

        if (!$tagByAlias)
            return redirect()->route('frontend.home');

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_TAG_PAGE, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');

        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_TAG_PAGE)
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
                'page_class' => '',
                'breadcrumb' =>[
                    [
                        'title' => 'Về trang chủ',//require
                        'name-route' => 'frontend.home', //require
                        // 'params' => [], //option
                        'disable' => false //require
                    ],
                    [
                        'title' => $tagByAlias->name??'',//require
                        'name-route' => 'frontend.about', //require
                        'params' => [
                            'about' => Lang::get('routes.about')
                        ],
                        'disable' => true //require
                    ]
                ],
                'breadcrumbShowMobile' => true, //require
                'content' => [
                    'title-2' => $page->name . ': '. $tagByAlias->name??''
                ],
                'h1' => true
            ];
        }

        return view('frontend.news.tag_page', compact('tagName','page', 'listBanner'));
    }
}
