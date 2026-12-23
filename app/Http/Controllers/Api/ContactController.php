<?php

namespace App\Http\Controllers\Api;

use App\Enums\EnumCommon;
use App\Http\Controllers\Controller;
use App\Mail\BmhMail;
use App\Mail\BmhMailForLead;
use App\Mail\NotifyMail;
use App\Models\Agent;
use App\Models\Lead;
use App\Models\QuyData;
use App\Models\Quys;
use App\Models\LeadCalculate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Mail;

class ContactController extends Controller
{
    //use Common;

    public function getProvinceAction(Request $request)
    {
        $data = $request->all();
        try {

            request()->validate([
                'area' => 'required',
            ],[
                'area.required' => 'Vui lòng chọn khu vực!',
            ]);

            $dataResponse = getProvinceByAreaId($data['area'], getCurrentLangId());
            $listPro = array_keys($dataResponse);


            if (isset($data['tinh_thanh']) && $data['tinh_thanh'] > 0){
                $listPro = [$data['tinh_thanh']];
            }

            $mAgent = new Agent();
            $dataAgent = $mAgent->getAgentsByArrProvince($listPro,getCurrentLangId());

            $listAgents = [];
            if ($dataAgent){
                foreach ($dataAgent as $agent){
                    $temp = [
                        'id' => $agent->id,
                        'name' => $agent->name,
                        'lat' => $agent->lat,
                        'lng' => $agent->lng,
                        'image' => $agent->image,
                        'address' => $agent->address,
                        'phone' => $agent->phone,
                        'fax' => $agent->fax,
                    ];
                    array_push($listAgents, $temp);
                }
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'province' => $dataResponse,
                    'agents' => $listAgents
                ]
            ]);

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
        }
    }

    public function getDistrictAction(Request $request)
    {
        $data = $request->all();
        try {

            request()->validate([
                'province' => 'required',
            ],[
                'province.required' => 'Vui lòng chọn tỉnh trước!',
            ]);

            $dataResponse = getDistrictByProvince($data['province'], getCurrentLangId());

            return response()->json([
                'status' => 'success',
                'data' => [
                    'district' => $dataResponse ?? []
                ]
            ]);

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
        }
    }

    public function submitFormBmhAction(Request $request)
    {
        $data = $request->all();
        $source = isset($_COOKIE['utm_source']) ? $_COOKIE['utm_source'] : "";
        $data['source'] = $source;

        try {

            $listRule = [
                'name' => 'required',
                'phone' => 'required|numeric'
            ];
            $listMess = [
                'name.required' => 'Vui lòng nhập họ tên!',
                'phone.required' => 'Vui lòng nhập số điện thoại!',
                'phone.numeric' => 'Vui lòng nhập phone!'
            ];
            if ((int)$data['type'] === 1){
                $listRule['gg_captcha'] = ['required', new \App\Rules\ValidRecaptcha];
                $listRule['agree_form_bmh'] = 'required';

                $listMess['gg_captcha.required'] = 'Vui lòng chọn Captcha!';
                $listMess['agree_form_bmh.required'] = 'Vui lòng chọn đồng ý điều kiện!';
            }
            if ((int)$data['type'] === 2){
                $listRule['gg_captcha_tuvan'] = ['required', new \App\Rules\ValidRecaptcha];
                $listRule['agree_form_tu_van'] = 'required';
                $listRule['agree_noidung2'] = 'required';

                $listMess['gg_captcha_tuvan.required'] = 'Vui lòng chọn Captcha!';
                $listMess['agree_form_tu_van.required'] = 'Vui lòng chọn đồng ý điều kiện sử dụng thông tin!';
                $listMess['agree_noidung2.required'] = 'Vui lòng chọn đồng ý điều kiện tư vấn!';
            }

            $request->validate($listRule, $listMess);

            $listSub = '';
            $arrSub = $data['dataResponseIllustration'] ?? [];

            if (!empty($arrSub)){
                foreach ($arrSub as $key => $value){
                    if ($key > 0){
                        $text = 'Sản phẩm: ' . $value['ProductCode']??'';
                        $text .= ', SumAss: ' .$value['SumAss']??'';
                        $text .= ', YPremiumAmt: ' .$value['YPremiumAmt']??'';
                        $listSub .= $text .' || ';
                    }
                }
            }

            $data['product'] = $data['name_product']??'';
            $data['sub_product'] = $listSub;
            $data['total_money'] = $data['totalMoney']??0;
            $data['total_fee'] = $data['totalFee']??0;
            $data['json'] = json_encode($data, true);

            $date = $data['birthday'];
            $date = str_replace('/', '-', $date);
            $data['birthday'] =  date('Y-m-d', strtotime($date));

            $data['link_pdf'] = '';
            if(isset($data['code_pdf']) && !empty($data['code_pdf'])){

                if (!file_exists(getcwd() . "/storage/app/pdf/")) {
                    mkdir(getcwd() . "/storage/app/pdf/", 0775, true);
                }

                $name_file = 'Bang-minh-hoa'.'_'.formatUrlUppercase($data['product']).'_'.date('d-m-Y_His');
                $dir = getcwd() . "/storage/app/pdf/";
                $base64 = $data['code_pdf'];
                $binary = base64_decode($base64);
                file_put_contents($dir.$name_file.'.pdf',$binary);
                $data['link_pdf'] = '/storage/app/pdf/' . $name_file . '.pdf';
            }

            $this->createCol('lead_calculate', 'current_url');
            $this->createCol('lead_calculate', 'agree_form');
            $this->createCol('lead_calculate', 'agree_noidung2');

            $data['agree_form'] = (int)$data['type'] === 1 ? $data['agree_form_bmh'] : $data['agree_form_tu_van'];

            $formLead = new LeadCalculate();
            $formLead->create($data);

            $date = str_replace('/', '-', $data['birthday']);
            $data['birthday'] = date('d/m/Y', strtotime($date));
            $data['provinceLabel'] = $data['province'] ? getProvinceById($data['province'], getCurrentLangId()): '--';
            $data['districtLabel'] = $data['district'] ? getProvinceById($data['district'], getCurrentLangId()): '--';

            if ((int)$data['type'] === 1) {

                if ($source !== ""){
                    $mLead = new Lead();
                    $checkLead = $mLead->getLeadBySource($source);

                    if ($data['email'] !== ''){
                        Mail::to([$data['email']])->send(new BmhMail($data));
                    }

                    if ($data['agree_noidung2'] == "1"){
                        if ($checkLead && $checkLead->email !== null){
                            Mail::to([$checkLead->email])->send(new BmhMailForLead($data));
                        }
                        else{
                            Mail::to([env('EMAIL_CONTACT_SUPPORT', 'hotro@daiichilife.com.vn')])->send(new BmhMail($data));
                        }
                    }
                }
                else{
                    if ($data['email'] !== ''){

                        Mail::to([$data['email']])->send(new BmhMail($data));

                        if ($data['agree_noidung2'] == "1") {
                            Mail::to([env('EMAIL_CONTACT_SUPPORT', 'hotro@daiichilife.com.vn')])->send(new BmhMail($data));
                        }
                    }
                }
            }
            if ((int)$data['type'] === 2) {
                $data['full_name'] = $data['name'];
                $data['content'] = $data['description'];
                $data['address'] = $data['province'];

                if ($data['email'] !== '') {
                    Mail::to([$data['email']])->send(new NotifyMail($data));
                }
                if ($data['agree_noidung2'] == "1"){
                    $mLead = new Lead();
                    $checkLead = $mLead->getLeadBySource($source);
                    if ($checkLead && $checkLead->email !== null){
                        Mail::to([$checkLead->email])->send(new NotifyMail($data));
                    }
                    else{
                        Mail::to([env('EMAIL_CONTACT_SUPPORT', 'hotro@daiichilife.com.vn')])->send(new BmhMail($data));
                    }
                }
            }

            return response()->json([
                'status' => 'success'
            ]);

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function getRecommendAction(Request $request)
    {
        $data = $request->all();

        try {

            $listRule = [
                'Sex' => 'required',
                'Age' => 'required|numeric',
                'annualIncome' => 'required|numeric',
                'Product' => 'required'
            ];
            $listMess = [
                'Sex.required' => 'Giới tính là bắt buộc!',
                'Age.required' => 'Tuổi là bắt buộc!',
                'annualIncome.required' => 'Thu nhập là bắt buộc!',
                'Age.numeric' => 'Tuổi là kiểu số!',
                'annualIncome.numeric' => 'Thu nhập là kiểu số!',
                'Product.required' => 'Product là bắt buộc!',
            ];

            $request->validate($listRule, $listMess);
            //Chổ này sẽ get data ở file excel ra, nhưng trước mắt sẽ trả lại response draff trc

            if ($data['Sex'] === "M"){
                if ($data['Age'] < 15 || $data['Age'] > 55)
                    return response()->json($dataResponse = [
                        "error" => "0",
                        "mss" => "",
                        "data" => [
                            "ProductInfo" => [],
                            "ProductPremium" => [],
                            "Valid" => false,
                            "Status" => "false",
                            "ErrLog" => "Độ tuổi không phù hợp"
                        ]
                    ]);
            }
            else{
                if ($data['Age'] < 15 || $data['Age'] > 50)
                    return response()->json($dataResponse = [
                        "error" => "0",
                        "mss" => "",
                        "data" => [
                            "ProductInfo" => [],
                            "ProductPremium" => [],
                            "Valid" => false,
                            "Status" => "false",
                            "ErrLog" => "Độ tuổi không phù hợp"
                        ]
                    ]);
            }

            $checkRecommend = $this->_checkRecommendAnht($data['Age'], $data['annualIncome'], $data['Sex']);
            if ($checkRecommend === false)
                return response()->json($dataResponse = [
                    "error" => "0",
                    "mss" => "",
                    "data" => [
                        "ProductInfo" => [],
                        "ProductPremium" => [],
                        "Valid" => false,
                        "Status" => "false",
                        "ErrLog" => "Không tìm thấy sản phẩm phù hợp với nhu cầu của bạn!"
                    ]
                ]);

            $PolicyTerm = $data['Sex'] == "M" ? 75 - $data['Age'] : 70 - $data['Age'];

            $dataANHT = config('anht_data');
            if ($data['Product'] === "PLG")
                $dataANHT = config('hnht_data');

            $keyData = $data['Age'] . '__' . $data['Sex'] .'__'. $checkRecommend;

            $dataResponse = [
                "error" => "0",
                "mss" => "",
                "data" => [
                    "ProductInfo" => [
                        [
                            "InsuredName" => $data['Name'],
                            "InsuredAge" => $data['Age'],
                            "ProductCode" => $data['Product'],
                            "ProductName" => $data['Product'] == "PLI" ? "An Nhàn Hưu Trí": "Hưng Nghiệp Hưu Trí",
                            "PO_MinAge" => 18,
                            "PO_MaxAge" => 99,
                            "LI_MinAge" => 0,
                            "LI_MaxAge" => 65,
                            "ProductType" => "BS",
                            "IsShowSA" => true,
                            "IsEditTerm" => true,
                            "IsEditSA" => true,
                            "TermType" => 2,
                            "MaturityAge" => 100,
                            "MinTerm" => 0,
                            "MaxTerm" => 100,
                            "PremMaxAge" => 0,
                            "GroupRelation" => null,
                            "MaxSA" => 0,
                            "MinSA" => 0,
                            "ProductFund" => null,
                            "ProductRecommend" => [
                                [
                                    "InsuredName" => $data['Name'],
                                    "ProductCode" => $data['Product'],
                                    "ProductOption" => "BB",
                                    "ProductPackage" => "",
                                    "Age" => $data['Age'],
                                    "Sex" => $data['Sex'],
                                    "AnnualIncomeFrom" => $data['annualIncome'],
                                    "AnnualIncomeTo" => "0",
                                    "SumAssured" => $checkRecommend,
                                    "PolicyTerm" => $PolicyTerm,
                                    "Min_BS_Premium" => "",
                                    "Rank" => "1",
                                    "Message" => ""
                                ]
                            ]
                        ]
                    ],
                    "ProductPremium" => [
                        [
                            "LIName" => $data['Name'],
                            "LIAge" => $data['Age'],
                            "LISex" => $data['Sex'],
                            "LISexNm" => $data['Sex'] == "M" ? "Nam": "Nữ",
                            "LIAddr" => "",
                            "LICertifiedCd" => "",
                            "OccClass" => "1",
                            "ProductCode" => $data['Product'],
                            "Option" => "BB",
                            "PremiumTerm" => $PolicyTerm,
                            "PolicyTerm" => $PolicyTerm,
                            "SumAss" => $checkRecommend,
                            "YPremiumAmt" => isset($dataANHT[$keyData]['feeY']) ? $dataANHT[$keyData]['feeY'] : 0,
                            "HPremiumAmt" => isset($dataANHT[$keyData]['feeY']) ? $dataANHT[$keyData]['feeY'] / 2: 0,
                            "QPremiumAmt" => isset($dataANHT[$keyData]['feeY']) ? $dataANHT[$keyData]['feeY'] / 4: 0,
                            "MPremiumAmt" => "0",
                            "InsuredType" => "",
                            "InPackageCode" => "",
                            "OutPackageCode" => "",
                            "DentalPackageCode" => "",
                            "HCPremium" => null
                        ]
                    ],
                    "Valid" => true,
                    "Status" => "00",
                    "ErrLog" => ""
                ]
            ];


            return response()->json($dataResponse);

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            return response()->json($dataResponse = [
                "error" => "0",
                "mss" => "",
                "data" => [
                    "ProductInfo" => [],
                    "ProductPremium" => [],
                    "Valid" => false,
                    "Status" => "false",
                    "ErrLog" => $e->getMessage()
                ]
            ]);
        }
    }

    public function calculatePremiumAnhtAction(Request $request)
    {
        $data = $request->all();

        try {

            $listRule = [
                'Sex' => 'required',
                'Age' => 'required|numeric',
                'SumAssured' => 'required|numeric',
                'Product' => 'required'
            ];
            $listMess = [
                'Sex.required' => 'Giới tính là bắt buộc!',
                'Age.required' => 'Tuổi là bắt buộc!',
                'SumAssured.required' => 'SumAssured là bắt buộc!',
                'Age.numeric' => 'Tuổi là kiểu số!',
                'SumAssured.numeric' => 'SumAssured là kiểu số!',
                'Product.required' => 'Product là bắt buộc!',
            ];

            $request->validate($listRule, $listMess);
            //Chổ này sẽ get data ở file excel ra, nhưng trước mắt sẽ trả lại response draff trc

            if ($data['Sex'] === "M"){
                if ($data['Age'] < 15 || $data['Age'] > 55)
                    return response()->json($dataResponse = [
                        "error" => "0",
                        "mss" => "",
                        "data" => [
                            "ProductInfo" => [],
                            "ProductPremium" => [],
                            "Valid" => false,
                            "Status" => "false",
                            "ErrLog" => "Độ tuổi không phù hợp"
                        ]
                    ]);
            }
            else{
                if ($data['Age'] < 15 || $data['Age'] > 50)
                    return response()->json($dataResponse = [
                        "error" => "0",
                        "mss" => "",
                        "data" => [
                            "ProductInfo" => [],
                            "ProductPremium" => [],
                            "Valid" => false,
                            "Status" => "false",
                            "ErrLog" => "Độ tuổi không phù hợp"
                        ]
                    ]);
            }

            $PolicyTerm = $data['Sex'] == "M" ? 75 - $data['Age'] : 70 - $data['Age'];
            if ($data['Product'] == "PLI")
                $dataANHT = config('anht_data');
            else
                $dataANHT = config('hnht_data');

            $keyData = $data['Age'] . '__' . $data['Sex'] .'__'. $data['SumAssured'];

            $dataResponse = [
                "error" => "0",
                "mss" => "",
                "data" => [
                    "ProductInfo" => [
                        [
                            "InsuredName" => $data['Name'],
                            "InsuredAge" => null,
                            "ProductCode" => $data['Product'],
                            "ProductName" => $data['Product'] == "PLI" ? "An Nhàn Hưu Trí" : "Hưng Nghiệp Hưu Trí",
                            "PO_MinAge" => 18,
                            "PO_MaxAge" => 99,
                            "LI_MinAge" => 0,
                            "LI_MaxAge" => 65,
                            "ProductType" => "BS",
                            "IsShowSA" => true,
                            "IsEditTerm" => true,
                            "IsEditSA" => true,
                            "TermType" => 2,
                            "MaturityAge" => 100,
                            "MinTerm" => 0,
                            "MaxTerm" => 100,
                            "PremMaxAge" => 0,
                            "GroupRelation" => null,
                            "MaxSA" => 0,
                            "MinSA" => 0,
                            "ProductFund" => null,
                            "ProductRecommend" => [
                                [
                                    "InsuredName" => $data['Name'],
                                    "ProductCode" => $data['Product'],
                                    "ProductOption" => "BB",
                                    "ProductPackage" => "",
                                    "Age" => $data['Age'],
                                    "Sex" => $data['Sex'],
                                    "AnnualIncomeFrom" => "0",
                                    "AnnualIncomeTo" => "0",
                                    "SumAssured" => $data['SumAssured'],
                                    "PolicyTerm" => $PolicyTerm,
                                    "Min_BS_Premium" => "",
                                    "Rank" => "1",
                                    "Message" => ""
                                ]
                            ]
                        ]
                    ],
                    "ProductPremium" => [
                        [
                            "LIName" => $data['Name'],
                            "LIAge" => $data['Age'],
                            "LISex" => $data['Sex'],
                            "LISexNm" => $data['Sex'] == "M" ? "Nam": "Nữ",
                            "LIAddr" => "",
                            "LICertifiedCd" => "",
                            "OccClass" => "1",
                            "ProductCode" => $data['Product'],
                            "Option" => "BB",
                            "PremiumTerm" => $PolicyTerm,
                            "PolicyTerm" => $PolicyTerm,
                            "SumAss" => $data['SumAssured'],
                            "YPremiumAmt" => isset($dataANHT[$keyData]['feeY']) ? $dataANHT[$keyData]['feeY'] : 0,
                            "HPremiumAmt" => isset($dataANHT[$keyData]['feeY']) ? $dataANHT[$keyData]['feeY'] / 2: 0,
                            "QPremiumAmt" => isset($dataANHT[$keyData]['feeY']) ? $dataANHT[$keyData]['feeY'] / 4: 0,
                            "MPremiumAmt" => "0",
                            "InsuredType" => "",
                            "InPackageCode" => "",
                            "OutPackageCode" => "",
                            "DentalPackageCode" => "",
                            "HCPremium" => null
                        ]
                    ],
                    "Valid" => true,
                    "Status" => "00",
                    "ErrLog" => ""
                ]
            ];


            return response()->json($dataResponse);

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            return response()->json($dataResponse = [
                "error" => "0",
                "mss" => "",
                "data" => [
                    "ProductInfo" => [],
                    "ProductPremium" => [],
                    "Valid" => false,
                    "Status" => "false",
                    "ErrLog" => $e->getMessage()
                ]
            ]);
        }
    }

    private function _checkRecommendAnht($age , $income, $sex){

        $key = $age . '__' . $sex . '__' . $income;
        $dataRecommend = config('anht_recommend');

        if (isset($dataRecommend[$key]) && $dataRecommend[$key] !== "(*)")
            return $dataRecommend[$key];


        return false;
    }

    public function getDataQuy(Request $request){
        $data = $request->all();

        $mQuyData = new QuyData();
        $listData = [
            'label' => [],
            'data' => []
        ];
        if (!isset($data['dataFrom']) || !isset($data['dataTo']))
            return response()->json([
                'status' => 'success',
                'data' => []
            ]);

        $data['dataFrom'] =  $data['dataFrom'].' 00:00:00';
        $data['dataTo'] = $data['dataTo'].' 23:59:00';
        if (!empty($data['listQuy'])){
            $arrQuy = [];
            foreach ($data['listQuy'] as $key => $value){
                $arr = explode('__', $value['value']);
                array_push($arrQuy, $arr[0]);
            }
            $dataLabel = $mQuyData->getQuyDataLabel($arrQuy, $data['dataFrom'], $data['dataTo']);
            $listData['data'][$value['value']] = [];
            if ($dataLabel){
               foreach ($data['listQuy'] as $key => $value){
                   $arr = explode('__', $value['value']);
                   $temp = [];
                   foreach ($dataLabel as $k => $v){
                       $data = $mQuyData->getQuyData($arr[0], $v->published_at);
                       if ($key === 0){
                           array_push($listData['label'],date('d/m/Y', strtotime($v->published_at??'')));
                       }

                       array_push($temp, $data ? str_replace(',','.', $data->value) : '-');
                   }

                   $quy = Quys::where(['id' => $arr[0],'status' => EnumCommon::STATUS_ACTIVE])
                       ->with('detail', function($query) {
                           $query->where('language_id', getCurrentLangId());
                       })->first()->toArray();

                   $listData['data'][$value['value']] = [$arr[1], $temp, $quy['detail'][0]['name'] ?? 'default'];
               }

            }
            else
                return response()->json([
                    'status' => 'success',
                    'data' => []
                ]);

        }

        return response()->json([
            'status' => 'success',
            'data' => $listData
        ]);
    }


    public function createCol($table, $col)
    {
        if (!Schema::hasColumn($table, $col))
        {
            Schema::table($table, function ($t) use ($col) {
                $t->string($col)->nullable()->create();
            });
        }
    }
}
