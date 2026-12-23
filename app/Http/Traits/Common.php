<?php
namespace App\Http\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;

trait Common
{

    /**
     * @param string $uri  the endpoint will call
     * @param array $params parameter to send via api
     * @param string $method the method api will call
     * @param string $resultType the result type expect to return JSON|ARRAY
     * @return array|mixed
     */
    private function _callApi($uri = "", $params = [], $method = "POST", $resultType = "JSON")
    {

        $defaultParams = [
            "token" => session('token'),
            "sign" => session('sign'),
            "apiclientid" => session('apiclientid'),
        ];

        $paramSent = array_merge($defaultParams,$params);

        if($method == "POST")
            $response = Http::post(env('APP_API_LOCAL') . $uri, $paramSent );
        else
            $response = Http::get(env('APP_API_LOCAL') . $uri, $paramSent );

        if($response->failed())
            Log::error('CALL_API_FAILED: ' . env('APP_API_LOCAL') . $uri ,$paramSent);

        if($resultType == 'JSON')
            return $response->json();

        return $response;
    }

    private function _setToken($newToken)
    {
        \request()->session()->forget('token');
        \request()->session()->put('token', $newToken);
    }


    private function _reInitToken()
    {
        $request = \request();
        if (!$request->session()->has('token'))
            $this->_initApi($request);
    }


    private function _initApi($request)
    {
        $agent = new Agent();
        $browser = $agent->browser();
        $browserVersion = $agent->version($browser);
        $platform = $agent->platform();
        $platformVersion = $agent->version($platform);
        $uuid = Str::uuid();

        $initParams = [
            'uid' => $uuid,
            'name' => 'bigc_website',
            'platform_name' => $platform,
            'platform_version' => $platformVersion,
            'api_version' => '1.0.0',
            'notificationToken' => NULL
        ];

        //$result = $this->_fetchApi('/api/index/init', $initParams);

        //$this->_generateSign($result);

        //$request->session()->put('token', $result['token']);
        //$request->session()->put('apiclientid', $result['apiclientid']);

    }

    private function _generateSign($result){
        $sign = md5($result['token'] . $result['apiclientid'] . config('api.ST_API_KEY'));
        \request()->session()->forget('sign');
        \request()->session()->put('sign', $sign);
        return $sign;
    }

    private function _fetchApi($uri, $params = [])
    {
        $response = Http::post(env('APP_API_LOCAL') . $uri, $params );

        if($response->failed()){
            Log::error('CALL_API_FAILED: ' . env('APP_API_LOCAL') . $uri ,$params);
            sendTelegarem('ERROR_CALL_API_INIT'. env('APP_API_LOCAL') . $uri . json_encode($params, true));
        }


        return $response->json();
    }

    private function _initStore($request){
        $response =  $this->_getListStore();

        if ($response['status'] == 'success' && !empty($response['message'])){
            $request->session()->put('stores', json_encode($response['message']));
        }
    }

    private function _getListStore() {
        $domain = getDomain();
        $listStore = $domain."/api/store/get-list-store";
        $response = json_decode(curlGet($listStore), true);
        return $response;
    }

}
