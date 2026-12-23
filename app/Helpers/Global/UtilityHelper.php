<?php

use App\Models\Tag;
use App\Models\Page;
use App\Models\User;
use App\Models\Slide;
use App\Models\Options;
use App\Models\Setting;
use App\Models\Category;
use App\Models\Province;
use App\Enums\EnumCommon;
use App\Models\PagesDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
//use Illuminate\Support\Facades\View;
//use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Spatie\ResponseCache\Facades\ResponseCache;

if (!function_exists('formatParrams')) {
    function formatParrams($val)
    {
        foreach ($val as $k => $v) {
            if (is_array($v)) {
                foreach ($v as $k1 => $v1) {
                    if (is_array($v1)) {
                        foreach ($v1 as $k2 => $v2) {
                            $val[$k][$k1][$k2] = trim(addslashes($v2));
                        }
                        continue;
                    }
                    $val[$k][$k1] = trim(addslashes($v1));
                }
                continue;
            }
            $val[$k] = trim(addslashes($v));
        }
        return $val;
    }
}

if (!function_exists('queryLog')) {
    function queryLog($query)
    {
        $sql = $query->toSql();
        $binds = $query->getBindings();
        $result = "";
        $sql_chunks = explode('?', $sql);

        foreach ($sql_chunks as $key => $sql_chunk) {
            if (isset($binds[$key])) {
                $result .= $sql_chunk . '"' . $binds[$key] . '"';
            }
        }

        $result .= $sql_chunks[count($sql_chunks) - 1];

        return $result;
    }
}


if (!function_exists('getOption')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getOption($lang = 1)
    {
        $type = config('global.type_career');
        $data = [];
        $tag = Options::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->get();

        if (!$tag->isEmpty()) {
            foreach ($tag as $c) {
                $data[$type[$c->type]][$c->id] = $c->detail->first()->name;
            }
        }

        return $data;
    }
}

if (!function_exists('getTag')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getTag($type, $lang = 1)
    {
        $data = [];
        $tag = Tag::where(['status' => EnumCommon::STATUS_ACTIVE, 'type' => $type])
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->get();

        if (!$tag->isEmpty()) {
            foreach ($tag as $c) {
                $data[$c->id] = $c->detail->first()->name;
            }
        }

        return $data;
    }
}

if (!function_exists('getCate')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getCate($type = 0, $parrtentId = 0, &$cate = [], $prefix = "-", $lang = 1)
    {
        $where = ['status' => EnumCommon::STATUS_ACTIVE, 'parent_id' => $parrtentId];

        if ($type !== 0)
            $where['type'] = $type;

        $categories = Category::where($where)
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->get();

        if ($categories) {
            foreach ($categories as $c) {
                if ($parrtentId == 0)
                    $cate[$c->id] = "+ " . $c->detail->first()->name;
                else
                    $cate[$c->id] = $prefix . " " . $c->detail->first()->name;
                self:
                getCate($type, $c->id, $cate, $prefix . "-");
            }
        }

        return $cate;
    }
}

if (!function_exists('getParrentCate')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getParrentCate(&$list, $id)
    {
        $list[] = $id;
        $tmp = Category::where(['parent_id' => $id])->get();
        foreach ($tmp as $val) {
            self:
            getParrentCate($list, $val->id);
        }
    }
}


if (!function_exists('getQuys')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getQuys()
    {
        $where = ['status' => EnumCommon::STATUS_ACTIVE];

        $quys = \App\Models\Quys::where($where)
            ->with('detail', function ($query) {
                $query->where('language_id', getCurrentLangId());
            })->get();

        $return = [];
        if ($quys) {
            foreach ($quys as $c) {
                $categories = Category::where(['status' => EnumCommon::STATUS_ACTIVE, 'id' => $c->category_id])
                    ->with('detail', function ($query) {
                        $query->where('language_id', getCurrentLangId());
                    })->first();

                $return[$c->id] = $c->detail->first()->name . ' --[' . $categories->detail->first()->name . ']';
            }
        }

        return $return;
    }
}

if (!function_exists('formatSearch')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function formatSearch($str)
    {
        if (empty($str))
            return $str;

        $str = strtolower($str);
        $unicode = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',

            'd' => 'đ',

            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',

            'i' => 'í|ì|ỉ|ĩ|ị',

            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',

            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',

            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',

            'A' => 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',

            'D' => 'Đ',

            'E' => 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',

            'I' => 'Í|Ì|Ỉ|Ĩ|Ị',

            'O' => 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',

            'U' => 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',

            'Y' => 'Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );

        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        $str = strtolower($str);
        return $str;
    }
}

if (!function_exists('formatUrl')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function formatUrl($str)
    {
        if (empty($str))
            return $str;

        $str = strtolower($str);
        $unicode = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',

            'd' => 'đ',

            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',

            'i' => 'í|ì|ỉ|ĩ|ị',

            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',

            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',

            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',

            'A' => 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',

            'D' => 'Đ',

            'E' => 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',

            'I' => 'Í|Ì|Ỉ|Ĩ|Ị',

            'O' => 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',

            'U' => 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',

            'Y' => 'Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );

        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        $str = preg_replace('/[^A-Za-z0-9\-]/', '-', $str);
        $str = preg_replace('/\s+/', ' ', $str);
        $str = str_replace(' ', '-', $str);
        $str = strtolower($str);
        $str = clean($str);
        $temp = explode('-', $str);
        foreach ($temp as $val) {
            if ($val != '') {
                $data[] = $val;
            }
        }
        $str = implode('-', $data);

        return $str;
    }
}

if (!function_exists('formatUrlUppercase')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function formatUrlUppercase($str)
    {
        if (empty($str))
            return $str;

        $str = strtolower($str);

        $str = str_replace('-', '', $str);
        $str = preg_replace('/\s+/', ' ', $str);
        $str = str_replace(' ', '-', $str);
        $unicode = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',

            'd' => 'đ',

            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',

            'i' => 'í|ì|ỉ|ĩ|ị',

            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',

            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',

            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',

            'A' => 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',

            'D' => 'Đ',

            'E' => 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',

            'I' => 'Í|Ì|Ỉ|Ĩ|Ị',

            'O' => 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',

            'U' => 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',

            'Y' => 'Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );

        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        $str = strtolower($str);
        $str = clean($str);
        $temp = explode('-', $str);

        foreach ($temp as $val) {
            if ($val != '') {
                $data[] = ucfirst($val);
            }
        }
        $str = implode('-', $data);
        return $str;
    }
}

if (!function_exists('getUrlEn')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getUrlEn($request)
    {
        if (empty($request))
            return '';

        $dbLang = DB::table('language')->where('code',  app()->getLocale() == 'en' ? 'vi' : 'en')->first();
        $langIdDefault = $dbLang ? $dbLang->id : 1;

        $postId = $request->route('postId', null);
        $cateId = $request->route('cateId', null);

        $mPage = new Page();
        $mCate = new Category();
        $arrUrl = explode('?', url()->full());

        $newLink = '';
        if (isset($cateId) && $cateId !== null) {
            $category = $mCate->getCategoryById($cateId, $langIdDefault);
            if ($category) {
                $newLink .= '/' . $category->alias . '-' . $cateId;
            } else {
                $page = $mPage->getPageById($cateId, $langIdDefault);

                if ($page && $page->type == EnumCommon::TYPE_CATEGORY_NEWS) {
                    $newLink .= '/' . $page->alias . '-' . $cateId;
                }
            }
        }

        if (isset($cateId) && $cateId !== null) {
            $page = $mPage->getPageById($postId, $langIdDefault);

            if ($page) {
                $newLink .= '/' . $page->alias . '-' . $postId;
            }
        }
        if (isset($arrUrl[1]))
            $newLink .= '?' . $arrUrl[1];

        return $newLink;
    }
}

if (!function_exists('clean')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function clean($string)
    {
        $string = str_replace('', '-', $string); // Replaces all spaces with hyphens.
        return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.

    }
}

if (!function_exists('getProvince')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getProvince($lang = 1)
    {
        $provinces = Province::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('parent_id', '<>', 0)
            ->where('type', '=', 'province')
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->orderBy('sort', 'asc')->get();

        if (!$provinces->isEmpty()) {
            foreach ($provinces as $c) {
                $prov[$c->id] = $c->detail->first()->name;
            }
        }
        return $prov;
    }
}

if (!function_exists('getDistrictByProvince')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getDistrictByProvince($province, $lang = 1)
    {
        $provinces = Province::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('parent_id', '=', $province)
            ->where('type', '=', 'district')
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->orderBy('sort', 'asc')->get();

        $prov = [];
        if (!$provinces->isEmpty()) {
            foreach ($provinces as $c) {
                $temp = ['id' => $c->id, 'name' => $c->detail->first()->name];
                array_push($prov, $temp);
            }
        }
        return $prov;
    }
}

if (!function_exists('get2News2Cate')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function get2News2Cate()
    {

        $result = getCached('get2News2Cate');

        if (!empty($result))
            return $result;

        $cateHdkd = 15;
        $cateHdcd = 16;

        $mPage = new Page();
        $newsHdkd = $mPage->getPageByCateId($cateHdkd, getCurrentLangId());
        $newsHdcd = $mPage->getPageByCateId($cateHdcd, getCurrentLangId());
        $data = [];
        if ($newsHdkd)
            array_push($data, $newsHdkd);
        if ($newsHdcd)
            array_push($data, $newsHdcd);

        setCached('get2News2Cate', $data, 60 * 60);
        return $data;
    }
}

if (!function_exists('getProvinceCms')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getProvinceCms($lang = 1)
    {
        $prov = [];
        $provinces = Province::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->get();

        if (!$provinces->isEmpty()) {
            foreach ($provinces as $c) {
                $prov[$c->id] = $c->detail->first()->name;
            }
        }
        return $prov;
    }
}

if (!function_exists('getListDoiTac')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getListDoiTac()
    {
        $mSlide = new Slide();
        $listSlide = $mSlide->getSlideByType(getCurrentLangId(), EnumCommon::TYPE_SLIDE_DOI_TAC);

        $list = [];
        if ($listSlide) {
            foreach ($listSlide as $value) {
                array_push($list, $value->image);
            }
        }

        return $list;
    }
}

if (!function_exists('getArea')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getArea($lang = 1)
    {
        $prov = [0 => 'Tất cả'];
        $provinces = Province::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('parent_id', '=', 0)
            ->where('type', '=', 'area')
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->orderBy('sort', 'asc')->get();

        if (!$provinces->isEmpty()) {
            foreach ($provinces as $c) {
                $prov[$c->id] = $c->detail->first()->name;
            }
        }
        return $prov;
    }
}

if (!function_exists('getProvinceById')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getProvinceById($id, $lang = 1)
    {
        $provinces = Province::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('id', '=', $id)
            ->with('detail', function ($query) use ($lang) {
                $query->where('language_id', $lang);
            })->first();

        if ($provinces)
            return $provinces->detail->first()->name;

        return false;
    }
}


if (!function_exists('getProvinceByAreaId')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getProvinceByAreaId($id, $lang = 1)
    {
        $prov = [0 => 'Tất cả'];
        $provinces = Province::where(['status' => EnumCommon::STATUS_ACTIVE])
            ->where('type', '=', 'province');
        if ($id !== '0') {
            $provinces = $provinces->where('parent_id', '=', $id);
        }
        $provinces = $provinces->with('detail', function ($query) use ($lang) {
            $query->where('language_id', $lang);
        })->get();

        if ($provinces) {
            foreach ($provinces as $c) {
                $prov[$c->id] = $c->detail->first()->name;
            }
        }

        return $prov;
    }
}

if (!function_exists('getSetting')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getSetting($key, $option = [])
    {
        $result = getCached($key);

        if (!empty($result))
            return $result;

        $tmp = Setting::getDetailSettingByName($key);

        if (!$tmp) {

            // create key
            $type = isset($option['type']) ? $option['type'] : 1;

            $data =  [
                "name" => $key,
                "type" => (int) $type, // 0 text 1 textarea 2 editor 3 image
                "setting-0_lang_vi" => isset($option['value']) ? $option['value'] : "text",
                "setting-0_lang_en" => isset($option['value']) ? $option['value'] : "text",
            ];
            $setting = Setting::create($data);
            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    if ($k == 'vi')
                        $value = $detail['setting-0'];
                    if (empty($detail['setting-0']))
                        $detail['setting-0'] = $value;

                    $tmpUpdate = ['name' => $value, 'language_id' => $language->id];

                    $setting->detail()->create($tmpUpdate);
                }
            }
            $tmp = Setting::getDetailSettingByName($key);
        }


        foreach ($tmp as $detail) {

            if (getCurrentLangIdByCode(app()->getLocale())->id == $detail->language_id) {
                $text = $detail->name_detail;
                break;
            }
        }

        setCached($key, $text, 60 * 60);
        return $text;
    }
}

if (!function_exists('getSettingEdit')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getSettingEdit($key, $option = [])
    {
        $admin = 0;
        if (isAdmin()) {
            $admin = 1;
        }
        $result = getCached($key . $admin);

        if (!empty($result))
            return $result;

        $tmp = Setting::getDetailSettingByName($key);
        if (!$tmp) {

            // create key
            $type = isset($option['type']) ? $option['type'] : 1;

            $data =  [
                "name" => $key,
                "type" => (int) $type, // 0 text 1 textarea 2 editor 3 image
                "setting-0_lang_vi" => isset($option['value']) ? $option['value'] : "text",
                "setting-0_lang_en" => isset($option['value']) ? $option['value'] : "text",
            ];
            $setting = Setting::create($data);
            $dataDetail = getDetail($data);

            if ($dataDetail) {
                foreach ($dataDetail as $k => $detail) {
                    $language = DB::table('language')->where('code', '=', $k)->first();
                    if ($k == 'vi')
                        $value = $detail['setting-0'];
                    if (empty($detail['setting-0']))
                        $detail['setting-0'] = $value;

                    $tmpUpdate = ['name' => $value, 'language_id' => $language->id];

                    $setting->detail()->create($tmpUpdate);
                }
            }
            $tmp = Setting::getDetailSettingByName($key);
        }

        $itemDetail = [];

        $resultLang = getCached('language');

        if (!empty($resultLang)) {
            $language = json_decode($resultLang);
        } else {
            $language = DB::table('language')->get(['code', 'name', 'id'])->toArray();
            setCached('language', json_encode($language, true), 60 * 60);
        }

        $tmpLang = [];
        foreach ($language as $l) {
            $tmpLang[$l->id] = $l->code;
        }

        $typeSettingValue = config('global.type_setting_value');

        foreach ($tmp as $detail) {

            if (getCurrentLangIdByCode(app()->getLocale())->id == $detail->language_id) {
                $text = $detail->name_detail;
                $st = [
                    'type' => $typeSettingValue[$detail->type],
                    'label' => $detail->name,
                    'name' => $detail->name,
                    'id_type' => $detail->type,
                ];
                if ($detail->type == 2) {
                    $st['class'] = 'editor';
                }
            }
            $itemDetail[$tmpLang[$detail->language_id]] = $detail->name_detail;
        }

        $setting = [$st];

        foreach ($setting as $keys => $v) {
            $setting[$keys]['value'] = $itemDetail;
            $setting[$keys]['id'] = $tmp[0]->id;
        }

        $class = isset($option['class']) ? $option['class'] : '';
        $alt = isset($option['alt']) ? "alt='{$option['alt']}'" : '';

        if ($tmp[0]->type == 3) {
            $text = ' <img ' . $alt . ' class="img-fluid loaded ' . $class . '" src="' . $text . '" class="edit-setting-js">';
        }

        if ($tmp[0]->type == EnumCommon::SETTING_VIDEO) {
            $arr = json_decode($text, true);
            $urlV = isset($arr['urlVideo']) ? $arr['urlVideo'] : '';
            $thumb = isset($arr['thumb']) ? $arr['thumb'] : '';
            $note = isset($arr['note']) ? $arr['note'] : '';
            $text = '
                <svg data-video="' . $urlV . '" class="icon-play" width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <rect x="0.939819" y="0.697998" width="45" height="45" fill="url(#pattern0)"/>
                    <defs>
                        <pattern id="pattern0" patternContentUnits="objectBoundingBox" width="1" height="1">
                            <use xlink:href="#image0_7529_38064" transform="scale(0.01)"/>
                        </pattern>
                        <image id="image0_7529_38064" width="100" height="100" xlink:href="data:image/png;base64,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"/>
                    </defs>
                </svg>
                <img width="auto" height="auto" alt="image" class="align-self-center mr-3" src="' . $thumb . '" />
                <div class="media-body">
                    <p class="mt-0"> ' . $note . '</p>
                </div>

            ';
        }

        if ($admin == 1) {

            if ($tmp[0]->type == EnumCommon::SETTING_VIDEO) {
                $text .= ' <span data-key="' . $key . '" data-id="' . $tmp[0]->id . '" class="edit-setting-js">✎</span>';
            } else {
                $text .= ' <span data-key="' . $key . '" data-id="' . $tmp[0]->id . '" class="edit-setting-js">✎</span>';
                $text = "<span class='position-relative m-0'>" . $text . "</span>";
            }

            //            $html = view('backend.partials.form.setting_detail', compact('setting', 'language'))->render();
            //            $currenturl = md5(url()->current());
            //            $temp = Session::get('formData');
            //            $temp[$currenturl][$setting[0]['id']] = $html;
            //            Session::put('formData', $temp);
            //            View::share('formData', implode('', $temp[$currenturl]));

        }

        setCached($key . $admin, $text, 60 * 60);

        return $text;
    }
}

if (!function_exists('isAdmin')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function isAdmin()
    {
        $role_name = strtolower(Auth::user()?->getRoleNames()[0]);

        foreach (config('global.vip_role_name_admin') as $_vip_name) {
            if (strpos(strtolower($role_name), strtolower($_vip_name)) !== FALSE) {
                return true;
            }
        }

        if (Auth::user()?->roles[0]->id == 1) {
            return true;
        }
        return false;
    }
}

if (!function_exists('camelcase')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function camelcase($string = '')
    {
        $tmp = explode('-', $string);
        $string = '';
        foreach ($tmp as $key => $val) {
            if ($key > 0) {
                $string .= ucfirst($val);
                continue;
            }

            $string = $val;
        }
        return $string;
    }
}

//if (!function_exists('highlight')) {
//    /**
//     * Helper to grab the application name.
//     *
//     * @return mixed
//     */
//    function highlight($text, $hightlight)
//    {
//        $hl     = new Highlighter;
//        $output = $hl->highlight($hl->extractRelevant($hightlight, $text, 100), $hightlight, 'b', ['wholeWord' => false]);
//
//        return $output;
//    }
//}

if (!function_exists('setCached')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function setCached($key, $value, $expiresAt)
    {
        Cache::put(app()->getLocale() . "_" . $key, $value, $expiresAt);
        return  Cache::get(app()->getLocale() . "_" . $key);
    }
}

if (!function_exists('getCached')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getCached($key)
    {
        return  Cache::get(app()->getLocale() . "_" . $key);
    }
}

if (!function_exists('forgetCached')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function forgetCached($key)
    {
        ResponseCache::clear();
        return  Cache::forget(app()->getLocale() . "_" . $key);
    }
}

if (!function_exists('flushCached')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function flushCached()
    {
        return  Cache::flush();
    }
}
if (!function_exists('getCurrentLangId')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getCurrentLangId()
    {

        $resultLang = getCached('langId');

        if (!empty($resultLang))
            return $resultLang;

        $lang = DB::table('language')->where('code', app()->getLocale())->first();
        $langId = $lang ? $lang->id : 1;

        setCached('langId', $langId, 60 * 60);

        return $langId;
    }
}

if (!function_exists('genderUrlDynamic')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function genderUrlDynamic($cateId = 0, $postId = 0)
    {
        if ($cateId !== 0 && $postId !== 0) {
            $mPage = new Page();
            $page = $mPage->getPageById($postId, getCurrentLangId());
            if (!$page)
                return route('frontend.notFound');

            return route('frontend.post_detail', [
                'cateSlug' => $page->cate_alias,
                'cateId' => $page->cate_id,
                'postSlug' => $page->alias,
                'postId' => $page->id
            ]);
        } else if ($cateId !== 0 && $postId === 0) {
            $mCategory = new Category();
            $page = $mCategory->getCategoryById($cateId, getCurrentLangId());
            if (!$page)
                return route('frontend.notFound');

            return route(
                'frontend.listing',
                ['cateSlug' => $page->alias, 'cateId' => $cateId]
            );
        } else {
            return route('frontend.notFound');
        }
    }
}

if (!function_exists('getSearchSession')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function getSearchSession($request)
    {
        if (empty($request))
            return [];

        $data = $request->session()->get('keyword');

        if (!$data)
            return [];

        krsort($data);

        return $data;
    }
}

if (!function_exists('isPublisher')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function isPublisher()
    {
        // 1 Super Admin
        // 2 Moderator
        // 3 Publisher

        $role_name = strtolower(Auth::user()?->getRoleNames()[0]);

        foreach (config('global.vip_role_name_publisher') as $_vip_name) {
            if (strpos(strtolower($role_name), strtolower($_vip_name)) !== FALSE) {
                return true;
            }
        }

        if (Auth::user()?->roles[0]->id == 1) {
            return true;
        }
        return false;
    }
}

if (!function_exists('vn_str_filter')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function vn_str_filter($str)
    {
        $unicode = array(
            'a' => 'á|à|ả|ã|ạ|ă|ắ|ặ|ằ|ẳ|ẵ|â|ấ|ầ|ẩ|ẫ|ậ',
            'd' => 'đ',
            'e' => 'é|è|ẻ|ẽ|ẹ|ê|ế|ề|ể|ễ|ệ',
            'i' => 'í|ì|ỉ|ĩ|ị',
            'o' => 'ó|ò|ỏ|õ|ọ|ô|ố|ồ|ổ|ỗ|ộ|ơ|ớ|ờ|ở|ỡ|ợ',
            'u' => 'ú|ù|ủ|ũ|ụ|ư|ứ|ừ|ử|ữ|ự',
            'y' => 'ý|ỳ|ỷ|ỹ|ỵ',
            'A' => 'Á|À|Ả|Ã|Ạ|Ă|Ắ|Ặ|Ằ|Ẳ|Ẵ|Â|Ấ|Ầ|Ẩ|Ẫ|Ậ',
            'D' => 'Đ',
            'E' => 'É|È|Ẻ|Ẽ|Ẹ|Ê|Ế|Ề|Ể|Ễ|Ệ',
            'I' => 'Í|Ì|Ỉ|Ĩ|Ị',
            'O' => 'Ó|Ò|Ỏ|Õ|Ọ|Ô|Ố|Ồ|Ổ|Ỗ|Ộ|Ơ|Ớ|Ờ|Ở|Ỡ|Ợ',
            'U' => 'Ú|Ù|Ủ|Ũ|Ụ|Ư|Ứ|Ừ|Ử|Ữ|Ự',
            'Y' => 'Ý|Ỳ|Ỷ|Ỹ|Ỵ',
        );

        foreach ($unicode as $nonUnicode => $uni) {
            $str = preg_replace("/($uni)/i", $nonUnicode, $str);
        }
        return $str;
    }
}


if (!function_exists('addColumn')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function addColumn()
    {
        $type = DB::select('describe pages_detail');
        $flag = 0;

        foreach ($type as $val) {
            if ($val->Field == 'name_search') {
                $flag = 1;
            }
            if ($val->Field == 'seo_keywords' && $val->Type == 'varchar(1024)') {
                var_dump($val->Type);
                Schema::table('pages_detail', function ($table) {
                    $table->string('seo_keywords')->length('4096')->change();
                });
            }
        }
        if ($flag == 0) {
            Schema::table('pages_detail', function ($table) {
                $table->string('name_search')->length('255')->nullable()->index()->create();
                $table->fullText(['name_search']);
            });

            $page = PagesDetail::whereNull('name_search');

            foreach ($page->get() as $val) {
                $val->name_search = vn_str_filter($val->name);
                $val->update();
            }
        } else {
            $page = PagesDetail::whereNull('name_search');

            foreach ($page->get() as $val) {
                $val->name_search = vn_str_filter($val->name);
                $val->update();
            }
        }
    }
}

if (!function_exists('checkRouteNameActive')) {
    function checkRouteNameActive($route)
    {
        return  Route::is($route);
    }
}

if (!function_exists('getLogs')) {
    function getLogs($pages, $input)
    {
        if (empty($pages->logs)) {
            $user = User::where('id', $pages->created_by)->first();
            if ($user)
                $tmp[] = [
                    'id_customer' => $pages->created_by,
                    'name' => $user->name,
                    'email' => $user->email,
                    'date' => date('d/m/Y H:i:s', strtotime($pages->created_at)),
                    'type' => 'create',
                ];
            $tmp[] = [
                'id_customer' => Auth::id(),
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'date' => date('d/m/Y H:i:s'),
                'type' => isset($input['typeLog']) ? $input['typeLog'] : 'edit',
            ];
        } else {
            $tmp = json_decode($pages->logs);
            $tmp[] = [
                'id_customer' => Auth::id(),
                'name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'date' => date('d/m/Y H:i:s'),
                'type' => isset($input['typeLog']) ? $input['typeLog'] : 'edit',
            ];
        }
        return json_encode($tmp);
    }
}

if (!function_exists('checkXss')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function checkXss(&$data, $type = 0)
    {
        if ($type == 1) {
            if (is_string($data)) {
                $data = removeXss($data);
            }
            if (is_array($data)) {
                foreach ($data as $k => $v) {
                    $data[$k] = removeXss($v);
                }
            }
            return;
        }

        foreach ($data as $k => $v) {
            foreach ($v as $k1 => $v1) {
                $data[$k][$k1] = removeXss($v1);
                //                if($k1 == 'name_search')
                //                    dd(removeXss($v1));
            }
        }
        //        dd($data);
        return;
    }
}

if (!function_exists('removeXss')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function removeXss($string)
    {
        if (is_string($string)) {
            $string = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', "", $string);
            $string = preg_replace('/javascript:/is', "", $string);
            $string = preg_replace('/<object>/is', "", $string);
            $string = preg_replace('/<embed>/is', "", $string);
            $string = preg_replace('/text\/x-scriptlet/is', "", $string);
            removeform($string);
            removeonevent($string);
            if (empty($string))
                $string = 'null';

            return trim($string);
        }
    }
}

if (!function_exists('removeform')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function removeform(&$string)
    {
        $match = '/<form(.*?)<\/form>/is';
        preg_match($match, $string, $matches);
        if (count($matches) > 0) {
            $string = preg_replace($match, "", $string);
            removeform($string);
        }

        return $string;
    }
}

if (!function_exists('removeonevent')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function removeonevent(&$string)
    {


        $match = '/(\s|\W)on(?!load)([a-z]|\s+)+=/is';

        preg_match($match, $string, $matches);
        if (count($matches) > 0) {
            $string = preg_replace($match, "$1 $3", $string);
            removeonevent($string);
        }

        return $string;
    }
}

if (!function_exists('canPreviewPost')) {
    function canPreviewPost($from_layout = false)
    {

        if (Auth::check()) {

            $role_name = strtolower(Auth::user()->getRoleNames()[0]);
            $is_vip = false;
            $user_role_id = Auth::user()->roles[0]->id;

            foreach (config('global.vip_role_name') as $_vip_name) {
                if (strpos(strtolower($role_name), strtolower($_vip_name)) !== FALSE) {
                    $is_vip = true;
                    break;
                }
            }

            if (in_array($user_role_id, config('global.vip_role_id')) || $is_vip) {
                if ($from_layout) {
                    if (str_contains(strtolower($role_name), 'creator') || $user_role_id == 5) {
                        return false;
                    }
                }
                return true;
            }
        }

        return false;
    }
}
