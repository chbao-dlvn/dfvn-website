<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TestController extends Controller
{
    public function indexAction(Request $request){

//        DB::beginTransaction();
//        try {
//
//            DB::commit();
//        } catch (\Exception $e) {
//            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
//            sendTelegarem("Error: $messaggio ");
//
//            DB::rollBack();
//        }


        //  json post
//        {
//            "_token" : "ozXUF7q54G7CqXo4tX9MYTkb1nF0vXa56JuhKJVD"
//        }
        $url = "https://datapartneruat.dai-ichi-life.com.vn:7807/dataplatform/v1/GetTokenPartner";
        $json = '{
    "jsonDataInput": {
        "Action": "GenToken",
        "Partner": "DLVNWebSite"
    }
}';
        $resp = curlPost($url, json_decode($json, true));

        dd($resp);
        // 172.19.0.1  mobile.com
        return response()->json([
            'name' => 'Abigail',
            'state' => 'CA',
        ]);
    }
}
