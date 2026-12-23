<?php

namespace App\Http\Controllers\Frontend;

use App\Models\PagesDetail;
use App\Models\Slide;
use Illuminate\Http\Request;
use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class QuyViCuocSongTuoiDepController extends Controller
{
    private $langIdDefault;
    private $cateBaoCaoQuyVCSTD = 31;
    private $cateNewsCongDong = 16;

    public function index(){

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_QUY_VCSTD, $this->langIdDefault);
        if(!$page)
            return redirect()->route('frontend.notFound');

        $now = date('Y-m-d H:i:s');
        $banner = Banner::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('position', '=', EnumCommon::POSITION_BANNER_QUY_VI_CUOC_SONG_TUOI_DEP)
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
                    'title-2' => $banner[0]['detail'][0]['title'],
                    'desc' => $banner[0]['detail'][0]['note'],
                ],
                'h1' => true
            ];

        }

        $mSlide = new Slide();
        $listSlideAlbum = $mSlide->getSlideByType(getCurrentLangId(), EnumCommon::TYPE_SLIDE_ALBUM_QUY_VCSTD);

        $list = [];
        if ($listSlideAlbum){
            foreach ( $listSlideAlbum as $value){
                $list[] = $value->image;
            }
        }

        $currentYear = (int)date('Y');
        $listBC = [];

        for ($i = $currentYear; $i >= 0; $i--){
            $listBaoCao = $mPage->getBaoCaoTaiChinh(getCurrentLangId(), $this->cateBaoCaoQuyVCSTD, $i);
            if ($listBaoCao)
                $listBC[$i] = $listBaoCao;

            if (count($listBC) == 3)
                break;
        }

        $news = $mPage->getNewsByCate($this->cateNewsCongDong, getCurrentLangId(), 5);

        return view('frontend.quy-vi-cuoc-song-tuoi-dep.index', [
            'data' => $page, 'banner' => $listBanner,
            'img_container_class' => 'container qvcstd-banner',
            'desc_class' => 'qvcstd-banner-desc',
            'title_class' => 'qvcstd-banner-title',
            'listSlideAlbum' => $list,
            'listBC' => $listBC,
            'listNews' => $news,
        ]);

    }
}
