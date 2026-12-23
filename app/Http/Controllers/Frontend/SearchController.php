<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;

class SearchController extends Controller
{
    private $perPage = 12;
    private $linkLimit = 6;

    private $limit = 6;
    private $typeText = [
        1 => 'Giải pháp bảo hiểm',
        2 => 'Dịch vụ khách hàng',
        3 => 'Tin tức',
        4 => 'Tuyển dụng',
    ];

    public function index(Request $request)
    {

        DB::beginTransaction();
        $count = 0;
        try {
            $currentPage = $request->query('page', 1);
            $linkLimit = $this->linkLimit;
            $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
            $this->langIdDefault = $this->lang ? $this->lang->id : 1;
            $keyword = $request->get('key', null);
            if (is_array($keyword))
                $keyword = '';
            $keywordOrgin = $request->get('key', null);
            if (is_array($keywordOrgin))
                $keywordOrgin = '';
            $keyword = str_replace('\\', '', $keyword);
            $keyword = str_replace("'", "", $keyword);
            $keyword = str_replace('"', '', $keyword);
            $keyword = str_replace('--', '', $keyword);
            $keyword = str_replace('#', '', $keyword);
            $keyword = str_replace("/* */", "", $keyword);
            $keyword = strip_tags(addslashes($keyword));
            $change = json_encode($keyword, true);
            $change = str_replace('"', '', $change);
            $change = str_replace('\\', '\\\\', $change);



            // Perform the insert
            DB::insert("INSERT INTO searchs (id, name, count) VALUES (null,'$keyword',0) ON DUPLICATE KEY UPDATE count=count+1");

            $type = (int) $request->get('type', 0);
            if ($type < 0 or $type > 4)
                $type = 0;

            $recommend = [];
            $dataResult = [];
            $mPage = new Page();
            $data = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_SEARCH, $this->langIdDefault);
            $recommend_keyword = getSetting('search_recommend');
            if ($recommend_keyword != null) {
                $keywords = explode(',', $recommend_keyword);
                foreach ($keywords as $k) {
                    $recommend[] = trim($k);
                }
            }

            if ($request->session()->has('keyword')) {
                $dataSession = $request->session()->get('keyword');
                if (!in_array($keyword, $dataSession)) {
                    $dataSession[]  = $keyword;
                    $i = 0;
                    $tmp = [];
                    foreach ($dataSession as $val) {
                        if (count($dataSession) == $this->limit && $i == 0) {
                            $i++;
                            continue;
                        }
                        $tmp[] = $val;
                    }
                    $request->session()->put('keyword', $tmp);
                }
            } else {
                $dataSession = [$keyword];
                $request->session()->put('keyword', $dataSession);
            }

            if ($type == 1) {
                // for product
                $dataResult = Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                    $query->where('type', EnumCommon::TYPE_CATEGORY_PRODUCT);
                })->whereHas('detail', function ($query) use ($keyword, $change) {
                    $query->where(["language_id" => 1])->where(function ($query) use ($keyword, $change) {
                        $query->orWhere("name_search", 'like', "%$keyword%")->orWhere("name", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
                    });
                })->paginate($this->perPage, '*', 'page', $currentPage);
            }

            if ($type == 2) {
                // for dichvu
                $dataResult = Page::where('status', EnumCommon::STATUS_ACTIVE)->where('id', 15)->whereHas('detail', function ($query) use ($keyword) {
                    $query->where(["language_id" => 1])->where(function ($query) use ($keyword) {
                        $query->orWhere("seo_keywords", 'like', "%$keyword%");
                    });
                })->paginate($this->perPage, '*', 'page', $currentPage);
            }

            if ($type == 3) {
                // for tintuc

                //                $dataResult= Page::where('status', EnumCommon::STATUS_ACTIVE)->where('id', '!=', 15)->whereHas('category', function ($query) {
                //                    $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
                //                    $query->where('id', '<>', 29);
                //                })->whereHas('detail', function ($query)use($keyword) {
                //                    $query->where(["language_id" => 1])->where(function ($query)use($keyword) {
                //                        $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->whereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ");
                //                    });
                //                })->paginate($this->perPage ,'*', 'page', $currentPage);


                $dataResult = Page::select(["pages.*", \DB::raw("MATCH(name) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevance"), \DB::raw("MATCH(description) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevanceA")])->where('status', EnumCommon::STATUS_ACTIVE)->where('pages.id', '!=', 15)->whereHas('category', function ($query) {
                    $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
                    $query->where('id', '<>', 29);
                })->join('pages_detail', function ($join) use ($keyword, $change) {
                    $join->on('pages.id', '=', 'pages_detail.page_id')->where(["language_id" => 1])->where(function ($query) use ($keyword, $change) {
                        $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orwhereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("name_search", 'like', "%$keyword%")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
                    });
                })->orderBy('relevance', 'DESC')->orderBy('relevanceA', 'DESC')->paginate($this->perPage, '*', 'page', $currentPage);
            }

            if ($type == 4) {
                // for vieclam
                $dataResult = Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                    $query->where('type', EnumCommon::TYPE_CATEGORY_TUYENDUNG);
                })->whereHas('detail', function ($query) use ($keyword) {
                    $query->where(["language_id" => 1])->where(function ($query) use ($keyword) {
                        $query->orWhere("name", 'like', "%$keyword%")->orWhere("name_search", 'like', "%$keyword%")->orWhere("description", 'like', "%$keyword%");
                    });
                })->paginate($this->perPage, '*', 'page', $currentPage);
            }

            if ($type == 0) {
                // for all

                //                $dataResult= Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                //                    $query->whereIn('type', [EnumCommon::TYPE_CATEGORY_TUYENDUNG,EnumCommon::TYPE_CATEGORY_NEWS,EnumCommon::TYPE_CATEGORY_PRODUCT])->orWhere('page_id', 15);
                //                })->whereHas('detail', function ($query)use($keyword, $change) {
                //                    $query->select(["id", \DB::raw("MATCH(name) AGAINST('+\">$keyword\"' IN BOOLEAN MODE) AS relevance")])->where(["language_id" => 1])->where(function ($query)use($keyword, $change) {
                //                        $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orwhereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
                //                    })->orderBy('relevance','DESC');
                //                })->paginate($this->perPage ,'*', 'page', $currentPage);

                $dataResult = Page::select(["pages.*", \DB::raw("MATCH(name) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevance"), \DB::raw("MATCH(description) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevanceA")])->where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
                    $query->whereIn('type', [EnumCommon::TYPE_CATEGORY_TUYENDUNG, EnumCommon::TYPE_CATEGORY_NEWS, EnumCommon::TYPE_CATEGORY_PRODUCT])->orWhere('page_id', 15);
                })->join('pages_detail', function ($join) use ($keyword, $change) {
                    $join->on('pages.id', '=', 'pages_detail.page_id')->where(["language_id" => 1])->where(function ($query) use ($keyword, $change) {
                        $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orwhereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("name_search", 'like', "%$keyword%")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
                    });
                })->orderBy('relevance', 'DESC')->orderBy('relevanceA', 'DESC')->paginate($this->perPage, '*', 'page', $currentPage);
            }

            foreach ($dataResult as $key => $v) {

                $all = $v->detail()->where('language_id', '=', 1)->first()->toArray();
                $cateObj = $v->category()->first();
                $cateDetail = $cateObj->detail()->where('language_id', '=', 1)->first()->toArray();
                $cate = '';
                $img = $all['image'];

                if ($cateObj->type == 2) {
                    $img = $all['thumbnail_product'];
                    $cate = '[Giải pháp bảo hiểm]';
                    $url = route('frontend.post_detail', [
                        'cateSlug' => $cateDetail['alias'] ?? $cateDetail['alias'],
                        'cateId' => $cateObj ?? $cateObj->id,
                        'postSlug' => $all['alias'],
                        'postId' => $v->id
                    ]);
                }
                if ($v->id == 15) {
                    $cate = '[Dịch vụ]';
                    $url = route('frontend.cs', ['cs' => \Illuminate\Support\Facades\Lang::get('routes.cs')]);
                }
                if ($cateObj->type == 4 && $v->id != 15 && $cateObj->id != 29) {
                    $cate = '[Tin tức]';
                    $url = route('frontend.post_detail', [
                        'cateSlug' => $cateDetail['alias'] ?? $cateDetail['alias'],
                        'cateId' => $cateObj ?? $cateObj->id,
                        'postSlug' => $all['alias'],
                        'postId' => $v->id
                    ]);
                }

                if ($cateObj->type == 3) {
                    $cate = '[Việc làm]';
                    if ($v->featured == 1)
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

                $dataResult[$key]['data'] = [
                    'name' => $all['name'],
                    'description' => $all['seo_description'],
                    'img' => $img,
                    'cate' => $cate,
                    'catetype' => $cateObj->type,
                    'cateId' =>  $cateObj->id,
                    'link' => $url
                ];
            }
            if ($dataResult) {
                $dataResult->withPath(route('frontend.search', [
                    'key' => $keyword,
                    'type' => $type,
                ]));
            }

            $option_text = '';
            if ($type > 0)
                $option_text = $this->typeText[$type];

            $count = $this->getcount($keyword, $change);

            DB::commit();
        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | " . $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            DB::rollBack();
            dd($messaggio);
        }

        return view("frontend.search.result", compact('keywordOrgin', 'count', 'option_text', 'type',  'keyword', 'type', 'data', 'recommend', 'dataResult', 'linkLimit'));
    }

    public function getcount($keyword, $change)
    {

        $count = [];

        // for product
        $dataResult = Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
            $query->where('type', EnumCommon::TYPE_CATEGORY_PRODUCT);
        })->whereHas('detail', function ($query) use ($keyword, $change) {
            $query->where(["language_id" => 1])->where(function ($query) use ($keyword, $change) {
                $query->orWhere("name", 'like', "%$keyword%")->orWhere("name_search", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
            });
        })->get();

        $count[1] = count($dataResult);


        // for dichvu
        $dataResult = Page::where('status', EnumCommon::STATUS_ACTIVE)->where('id', 15)->whereHas('detail', function ($query) use ($keyword) {
            $query->where(["language_id" => 1])->where(function ($query) use ($keyword) {
                $query->orWhere("seo_keywords", 'like', "%$keyword%");
            });
        })->get();

        $count[2] = count($dataResult);


        // for tintuc
        //        $dataResult= Page::where('status', EnumCommon::STATUS_ACTIVE)->where('id', '!=', 1)->whereHas('category', function ($query) {
        //            $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
        //            $query->where('id', '<>', 29);
        //        })->whereHas('detail', function ($query)use($keyword) {
        //            $query->where(["language_id" => 1])->where(function ($query)use($keyword) {
        //                $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->whereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ");
        //            });
        //        })->get();

        $dataResult = Page::select(["pages.*", \DB::raw("MATCH(name) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevance"), \DB::raw("MATCH(description) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevanceA")])->where('status', EnumCommon::STATUS_ACTIVE)->where('pages.id', '!=', 15)->whereHas('category', function ($query) {
            $query->where('type', EnumCommon::TYPE_CATEGORY_NEWS);
            $query->where('id', '<>', 29);
        })->join('pages_detail', function ($join) use ($keyword, $change) {
            $join->on('pages.id', '=', 'pages_detail.page_id')->where(["language_id" => 1])->where(function ($query) use ($keyword, $change) {
                $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orwhereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("name_search", 'like', "%$keyword%")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
            });
        })->orderBy('relevance', 'DESC')->orderBy('relevanceA', 'DESC')->get();

        $count[3] = count($dataResult);



        // for vieclam
        $dataResult = Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
            $query->where('type', EnumCommon::TYPE_CATEGORY_TUYENDUNG);
        })->whereHas('detail', function ($query) use ($keyword) {
            $query->where(["language_id" => 1])->where(function ($query) use ($keyword) {
                $query->orWhere("name", 'like', "%$keyword%")->orWhere("description", 'like', "%$keyword%");
            });
        })->get();

        $count[4] = count($dataResult);

        //        $dataResult= Page::where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
        //            $query->whereIn('type', [EnumCommon::TYPE_CATEGORY_TUYENDUNG,EnumCommon::TYPE_CATEGORY_NEWS,EnumCommon::TYPE_CATEGORY_PRODUCT])->orWhere('page_id', 15);;
        //        })->whereHas('detail', function ($query)use($keyword, $change) {
        //            $query->where(["language_id" => 1])->where(function ($query)use($keyword, $change) {
        //                $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->whereRaw("MATCH (description) AGAINST ('+\"$keyword\"'  IN BOOLEAN MODE) ")->orWhere("data_layout", 'like', "%$change%")->orWhere("seo_keywords", 'like', "%$keyword%");
        //            });
        //        })->get();

        $dataResult = Page::select(["pages.*", \DB::raw("MATCH(name) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevance"), \DB::raw("MATCH(description) AGAINST('+\"$keyword\"'  IN BOOLEAN MODE) AS relevanceA")])->where('status', EnumCommon::STATUS_ACTIVE)->whereHas('category', function ($query) {
            $query->whereIn('type', [EnumCommon::TYPE_CATEGORY_TUYENDUNG, EnumCommon::TYPE_CATEGORY_NEWS, EnumCommon::TYPE_CATEGORY_PRODUCT])->orWhere('page_id', 15);
        })->join('pages_detail', function ($join) use ($keyword, $change) {
            $join->on('pages.id', '=', 'pages_detail.page_id')->where(["language_id" => 1])->where(function ($query) use ($keyword, $change) {
                $query->whereRaw("MATCH (name) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orwhereRaw("MATCH (description) AGAINST ('+\"$keyword\"' IN BOOLEAN MODE) ")->orWhere("name_search", 'like', "%$keyword%")->orWhere("seo_keywords", 'like', "%$keyword%")->orWhere("data_layout", 'like', "%$change%");
            });
        })->orderBy('relevance', 'DESC')->orderBy('relevanceA', 'DESC')->get();

        $count[0] = count($dataResult);

        return $count;
    }
}
