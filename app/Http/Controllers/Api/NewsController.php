<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    //use Common;

    public function homeAction()
    {
        try {

            $listNews = curlGet(config('global.link_sv').'/v1/healthcms/news/list-all-hots/1/5');

            if($listNews)
                $listNews = json_decode($listNews, true);

            $html = view('frontend.home.hotnews', compact('listNews'))->render();

            return response()->json([
                'status' => 'success',
                'data' => $html
            ]);

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
        }
    }

    public function productAction(Request $request)
    {
        try {
            $data = $request->all();

            $listNews = [];
            if($data['id'] == 5  || $data['id'] == 7){
                $listNews = curlGet(config('global.link_sv').'/v1/healthcms/news/list-all-hots-by-category/1/5/INVESTMENT');
            }
            if($data['id'] == 6){
                $listNews = curlGet(config('global.link_sv').'/v1/healthcms/news/list-all-hots/1/5');
            }

            if($listNews)
                $listNews = json_decode($listNews, true);

            $html = view('frontend.products.hotnews', compact('listNews'))->render();

            return response()->json([
                'status' => 'success',
                'data' => $html
            ]);

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");
        }
    }

}
