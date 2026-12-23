<?php

namespace App\Http\Controllers\Api;

use App\Models\Page;
use App\Models\Searchs;
use App\Models\Setting;
use App\Models\PagesDetail;
use Illuminate\Http\Request;
use App\Models\SettingDetail;
use Illuminate\Support\Facades\DB;
use App\Models\SearchSuggestDetail;
use App\Http\Controllers\Controller;
use App\Enums\EnumCommon;
use Illuminate\Support\Facades\Lang;

class SearchController extends Controller
{
    //use Common;

    public function indexAction(Request $request)
    {


        $data = $request->all();
        if(!isset($data['type']))
            return;

        $type = (int) $data['type'];
        $allData = [];

        DB::beginTransaction();
        try {

//            // Perform the insert
//            DB::insert("INSERT INTO searchs (id, name, count) VALUES (null,'{$data['keyword']}',0) ON DUPLICATE KEY UPDATE count=count+1" );

            DB::commit();

            if($request->has('keyword')){
                $keyword = $request->get('keyword', null);
                if(is_array($keyword))
                    $keyword ='';
                // show when empty result search
                $keyword = trim($keyword);
                $keyword = str_replace('\\', '', $keyword);
                $keyword= strip_tags(addslashes($keyword));
                $change = json_encode($keyword, true);
                $change = str_replace('"','',$change);
                $change = str_replace('\\','\\\\',$change);

                $dataObj = SearchSuggestDetail::whereRaw("`name` like '%" . $keyword . "%'")->whereHas('searchSuggest', function ($query) {
                    $query->where('status', EnumCommon::STATUS_ACTIVE);
                })->where('language_id', 1)->first();
                $dataSuggest = [];

                if($dataObj){
                    $tmp = $dataObj->toArray();
                           $dataSuggest[] = [
                               'name' => $tmp['name'],
                               'value' => $tmp['value'],
                           ];
                }

                // get data

                if($type == 1){
                    // for product
                    $dataProduct= Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                        $query->where('type', EnumCommon::TYPE_CATEGORY_PRODUCT);
                    })->whereHas('detail', function ($query)use($keyword, $change) {
                        $query->where(["language_id" => 1])->where(function ($query)use($keyword, $change) {
                            $query->orWhere("name", 'like', "%$keyword%")->orWhere("name_search", 'like', "%$keyword%")->orWhere("description", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
                        });
                    })->limit(4)->get();

                    if($dataProduct){
                        foreach ($dataProduct as $v){
                            $product = $v->detail()->where('language_id', '=', 1)->first()->toArray();
                            $cateObj = $v->category()->first();
                            $cate = $cateObj->detail()->where('language_id', '=', 1)->first()->toArray();

                            $allData[] = [
                                'name' => '[Giải pháp bảo hiểm] '.$product['name'],
                                'cate' => '[Giải pháp bảo hiểm]',
                                'catetype' => 2,
                                'cateId' =>  $cateObj->id,
                                'img' => $product['thumbnail_product'],
                                'link' => route('frontend.post_detail', [
                                    'cateSlug' => $cate['alias'] ?? $cate['alias'],
                                    'cateId'=> $cateObj ?? $cateObj->id,
                                    'postSlug' => $product['alias'],
                                    'postId' => $v->id
                                ]),
                            ];

                        }
                    }
                }

                if($type == 2){
                    // for dichvu
                    $dataDichvu = Page::where('status', EnumCommon::STATUS_ACTIVE)->where('id', 15)->whereHas('detail', function ($query)use($keyword) {
                        $query->where(["language_id" => 1])->where(function ($query)use($keyword) {
                            $query->orWhere("seo_keywords", 'like', "%$keyword%");
                        });
                    })->limit(4)->get();

                    if($dataDichvu){
                        foreach ($dataDichvu as $v){
                            $dv = $v->detail()->where('language_id', '=', 1)->first()->toArray();
                            $cateObj = $v->category()->first();
                            $cate = $cateObj->detail()->where('language_id', '=', 1)->first()->toArray();

                            $allData[] = [
                                'name' => '[Dịch vụ] '.$dv['name'],
                                'img' => $dv['image'],
                                'cate' => '[Dịch vụ]',
                                'catetype' => 4,
                                'cateId' => 19,
                                'link' => route('frontend.cs',['cs' => \Illuminate\Support\Facades\Lang::get('routes.cs')])
                            ];
                        }
                    }

                }

                if($type == 3){
                    // for tintuc
//                    $dataTintuc= Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
//                        $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
//                        $query->where('id', '<>', 29);
//                    })->whereHas('detail', function ($query)use($keyword) {
//                        $query->where(["language_id" => 1])->where(function ($query)use($keyword) {
//                            $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->whereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ");
//                        });
//                    })->limit(4)->get();

                    $dataTintuc= Page::select(["pages.*", \DB::raw("MATCH(name) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevance"), \DB::raw("MATCH(description) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevanceA")])->where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                        $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
                        $query->where('id', '<>', 29);
                    })->join('pages_detail', function($join)use($keyword, $change)
                    {
                        $join->on('pages.id', '=', 'pages_detail.page_id')->where(["language_id" => 1])->where(function ($query)use($keyword, $change) {
                            $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orwhereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("name_search", 'like', "%$keyword%")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
                        });
                    })->orderBy('relevance','DESC')->orderBy('relevanceA','DESC')->limit(4)->get();



                    if($dataTintuc){

                        foreach ($dataTintuc as $v){
                            $tintuc = $v->detail()->where('language_id', '=', 1)->first()->toArray();
                            $cateObj = $v->category()->first();
                            $cate = $cateObj->detail()->where('language_id', '=', 1)->first()->toArray();

                            $allData[] = [
                                'name' => '[Tin tức] '.$tintuc['name'],
                                'img' => $tintuc['image'],
                                'cate' => '[Tin tức]',
                                'catetype' => 4,
                                'cateId' => $cateObj->id,
                                'link' => route('frontend.post_detail', [
                                    'cateSlug' => $cate['alias'] ?? $cate['alias'],
                                    'cateId'=> $cateObj ?? $cateObj->id,
                                    'postSlug' => $tintuc['alias'],
                                    'postId' => $v->id
                                ]),
                            ];
                        }
                    }
                }

                if($type == 4){
                    // for vieclam
                    $dataVieclam= Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                        $query->where('type', EnumCommon::TYPE_CATEGORY_TUYENDUNG);
                    })->whereHas('detail', function ($query)use($keyword) {
                        $query->where(["language_id" => 1])->where(function ($query)use($keyword) {
                            $query->orWhere("name", 'like', "%$keyword%")->orWhere("name_search", 'like', "%$keyword%")->orWhere("description", 'like', "%$keyword%");
                        });
                    })->limit(4)->get();

                    if($dataVieclam && count($dataVieclam) > 0){

                        foreach ($dataVieclam as $v){
                            $vieclam = $v->detail()->where('language_id', '=', 1)->first()->toArray();

                            if($v->featured == 1)
                                $allData[] = [
                                    'name' => '[Việc làm] '.$vieclam['name'],
                                    'img' => $vieclam['image'],
                                    'cate' => '[Việc làm]',
                                    'catetype' => 3,
                                    'cateId' => 28,
                                    'link' => route('frontend.tuyendung_detail_landing_page', [
                                        'slug' => $vieclam['alias'],
                                        'id' => $v->id,
                                        'tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')
                                    ])
                                ];
                            else
                                $allData[] = [
                                    'name' => '[Việc làm] '.$vieclam['name'],
                                    'img' => $vieclam['image'],
                                    'cate' => '[Việc làm]',
                                    'catetype' => 3,
                                    'cateId' => 28,
                                    'link' => route('frontend.tuyendung_detail', [
                                        'slug' => $vieclam['alias'],
                                        'id' => $v->id,
                                        'tuyendung_listing' => Lang::get('routes.tuyendung_listing')
                                    ])
                                ];

                        }
                    }

                }

                if($type == 0){

                    $limit = 4;
                    // for dichvu
                    $dataDichvu = Page::where('status', EnumCommon::STATUS_ACTIVE)->where('id', 15)->whereHas('detail', function ($query)use($keyword) {
                        $query->where(["language_id" => 1])->where(function ($query)use($keyword) {
                            $query->orWhere("seo_keywords", 'like', "%$keyword%");
                        });
                    })->limit(1)->get();
                    if($dataDichvu && count($dataDichvu) > 0){
                        foreach ($dataDichvu as $v){
                            $dv = $v->detail()->where('language_id', '=', 1)->first()->toArray();
                            $cateObj = $v->category()->first();
                            $cate = $cateObj->detail()->where('language_id', '=', 1)->first()->toArray();

                            $allData[] = [
                                'name' => '[Dịch vụ] '.$dv['name'],
                                'img' => $dv['image'],
                                'cate' => '[Dịch vụ]',
                                'catetype' => 4,
                                'cateId' => 19,
                                'link' => route('frontend.cs',['cs' => \Illuminate\Support\Facades\Lang::get('routes.cs')])
                            ];
                        }
                        $limit = 3;
                    }

                    // for all
//                    $dataAll= Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
//                        $query->whereIn('type', [EnumCommon::TYPE_CATEGORY_TUYENDUNG,EnumCommon::TYPE_CATEGORY_NEWS,EnumCommon::TYPE_CATEGORY_PRODUCT]);
//                    })->whereHas('detail', function ($query)use($keyword, $change) {
//                        $query->where(["language_id" => 1])->where(function ($query)use($keyword, $change) {
//                            $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->whereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
//                        });
//                    })->limit($limit)->get();

                    $dataAll= Page::select(["pages.*", \DB::raw("MATCH(name) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevance"), \DB::raw("MATCH(description) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevanceA")])->where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                        $query->whereIn('type', [EnumCommon::TYPE_CATEGORY_TUYENDUNG,EnumCommon::TYPE_CATEGORY_NEWS,EnumCommon::TYPE_CATEGORY_PRODUCT])->orWhere('page_id', 15);
                    })->join('pages_detail', function($join)use($keyword, $change)
                    {
                        $join->on('pages.id', '=', 'pages_detail.page_id')->where(["language_id" => 1])->where(function ($query)use($keyword, $change) {
                            $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orwhereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("name_search", 'like', "%$keyword%")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
                        });
                    })->orderBy('relevance','DESC')->orderBy('relevanceA','DESC')->limit($limit)->get();



                    if($dataAll){
                        foreach ($dataAll as $v){
                            $all = $v->detail()->where('language_id', '=', 1)->first()->toArray();
                            $cateObj = $v->category()->first();
                            $cateDetail = $cateObj->detail()->where('language_id', '=', 1)->first()->toArray();

                            $img = $all['image'];
                            if(!str_starts_with( $all['image'], '/'))
                                $img = "/".$img;
                            if($cateObj->type == 2){
                                $img = $all['thumbnail_product'];
                                if(!str_starts_with($all['thumbnail_product'],'/') )
                                    $img = "/".$img;
                                $cate = '[Giải pháp bảo hiểm]';
                                $url =route('frontend.post_detail', [
                                    'cateSlug' => $cateDetail['alias'] ?? $cateDetail['alias'],
                                    'cateId'=> $cateObj ?? $cateObj->id,
                                    'postSlug' => $all['alias'],
                                    'postId' => $v->id
                                ]);
                            }
                            if($v->id == 15){
                                $cate = '[Dịch vụ]';
                                $url = route('frontend.cs',['cs' => \Illuminate\Support\Facades\Lang::get('routes.cs')]);
                            }
                            if($cateObj->type == 4 && $v->id != 15 && $cateObj->id != 29){
                                $cate = '[Tin tức]';
                                $url = route('frontend.post_detail', [
                                    'cateSlug' => $cateDetail['alias'] ?? $cateDetail['alias'],
                                    'cateId'=> $cateObj ?? $cateObj->id,
                                    'postSlug' => $all['alias'],
                                    'postId' => $v->id
                                ]);
                            }

                            if($cateObj->type == 3){
                                $cate = '[Việc làm]';

                                if($v->featured == 1)
                                    $url = route('frontend.tuyendung_detail_landing_page', [
                                        'slug' => $all['alias'],
                                        'id' => $v->id,
                                        'tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')
                                    ]);
                                else
                                    $url = route('frontend.tuyendung_detail', [
                                        'slug' => $all['alias'],
                                        'id' => $v->id,
                                        'tuyendung_listing' => Lang::get('routes.tuyendung_listing')
                                    ]);

                            }

                            if(!empty($url))
                                $allData[] = [
                                    'name' => $cate.' '.$all['name'],
                                    'img' => $img,
                                    'cate' => $cate,
                                    'catetype' => $cateObj->type,
                                    'cateId' =>  $cateObj->id,
                                    'link' => $url
                                ];
                        }

                    }
                }

                $redirect = route('frontend.search', [
                    'key' => $request->get('keyword', null),
                    'type'=> $type,
                ]);
                // request otp
                $otpResponse = [
                    'dataSuggest' => $dataSuggest,
                    'data' => $allData,
                    'redirect' => $redirect,
                ];

            }

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            // request otp
            $otpResponse = [
                'error' => $messaggio
            ];

            DB::rollBack();
        }



        return response()->json($otpResponse);
    }

    public function recommendKeyword(){

        $recommend_keyword = getSetting('search_recommend');
        $results = [];

        if($recommend_keyword != null){
            $keywords = explode(',', $recommend_keyword);

            foreach($keywords as $keyword){
                $results[] = trim($keyword);
            }

        }

        return response()->json([
            'data' => $results
        ]);

    }


}
