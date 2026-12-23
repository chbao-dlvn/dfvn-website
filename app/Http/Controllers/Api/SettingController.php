<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use Spatie\ResponseCache\Facades\ResponseCache;

class SettingController extends Controller
{
    //use Common;

    public function update(Request $request)
    {
        $data = $request->all();

        DB::beginTransaction();
        try {

            $dataDetail = getDetailSettings($data);


            foreach ($dataDetail as $key => $val) {
                $setting = Setting::find($data['id']);

                if(!$setting)
                    return;

                $setting->updated_at = date("Y-m-d H:i:s");
                $setting->save();

                $vi = [];
                $en = [];
                foreach ($val as $k => $detail) {
                    if ($k == 'vi_urlVideo' || $k == 'vi_thumb' || $k == 'vi_note' ){
                        $vi[str_replace('vi_','', $k)] = $detail;
                    }
                    else{
                        $en[str_replace('en_','', $k)] = $detail;
                    }
                }
                $forVideo = [
                    'vi' => json_encode($vi, true),
                    'en' => json_encode($en, true)
                ];


                if (isset($val['vi_urlVideo'])){
                    $val = $forVideo;
                }

                foreach ($val as $k => $detail) {
                    if(empty($detail))
                        return;

                    $language = DB::table('language')->where('code', '=', $k)->first();
                    $tmp = [
                        'name' => $detail,
                    ];
                    forgetCached($setting->name);
                    $setting->detail()->where('language_id', '=', $language->id)->update($tmp);
                }
            }
            // request otp
            $otpResponse = [
                'error' => 0
            ];
            ResponseCache::clear();
            flushCached();
            DB::commit();
        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            // request otp
            $otpResponse = [
                'error' => 1
            ];

            DB::rollBack();
        }

        return response()->json($otpResponse);
    }

    public function layout(Request $request)
    {
        $data = $request->all();

        try {

            $resultLang = getCached('language');

            if(!empty($resultLang)){
                $language = json_decode($resultLang);
            }
            else{
                $language = DB::table('language')->get(['code', 'name', 'id'])->toArray();
                setCached('language',json_encode($language, true),60*60);
            }

            $tmpLang = [];
            foreach ($language as $l){
                $tmpLang[$l->id] = $l->code;
            }

            $typeSettingValue = config('global.type_setting_value');
            $tmp = Setting::getDetailSettingByName($data['key']);
            foreach ($tmp as $detail) {

                if(getCurrentLangIdByCode(app()->getLocale())->id == $detail->language_id){
                    $st = [
                        'type' => $typeSettingValue[$detail->type],
                        'label' => $detail->name,
                        'name' => $detail->name,
                        'id_type' => $detail->type,
                    ];
                    if($detail->type == 2){
                        $st['class'] ='editor';
                    }
                }
                $itemDetail[$tmpLang[$detail->language_id]] = $detail->name_detail;
            }

            $setting = [$st];

            foreach ($setting as $keys => $v) {
                $setting[$keys]['value'] = $itemDetail;
                $setting[$keys]['id'] = $tmp[0]->id;
            }


            $html = view('backend.partials.form.setting_detail', compact('setting', 'language'))->render();

            // request otp
            $otpResponse = [
                'html' => $html,
                'error' => 0
            ];

        } catch (\Exception $e) {
            $messaggio = "Error: " . $e->getMessage() . " | ". $e->getFile() . " | " . $e->getLine() . " | " .  " | " . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            sendTelegarem("Error: $messaggio ");

            // request otp
            $otpResponse = [
                'error' => 1
            ];

        }

        return response()->json($otpResponse);
    }
}
