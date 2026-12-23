<?php
namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Nette\Utils\Json;


class ToolCalculateFeeController extends Controller
{
    private $listIdTool = ['ILP' => 50, 'MTL101' => 61,  'ULP5' => 49,  'PLI' => 51, 'PLG' => 68];
    public function toolFee()
    {

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CALCULATE, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $show = false;
        $source = request()->has('utm_source')? strtolower(request('utm_source')) : "";
        $dataCookie = [
            'set' => false,
            'data' => ''
        ];

        if ($source === "")
            $source = isset($_COOKIE['utm_source']) ? strtolower($_COOKIE['utm_source']) : "";

        if($source !== ""){
            $mLead = new Lead();
            $checkLead = $mLead->getLeadBySource($source);

            if ($checkLead){
                $dataCookie['set'] = true;
                $dataCookie['data'] = strtolower($checkLead->source);
            }
            else{
                $dataCookie['set'] = true;
                $dataCookie['data'] = $source;
            }
        }
        else{
            $dataCookie['set'] = false;
            $dataCookie['data'] = '';
            $source = "";
        }

        $dataProductTool = [];
        foreach ($this->listIdTool as $key => $value){
            $temp = $mPage->getPageById($value, getCurrentLangId());
            if ($temp){
                $dataProductTool[$key] = [
                    'id' => $temp->id,
                    'image' => $temp->thumbnail_product,
                    'title1' => $temp->cate_name,
                    'name' => $temp->name,
                    'desc' => explode(',',$temp->short_description),
                    'link' => route('frontend.post_detail', [
                        'cateSlug' => $temp->cate_alias,
                        'cateId'=> $temp->cate_id,
                        'postSlug' => $temp->alias,
                        'postId' => $temp->id,
                    ])
                ];
            }
        }

        $dataProductTool = Json::encode($dataProductTool);
        $dataCookie = Json::encode($dataCookie);


        return view('frontend.tool.tool-calculate-fee', compact('page', 'dataProductTool', 'source', 'show', 'dataCookie'));
    }

    public function toolFeeSub()
    {
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_CALCULATE, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');

        $show = false;
        $source = request()->has('utm_source')? strtolower(request('utm_source')) : "";
        $dataCookie = [
            'set' => false,
            'data' => ''
        ];

        if ($source === "")
            $source = isset($_COOKIE['utm_source']) ? strtolower($_COOKIE['utm_source']) : "";

        if($source !== ""){
            $mLead = new Lead();
            $checkLead = $mLead->getLeadBySource($source);

            if ($checkLead){
                $dataCookie['set'] = true;
                $dataCookie['data'] = strtolower($checkLead->source);
            }
            else{
                $dataCookie['set'] = true;
                $dataCookie['data'] = $source;
            }
        }
        else{
            $dataCookie['set'] = false;
            $dataCookie['data'] = '';
            $source = "";
        }

        $dataProductTool = [];
        foreach ($this->listIdTool as $key => $value){
            $temp = $mPage->getPageById($value, getCurrentLangId());
            if ($temp){
                $dataProductTool[$key] = [
                    'id' => $temp->id,
                    'codeProduct' => array_search($temp->id, $this->listIdTool),
                    'image' => $temp->thumbnail_product,
                    'title1' => $temp->cate_name,
                    'name' => $temp->name,
                    'desc' => explode(',',$temp->short_description),
                    'link' => route('frontend.post_detail', [
                        'cateSlug' => $temp->cate_alias,
                        'cateId'=> $temp->cate_id,
                        'postSlug' => $temp->alias,
                        'postId' => $temp->id,
                    ])
                ];
            }
        }
        $dataProductTool = Json::encode($dataProductTool);
        $dataCookie = Json::encode($dataCookie);

        return view('frontend.tool.tool-calculate-fee-sub', compact('page', 'dataProductTool', 'source', 'show', 'dataCookie'));
    }
}
