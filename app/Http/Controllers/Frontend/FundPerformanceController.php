<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

class FundPerformanceController extends Controller
{
    public function index($lang, $fund)
    {
        $langId = getCurrentLangId();
        $fundName = "";
        $layout = "";
        $data = [];

        if ($fund == 'dfvn-caf'){
            $fundName = "CAF";
            $layout = EnumCommon::TYPE_LAYOUT_FUND_PERFORMANCE_CAF;
            $data = [
                'GrowthChart' => [
                    'Title1' => $fundName . '_Fund_Performance_Growth_Title1',
                    'Title2' => $fundName . '_Fund_Performance_Growth_Title2',
                    'File' => $fundName . '_Fund_Performance_Growth_File',
                    'Note' => $fundName . '_Fund_Performance_Growth_Note',
                    'Data' => [],
                ],
                'LineChart' => [
                    'Title2' => $fundName . '_Fund_Performance_Line_Title2',
                    'File' => $fundName . '_Fund_Performance_Line_File',
                    'Data' => [],
                    'FileHeader' => [],
                ],
                'DailyChart' => [
                    'Title1' => $fundName . '_Fund_Performance_Daily_Title1',
                    'File' => $fundName . '_Fund_Performance_Daily_File',
                    'Data' => [],
                ],
                'PieChart' => [
                    'Title1' => $fundName . '_Fund_Performance_Pie_Title1',
                    'Title2' => $fundName . '_Fund_Performance_Pie_Title2',
                    'File' => $fundName . '_Fund_Performance_Pie_File',
                    'Data' => [],
                ],
                'HoldChart' => [
                    'Title2' => $fundName . '_Fund_Performance_Hold_Title2',
                    'File' => $fundName . '_Fund_Performance_Hold_File',
                    'Data' => [],
                ],
            ];

            $dataGrowthChart = $this->GetDataFile($data['GrowthChart']['File'], $langId);
            $dataLineChart = $this->GetDataFile($data['LineChart']['File'], $langId);
            $dataDailyChart = $this->GetDataFile($data['DailyChart']['File'], $langId);
            $dataPieChart = $this->GetDataFile($data['PieChart']['File'], $langId);
            $dataHoldChart = $this->GetDataFile($data['HoldChart']['File'], $langId);

            $fileHeader = [];
            if(!empty($dataLineChart[0])){
                for ($i = 0; $i < count($dataLineChart[0]); $i++) {
                    if ($i == 7 || $i == 9 || $i == 11 || $i == 13 || $i == 15) {
                        $fileHeader[] = $dataLineChart[0][$i];
                    }
                }
            }
            $data['GrowthChart']['Data'] = $dataGrowthChart;
            $data['LineChart']['Data'] = $dataLineChart;
            $data['LineChart']['FileHeader'] = $fileHeader;
            $data['DailyChart']['Data'] = $dataDailyChart;
            $data['PieChart']['Data'] = $dataPieChart;
            $data['HoldChart']['Data'] = $dataHoldChart;
        }elseif ($fund == 'dfvn-fix'){
            $fundName = "FIX";
            $layout = EnumCommon::TYPE_LAYOUT_FUND_PERFORMANCE_FIX;
            $data = [
                'GrowthChart' => [
                    'Title1' => $fundName . '_Fund_Performance_Growth_Title1',
                    'Title2' => $fundName . '_Fund_Performance_Growth_Title2',
                    'File' => $fundName . '_Fund_Performance_Growth_File',
                    'Data' => [],
                ],
                'LineChart' => [
                    'File' => $fundName . '_Fund_Performance_Line_File',
                    'Data' => [],
                    'FileHeader' => [],
                ],
                'DailyChart' => [
                    'Title1' => $fundName . '_Fund_Performance_Daily_Title1',
                    'File' => $fundName . '_Fund_Performance_Daily_File',
                    'Data' => [],
                ],
                'PieChart' => [
                    'Title1' => $fundName . '_Fund_Performance_Pie_Title1',
                    'Title2' => $fundName . '_Fund_Performance_Pie_Title2',
                    'File' => $fundName . '_Fund_Performance_Pie_File',
                    'Data' => [],
                ],
                'HoldChart' => [
                    'Title2' => $fundName . '_Fund_Performance_Hold_Title2',
                    'File' => $fundName . '_Fund_Performance_Hold_File',
                    'Data' => [],
                ],
            ];

            $dataGrowthChart = $this->GetDataFile($data['GrowthChart']['File'], $langId);
            $dataLineChart = $this->GetDataFile($data['LineChart']['File'], $langId);
            $dataDailyChart = $this->GetDataFile($data['DailyChart']['File'], $langId);
            $dataPieChart = $this->GetDataFile($data['PieChart']['File'], $langId);
            $dataHoldChart = $this->GetDataFile($data['HoldChart']['File'], $langId);

            $fileHeader = [];
            if(!empty($dataLineChart[0])){
                for ($i = 0; $i < count($dataLineChart[0]); $i++) {
                    if ($i == 7 || $i == 9 || $i == 11 || $i == 13 || $i == 15) {
                        $fileHeader[] = $dataLineChart[0][$i];
                    }
                }
            }
            $data['GrowthChart']['Data'] = $dataGrowthChart;
            $data['LineChart']['Data'] = $dataLineChart;
            $data['LineChart']['FileHeader'] = $fileHeader;
            $data['DailyChart']['Data'] = $dataDailyChart;
            $data['PieChart']['Data'] = $dataPieChart;
            $data['HoldChart']['Data'] = $dataHoldChart;
        }
        elseif ($fund == 'dfvn-emf'){
            $fundName = "EMF";
            $layout = EnumCommon::TYPE_LAYOUT_FUND_PERFORMANCE_EMF;
            $data = [
                'GrowthChart' => [
                    'Title1' => $fundName . '_Fund_Performance_Growth_Title1',
                    'Title2' => $fundName . '_Fund_Performance_Growth_Title2',
                    'File' => $fundName . '_Fund_Performance_Growth_File',
                    'Data' => [],
                ],
                'HoldChart' => [
                    'Note' => $fundName . '_Fund_Performance_Hold_Note',
                    'File' => $fundName . '_Fund_Performance_Hold_File',
                    'Data' => [],
                ]
            ];

            $dataGrowthChart = $this->GetDataFile($data['GrowthChart']['File'], $langId);
            $dataHoldChart = $this->GetDataFile($data['HoldChart']['File'], $langId);
            $data['GrowthChart']['Data'] = $dataGrowthChart;
            $data['HoldChart']['Data'] = $dataHoldChart;
        }

        $mPage = new Page();
        $page = $mPage->getLayoutPage($layout, getCurrentLangId());
        if(!$page)
            return redirect()->route('frontend.notFound');


        if(!empty($lang) )
        {
            $lang = '/' . $lang;
        }
        $function ='fund-performance';

        return view('frontend.home.fund-performance',  [
            'page' => $page,
            'lang' => $lang,
            'function' => $function,
            'fund' => $fund,
            'data' => $data,
            'classPage' => '', 
        ]);
    }

    public function GetDataFile($settingName, $lang)
    {
        $data = [];
        $tmp = Setting::getDetailSettingByNameLang($settingName, $lang);
        if ($tmp){
            $filePath = public_path($tmp[0]->name_detail);
            $data = $this->ReadFile($filePath);
        }

        return $data;
    }

    public function ReadFile($filePath)
    {
        $data = [];
        if (!file_exists($filePath)) {
            return $data;
        }

        if (($handle = fopen($filePath, 'r')) !== false) {
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                $data[] = $row;
            }
            fclose($handle);
        }

        return $data;
    }
}
