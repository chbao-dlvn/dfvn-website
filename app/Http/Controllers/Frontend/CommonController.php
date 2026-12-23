<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class CommonController extends Controller
{

    public function updateClient(Request $request){
        $data = $request->all();


    }

    public function set(Request $request){
        $data = $request->all();
        if (isset($data['key']) && isset($data['value']))
            $request->session()->put($data['key'], $data['value']);

        return response()->json([
            'status' => 'success'
        ]);
    }

    public function get(Request $request){

        $data = $request->all();
        $response = null;
        if (isset($data['key']))
            $response = $request->session()->get($data['key']);

        return response()->json([
            'status' => 'success',
            'data' => $response
        ]);
    }

}
