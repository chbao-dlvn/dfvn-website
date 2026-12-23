<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class RequestController extends Controller
{
    public function postAction(Request $request){

        //  json post
//        {
//            "_token" : "ozXUF7q54G7CqXo4tX9MYTkb1nF0vXa56JuhKJVD"
//        }

        $domain = getDomain();
        $map = config('global.api');
        $url = $domain.$map[$request->post('source')];
        $resp = curlPost($url, $request->post());
        $content = json_decode($resp, true);

        if(!is_array($content)){
            sendTelegarem("Error: $url ".json_encode($request->post(), true). ' - RESPONSE: '.$resp);
            dd($resp);
        }

        return response()->json($content);
    }

    public function getAction(Request $request){

        //  json post
        //        {
        //            "_token" : "ozXUF7q54G7CqXo4tX9MYTkb1nF0vXa56JuhKJVD"
        //        }

        $domain = getDomain();
        $map = config('global.api');
        $queryBuilder = Arr::query($request->all());
        $endpoint = $domain.$map[$request->all()['source']]."?".$queryBuilder;
        $result = curlGet($endpoint);
        $content = json_decode($result, true);

        if(!is_array($content)){
            sendTelegarem("Error: $endpoint - RESULT: ". $result);
            dd($result);
        }


        return response()->json($content);
    }
}
