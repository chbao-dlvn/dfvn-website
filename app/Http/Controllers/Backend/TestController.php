<?php

namespace App\Http\Controllers\Backend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\ProvinceDetail;
use App\Repository\AgentRepositoryInterface;
use App\Repository\PagesRepositoryInterface;
use App\Repository\ProvinceRepositoryInterface;
use App\Repository\QuyDataRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TestController extends Controller
{

    private $pagesRepository;
    private $agentRepository;
    private $provinceRepository;
    private $langIdDefault;
    private $lang;

    public $category = [];
    public $tag = [];

    function __construct(ProvinceRepositoryInterface $provinceRepository)
    {

        $this->provinceRepository = $provinceRepository;

        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $this->category = getCate(EnumCommon::TYPE_CATEGORY_NEWS);
        $this->tag  = getTag(EnumCommon::TYPE_TAG_NEWS, $this->langIdDefault);

    }

    public function indexAction(){
        return view('backend.test.index');
    }

    public function importNewsAction(){
        return view('backend.test.import-news');
    }

    public function importAction(Request $request){

        $the_file = $request->file('file');
        try{
            $spreadsheet = IOFactory::load($the_file->getRealPath());
            $dataExcel        = $spreadsheet->getActiveSheet()->toArray();


            $dataReturn = [];
            ini_set("memory_limit", -1);
//            $arrIncome = [2=>0,3=>60000000,4=>120000000,5=>240000000,6=>420000000, 7=>800000000];


            foreach ( $dataExcel as $k => $row ) {
//                if ($k == 0){
//                    if ($row[0] !== "Age" || $row[1] !== "Sex" || $row[2] !== "0" || $row[3] !== "60000000" ||
//                        $row[4] !== "120000000" || $row[5] !== "240000000" || $row[6] !== "420000000" || $row[7] !== "800000000"){
//                        dd("file error");
//                    }
//                }
                if ($k > 0){

                    $key = $row[0].'__'.$row[1].'__'.str_replace(',','', trim($row[2]));
                    $dataTemp = [
                        'feeY' => str_replace(',','', trim($row[3])),
                        'feeD' => str_replace(',','', trim($row[4])),
                        'totalFee' => str_replace(',','', trim($row[5])),
                        '5' => str_replace(',','', trim($row[6])),
                        'camKet' => str_replace(',','', trim($row[7]))
                    ];
                    $dataReturn[$key] = $dataTemp;
//                    foreach ($arrIncome as $m => $v){
//                        $keyTemp = $row[0].'__'.$row[1].'__'.$v;
//
//                        $dataReturn[$keyTemp] = str_replace(',','', trim($row[$m]));
//
//                    }



//                    $data = [
//                        "parent_id" => $row[0],
//                        "sort" => null,
//                        "name_lang_vi" => $row[1],
//                        "name_lang_en" => $row[1],
//                    ];
//                    $province = $this->provinceRepository->create($data);
//
//                    $dataDetail = getDetail($data);
//
//                    if ($dataDetail) {
//                        foreach ($dataDetail as $key => $detail) {
//                            $language = DB::table('language')->where('code', '=', $key)->first();
//                            $detail['language_id'] = $language->id;
//                            $province->detail()->create($detail);
//                        }
//                    }

//                    $time = explode(' ', $row[0]);
//dạng 1 news
//                    $data = [
//                        "status" => "1",
//                        "category" => [
//                            0 => "21"
//                        ],
//                        "position" => null,
//                        "layout" => "13",
//                        "published_at" => $time[count($time) -1].'-01-15 00:00:00',
//                        "image_lang_vi" => "null",
//                        "name_lang_vi" => $row[7],
//                        "description_lang_vi" => $row[10],
//                        "sapo_lang_vi" => "",
//                        "seo_description_lang_vi" => $row[13],
//                        "seo_keywords_lang_vi" => $row[12],
//                        "alias_lang_vi" => $row[8],
//                        "short_description_lang_vi" => $row[9],
//
//                        "image_lang_en" => 'null',
//                        "name_lang_en" => $row[7].' - English',
//                        "description_lang_en" => $row[10],
//                        "sapo_lang_en" => null,
//                        "seo_description_lang_en" => $row[13],
//                        "seo_keywords_lang_en" => $row[12],
//                        "alias_lang_en" => $row[8].'-english',
//                        "short_description_lang_en" => $row[9],
//                        "old_id" => $row[5]
//                    ];

//                    dd($row, $time[count($time) -1].'-01-15 00:00:00');
                    //dạng 2 báo cáo
//                    $data = [
//                        "status" => "1",
//                        "category" => [
//                            0 => "35"
//                        ],
//                        "position" => null,
//                        "layout" => "11",
//                        "published_at" => $time[count($time) -1].'-01-15 00:00:00',
//                        "image_lang_vi" => null,
//                        "name_lang_vi" => $row[0],
//                        "description_lang_vi" => "<p><a href='$row[1]'>".$row[0]."</a></p>",
//                        "sapo_lang_vi" => "",
//                        "seo_description_lang_vi" => "",
//                        "seo_keywords_lang_vi" => "",
//                        "alias_lang_vi" => formatUrl($row[0]),
//                        "short_description_lang_vi" => null,
//
//                        "image_lang_en" => null,
//                        "name_lang_en" => $row[0].' - English',
//                        "description_lang_en" => "<p><a href='$row[1]'>".$row[0]."</a></p>",
//                        "sapo_lang_en" => null,
//                        "seo_description_lang_en" => null,
//                        "seo_keywords_lang_en" => null,
//                        "alias_lang_en" => formatUrl($row[0].' - English'),
//                        "short_description_lang_en" => null
//                    ];

//
//                    $date = (string)trim($row[1]).'/01/'.(string)trim($row[0]);
//                    $data = [
//                        "quys_id" => "16",
//                        "value" => $row[4] == "" ? 0: trim(str_replace(',','.', trim($row[4]))),
//                        "type" => "percent",
//                        "published_at" => date('Y-m-d', strtotime($date)),
//                        "created_at" => date('Y-m-d', strtotime($date))
//                    ];
//                    dd($data);

//                    $this->quyDataRepository->create($data);

//                    $pages = $this->pagesRepository->create($data);
////                    dd($pages);
//                    if (isset($data['category']) && !empty($data['category']))
//                        $pages->category()->sync($data['category']);
//
//                    if (isset($data['tag']) && !empty($data['tag']))
//                        $pages->tag()->sync($data['tag']);
//
//                    $dataDetail = getDetail($data);
//
//                    if($dataDetail){
//                        foreach ($dataDetail as $i => $detail){
//                            $dataLayout = [];
//                            // get data layout
//                            foreach ($detail as $kl => $vl){
//                                if (strpos($kl,'layout_') !== false){
//                                    $dataLayout[$kl] = $vl;
//                                    unset($detail[$kl]);
//                                }
//                            }
//                            $detail['data_layout'] = json_encode($dataLayout, true);
//
//                            $language = DB::table('language')->where('code', '=', $i)->first();
//                            $detail['language_id'] = $language->id;
//                            $pages->detail()->create($detail);
//                        }
//                    }



//                    DB::commit();
//                    dd(">>");
                }


            }

            dd(json_encode($dataReturn, true));
            dd(">>>>");

        } catch (\Exception $e) {
            return back()->withErrors('There was a problem uploading the data!');
        }


        return back();
    }
}
