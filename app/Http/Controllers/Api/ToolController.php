<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public $token = '';
    public function calculateIllustrationAction(Request $request){

        if(config('tool.tool_on') == 0)
            return response()->json([
                'error' => '1',
                'mss' => 'Error!',
                'data' => [],
            ]);

        $messaggio = '';
        $data = $request->all();
        $additionalPremium = $data['AdditionalPremium'] ?? "0" ;
        $premiumYear = (string)$data['PremiumYear'];
        $sdtInsured = $data['sdtInsured'];
        $sdtRiders = $data['sdtRiders'];
        $sdtFund = $data['sdtFund']??"";

        array_walk_recursive($sdtInsured, function(&$item){
            if(is_null($item)) $item = '';
        });
        array_walk_recursive($sdtRiders, function(&$item){
            if(is_null($item)) $item = '';
        });

        $this->getToken($messaggio);

        if($this->token == 0){
            return response()->json([
                'error' => '1',
                'mss' => $messaggio,
                'data' => [],
            ]);
        }

        $list = $this->getCalculateIllustration($messaggio, $sdtInsured, $sdtRiders, $sdtFund, $additionalPremium, $premiumYear);

        return response()->json([
            'error' => '0',
            'mss' => $messaggio,
            'data' => $list,
        ]);
    }

    function getCalculateIllustration(&$messaggio, $sdtInsured, $sdtRiders, $sdtFund, $additionalPremium, $premiumYear){

        $key = ['sdtInsured' => $sdtInsured , 'sdtRiders' => $sdtRiders, 'sdtFund' => $sdtFund, 'premiumYear' => $premiumYear, 'additionalPremium' => $additionalPremium];
        $key = 'DLVN_CalculationIllustration'.md5(json_encode($key));
        $result = getCached($key);

        if(!empty($result))
            return json_decode($result, true);

        $url = config('tool.get_calculate_illustration');

        if(!empty($additionalPremium) || !empty($premiumYear))
        {
            if(!empty($sdtFund))
            {
                $json = '{
                    "jsonDataInput": {
                    "APIToken": "'.$this->token.'",
                    "Authentication": "'.config('tool.authentication').'",
                    "Language": "VN",
                    "AdditionalPremium": "'.$additionalPremium.'",
                    "PremiumYear": "'.$premiumYear.'",
                    "sdtInsured": '.json_encode($sdtInsured, true).',
                    "sdtRiders": '.json_encode($sdtRiders, true).',
                    "sdtFund": '.json_encode($sdtFund, true).'
                    }
                }';

            }else{
                $json = '{
                    "jsonDataInput": {
                    "APIToken": "'.$this->token.'",
                    "Authentication": "'.config('tool.authentication').'",
                    "Language": "VN",
                    "AdditionalPremium": "'.$additionalPremium.'",
                    "PremiumYear": "'.$premiumYear.'",
                    "sdtInsured": '.json_encode($sdtInsured, true).',
                    "sdtRiders": '.json_encode($sdtRiders, true).'
                    }
                }';

            }

        }else{
            $json = '{
            "jsonDataInput": {
            "APIToken": "'.$this->token.'",
            "Authentication": "'.config('tool.authentication').'",
            "Language": "VN",
            "sdtInsured": '.json_encode($sdtInsured, true).',
            "sdtRiders": '.json_encode($sdtRiders, true).'
            }
        }';

        }


        $resp = curlPost($url, json_decode($json, true));
        $data = json_decode($resp, true);
//        dd($url, json_decode($json, true),$data);
        if(empty($data)){

            $messaggio = "Error: Null ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);
            return 0;
        }

        try {
//            Error: Error try: {"Response":{"Result":"false","ErrLog":"APIToken Expired.","MessageCode":"DLVN08"}}

            if(isset($data['Response']) && isset($data['Response']['MessageCode']) && $data['Response']['MessageCode'] == "DLVN08"){

                $this->getToken($messaggio, 1);
//                $messaggio = "Error callback: " . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//                sendTelegarem("Error: $messaggio ");
//                return 0;
                return $this->getCalculateIllustration($messaggio, $sdtInsured, $sdtRiders, $sdtFund, $additionalPremium, $premiumYear);
            }

            if(isset($data['Response']) && $data['Response']['message']['code'] != "00"){

                $messaggio = "Error try: " . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                sendTelegarem("Error: $messaggio ");
                logDebug('error', $messaggio);


                return 0;
            }

        } catch (\Exception $e) {

            $messaggio = "Error try: " . json_encode($data, true) . " | " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            return 0;
        }

        if(!isset($data['Response']['Result'])){

            $messaggio = "Error: Null Result ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);

            return 0;
        }

        $result = json_decode($data['Response']['Result'], true);

        setCached($key,$data['Response']['Result'],60*60);
        return $result;
    }

    public function calculatePremiumAction(Request $request){

        if(config('tool.tool_on') == 0)
            return response()->json([
                'error' => '1',
                'mss' => 'Error!',
                'data' => [],
            ]);

        $messaggio = '';
        $data = $request->all();
        $sdtInsured = $data['sdtInsured'];
        $sdtRiders = $data['sdtRiders'];

        array_walk_recursive($sdtInsured, function(&$item){
            if(is_null($item)) $item = '';
        });
        array_walk_recursive($sdtRiders, function(&$item){
            if(is_null($item)) $item = '';
        });

        $this->getToken($messaggio);

        if($this->token == 0){
            return response()->json([
                'error' => '1',
                'mss' => $messaggio,
                'data' => [],
            ]);
        }

        $list = $this->getCalculatePremium($messaggio, $sdtInsured, $sdtRiders);

        return response()->json([
            'error' => '0',
            'mss' => $messaggio,
            'data' => $list,
        ]);
    }

    function getCalculatePremium(&$messaggio, $sdtInsured, $sdtRiders){

        $key = ['sdtInsured' => $sdtInsured , 'sdtRiders' => $sdtRiders];
        $key = 'DLVN_CalculationPremium'.md5(json_encode($key));
        $result = getCached($key);

        if(!empty($result)){
//            $messaggio = "lấy từ cached";
//            sendTelegarem("Error: $messaggio ");
            return json_decode($result, true);
        }

        $url = config('tool.get_calculation_premium');
        $json = '{
            "jsonDataInput": {
            "APIToken": "'.$this->token.'",
            "Authentication": "'.config('tool.authentication').'",
            "Language": "VN",
            "sdtInsured": '.json_encode($sdtInsured, true).',
            "sdtRiders": '.json_encode($sdtRiders, true).'
            }
        }';
       

        $resp = curlPost($url, json_decode($json, true));
        $data = json_decode($resp, true);

        if(empty($data)){

            $messaggio = "Error: Null ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);
            return 0;
        }

        try {

            if(isset($data['Response']) && isset($data['Response']['Result']) && $data['Response']['Result'] != 'true'){

                if(isset($data['Response']['MessageCode']) && $data['Response']['MessageCode'] == "DLVN08"){

                    $this->getToken($messaggio, 1);
//                    $messaggio = "Error callback:" . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//                    sendTelegarem("Error: $messaggio ");
//                    return 0;
                    return $this->getCalculatePremium($messaggio, $sdtInsured, $sdtRiders);
                }

                $messaggio = "Error: " . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                sendTelegarem("Error: $messaggio ");
                logDebug('error', $messaggio);

                return 0;
            }

        } catch (\Exception $e) {

            $messaggio = "Error try: " . json_encode($data, true) . " | " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            return 0;
        }

        if(!isset($data['Result'])){

            $messaggio = "Error: Null Result ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);

            return 0;
        }

        $result = json_decode($data['Result'], true);
        setCached($key,$data['Result'],60*60);
        return $result;

    }

    public function infoAction(Request $request){

        if(config('tool.tool_on') == 0)
            return response()->json([
                'error' => '1',
                'mss' => 'Error!',
                'data' => [],
            ]);

        $messaggio = '';
        $data = $request->all();
        $sdtInsured = $data['sdtInsured'];
        $sdtRiders = $data['sdtRiders'];
        $annualIncome = $data['annualIncome'];

        array_walk_recursive($sdtInsured, function(&$item){
            if(is_null($item)) $item = '';
        });
        array_walk_recursive($sdtRiders, function(&$item){
            if(is_null($item)) $item = '';
        });

        $this->getToken($messaggio);

        if($this->token == 0){
            return response()->json([
                'error' => '1',
                'mss' => $messaggio,
                'data' => [],
            ]);
        }

        $list = $this->getInfo($messaggio, $sdtInsured, $sdtRiders, $annualIncome);

        return response()->json([
            'error' => '0',
            'mss' => $messaggio,
            'data' => $list,
        ]);
    }

    function getInfo(&$messaggio, $sdtInsured, $sdtRiders, $annualIncome){

        $key = ['sdtInsured' => $sdtInsured , 'sdtRiders' => $sdtRiders , 'annualIncome' => $annualIncome];
        $key = 'DLVN_GetBSProductInfo'.md5(json_encode($key));

        $result = getCached($key);

        if(!empty($result))
            return json_decode($result, true);

        $url = config('tool.get_product');
        $json = '{
            "jsonDataInput": {
            "Action": "DLVN_GetBSProductInfo",
            "APIToken": "'.$this->token.'",
            "Authentication": "'.config('tool.authentication').'",
            "Language": "VN",
            "AnnualIncome": '.(int) $annualIncome.',
            "sdtInsured": '.json_encode($sdtInsured, true).',
            "sdtRiders": '.json_encode($sdtRiders, true).'
            }
        }';

        $resp = curlPost($url, json_decode($json, true));
        $data = json_decode($resp, true);

        if(empty($data)){

            $messaggio = "Error: Null ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);
            return 0;
        }

        try {

            if(isset($data['Response']) && isset($data['Response']['Result']) && $data['Response']['Result'] != 'true'){

                if(isset($data['Response']['MessageCode']) && $data['Response']['MessageCode'] == "DLVN08"){

                    $this->getToken($messaggio, 1);
//                    $messaggio = "Error callback: " . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//                    sendTelegarem("Error: $messaggio ");
//                    return 0;
                    return $this->getInfo($messaggio, $sdtInsured, $sdtRiders, $annualIncome);
                }

                $messaggio = "Error: " . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                sendTelegarem("Error: $messaggio ");
                logDebug('error', $messaggio);

                return 0;
            }

        } catch (\Exception $e) {

            $messaggio = "Error try: " . json_encode($data, true) . " | " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            return 0;

        }

        if(!isset($data['Result'])){

            $messaggio = "Error: Null Result ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);

            return 0;
        }

        $result = json_decode($data['Result'], true);
        setCached($key,$data['Result'],60*60);
        return $result;
    }

    public function indexAction(Request $request){

        if(config('tool.tool_on') == 0)
            return response()->json([
                'error' => '1',
                'mss' => 'Error!',
                'data' => [],
            ]);

        $messaggio = '';
        $data = $request->all();
        $productType = $data['productType'];
        $annualIncome = $data['annualIncome'];

        $this->getToken($messaggio);

        if($this->token == 0){
            return response()->json([
                'error' => '1',
                'mss' => $messaggio,
                'data' => [],
            ]);
        }

        $list = $this->getProduct($messaggio, $productType, $annualIncome);

        // 172.19.0.1  mobile.com
        return response()->json([
            'error' => '0',
            'mss' => $messaggio,
            'data' => $list,
        ]);
    }

    function getProduct(&$messaggio, $productType = '', $annualIncome = 0){

        $key = ['productType' => $productType , 'annualIncome' => $annualIncome];
        $key = 'DLVN_GetProduct'.md5(json_encode($key));
        $result = getCached($key);

        if(!empty($result))
            return json_decode($result, true);

        $url = config('tool.get_product');
        $json = '{
            "jsonDataInput": {
            "Action": "DLVN_GetAllProduct",
            "APIToken": "'.$this->token.'",
            "Authentication": "'.config('tool.authentication').'",
            "Language": "VN",
            "AnnualIncome": '.(int) $annualIncome.',
            "ProductType": "'.$productType.'"
            }
        }';

        $resp = curlPost($url, json_decode($json, true));
        $data = json_decode($resp, true);

        if(empty($data)){

            $messaggio = "Error: Null ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);

            return 0;
        }

        try {

            if(isset($data['Response']) && isset($data['Response']['Result']) && $data['Response']['Result'] != 'true'){

                if(isset($data['Response']['MessageCode']) && $data['Response']['MessageCode'] == "DLVN08"){

                    $this->getToken($messaggio, 1);
//                    $messaggio = "Error: Call back" . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//                    sendTelegarem("Error: $messaggio ");
//                    return 0;
                    return $this->getProduct($messaggio, $productType, $annualIncome);
                }

                $messaggio = "Error: " . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                sendTelegarem("Error: $messaggio ");
                logDebug('error', $messaggio);


                return 0;
            }

        } catch (\Exception $e) {

            $messaggio = "Error try: " . json_encode($data, true) . " | " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            return 0;

        }

        if(!isset($data['Result'])){

            $messaggio = "Error: Null Result ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);

            return 0;
        }

        $result = json_decode($data['Result'], true);
        setCached($key,$data['Result'],60*60);
        return $result;
    }

//    public function tokenAction(Request $request){
//
//        $messaggio = '';
//        $token = $this->getToken($messaggio, 1);
//
//        if($this->token == 0){
//            return response()->json([
//                'error' => '1',
//                'mss' => $messaggio,
//                'data' => [],
//            ]);
//        }
//
//        // 172.19.0.1  mobile.com
//        return response()->json([
//            'error' => '0',
//            'mss' => $messaggio,
//            'data' => $token,
//        ]);
//    }

    function getToken(&$messaggio, $refresh = 0){

        if(config('tool.tool_on') == 0)
            return response()->json([
                'error' => '1',
                'mss' => 'Error!',
                'data' => [],
            ]);

        $key = 'GetTokenPartner';
        $result = getCached($key);

        if(!empty($result) && $refresh == 0)
            return $this->token = $result;

        if($refresh == 1)
            sleep(5);

        $url = config('tool.get_token');
        $json = '{
            "jsonDataInput": {
                "Action": "GenToken",
                "Partner": "'.config('tool.partner').'"
            }
        }';
        $resp = curlPost($url, json_decode($json, true));

        //$resp = '{"Response":{"Result":"true","ErrLog":"SUCCESS","Message":"Gen API Token Successfull","APIToken":"5c59e9ebb44d486daa92a65f3df77b34","MessageCode":"DLVN00"}}';
        $data = json_decode($resp, true);

        if(empty($data)){

            $messaggio = "Error: Null ". $resp." | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);
            return 0;
        }

        if(isset($data['Response']) && isset($data['Response']['Result']) && $data['Response']['Result'] != 'true'){

            $messaggio = "Error try: " . json_encode($data, true) .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
            logDebug('error', $messaggio);

            return 0;
        }

        setCached($key,$data['Response']['APIToken'],60*60);
        return $this->token = $data['Response']['APIToken'];
    }

//    public function calculateTargetPremiumAction(Request $request){
//
//        $messaggio = '';
//        $data = $request->all();
//        $sdtInsured = $data['sdtInsured'];
//        $sdtRiders = $data['sdtRiders'];
//
//        array_walk_recursive($sdtInsured, function(&$item){
//            if(is_null($item)) $item = '';
//        });
//        array_walk_recursive($sdtRiders, function(&$item){
//            if(is_null($item)) $item = '';
//        });
//
//
//        $this->getToken($messaggio);
//
//        if($this->token == 0){
//            return response()->json([
//                'error' => '1',
//                'mss' => $messaggio,
//            ]);
//        }
//
//        $list = $this->getCalculateTargetPremium($messaggio, $sdtInsured, $sdtRiders);
//        dd($list);
//        // 172.19.0.1  mobile.com
//        return response()->json([
//            'error' => '1',
//            'mss' => $messaggio,
//        ]);
//    }

//    function getCalculateTargetPremium(&$messaggio, $sdtInsured, $sdtRiders){
//
//        $key = ['sdtInsured' => $sdtInsured , 'sdtRiders' => $sdtRiders];
//        $key = 'DLVN_CalculationTargetPremium'.md5(json_encode($key));
//
//        if(!empty($result))
//            return $result;
//
//        $url = "https://datapartneruat.dai-ichi-life.com.vn:7807/dataplatform/v1/DLVN_CalculationTargetPremium";
//        $json = '{
//            "jsonDataInput": {
//            "APIToken": "'.$this->token.'",
//            "Authentication": "'.config('tool.authentication').'",
//            "Language": "VN",
//            "sdtInsured": '.json_encode($sdtInsured, true).',
//            "sdtRiders": '.json_encode($sdtRiders, true).'
//            }
//        }';
//
//        $resp = curlPost($url, json_decode($json, true));
//        $data = json_decode($resp, true);
//
//        if(isset($data['Response']) && isset($data['Response']['Result']) && $data['Response']['Result'] != 'true'){
//
//            if(isset($data['Response']['MessageCode']) && $data['Response']['MessageCode'] == "DLVN08")
//                $this->getToken($messaggio, 1);
//
//            $messaggio = "Error: " . $data['Response']['ErrLog'] .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//            logDebug('error', $messaggio);
//            sendTelegarem("Error: $messaggio ");
//
//            return 0;
//        }
//
//        $result = json_decode($data['data']['ProductPremium'], true);
//        setCached($key,$result,60*60);
//        return $result;
//    }

}
