<?php

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

if (!function_exists('appName')) {
    /**
     * Helper to grab the application name.
     *
     * @return mixed
     */
    function appName()
    {
        return config('app.name', 'Laravel Petit');
    }
}

if (!function_exists('carbon')) {
    /**
     * Create a new Carbon instance from a time.
     *
     * @param $time
     * @return Carbon
     *
     * @throws Exception
     */
    function carbon($time)
    {
        return new Carbon($time);
    }
}

if (!function_exists('homeRoute')) {
    /**
     * Return the route to the "home" page depending on authentication/authorization status.
     *
     * @return string
     */
    function homeRoute()
    {
        if (auth()->check()) {
            if (auth()->user()->isAdmin()) {
                return 'admin.dashboard';
            }

            if (auth()->user()->isUser()) {
                return 'frontend.user.dashboard';
            }
        }

        return 'frontend.index';
    }
}

if (!function_exists('sendTelegarem')) {
    /**
     * Return the route to the "home" page depending on authentication/authorization status.
     *
     * @return string
     */
    function sendTelegarem($messaggio)
    {
        if (env('APP_DEBUG') && env('APP_ENV') == 'local') {
            if (isset($_SERVER['SERVER_NAME'])) {

                $domain = $_SERVER['SERVER_NAME'];
                if (str_contains($domain, 'laravel-starseed.com') || str_contains($domain, 'localhost') || str_contains($domain, 'daichi.starseed.fr') || str_contains($domain, '127.0.0.1')) {
                    $url = "https://api.telegram.org/bot6244899425:AAHeMxzHgGEh81Gfc8sQ_9QMNPLZkX7Cr3Y/sendMessage?chat_id=-507674477";
                    $url = $url . "&text=" . urlencode($messaggio);
                    $ch = curl_init();
                    $optArray = array(
                        CURLOPT_URL => $url,
                        CURLOPT_RETURNTRANSFER => true
                    );
                    curl_setopt_array($ch, $optArray);
                    $result = curl_exec($ch);
                    curl_close($ch);

                    return $result;
                }
            }
        }
    }
}

if (!function_exists('curlPost')) {
    /**
     * Return the route to the "home" page depending on authentication/authorization status.
     *
     * @return string
     */
    function curlPost($url, $data)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_TIMEOUT, 15);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
            'Accept: application/json',
            'Content-Type: application/json',
            'Client_id:' . config('tool.client_id'),
            'Client_secret:' . config('tool.client_secret'),
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $data = json_encode($data);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

        $resp = curl_exec($curl);
        curl_close($curl);

        return $resp;
    }
}

if (!function_exists('curlGet')) {
    /**
     * Return the route to the "home" page depending on authentication/authorization status.
     *
     * @return string
     */
    function curlGet($endpoint)
    {
        $defaultParams = [
            "token" => session('token'),
            "sign" => session('sign'),
            "apiclientid" => session('apiclientid'),
        ];
        //store là session('specificStore')

        $parse = parse_url($endpoint);
        if (isset($parse['query']))
            $queryBuilder = $endpoint . '&' . Arr::query($defaultParams);
        else
            $queryBuilder = $endpoint . '?' . Arr::query($defaultParams);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $queryBuilder);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $resp = curl_exec($ch);

        curl_close($ch);

        return $resp;
    }
}

if (!function_exists('getDomain')) {
    /**
     * Return the route to the "home" page depending on authentication/authorization status.
     *
     * @return string
     */
    function getDomain()
    {
        $domain = env('APP_API_LOCAL');
        if (\App::environment('production')) {
            $domain = env('APP_API_REAL');
        }

        return $domain;
    }
}

if (!function_exists('logDebug')) {
    /**
     * Return the route to the "home" page depending on authentication/authorization status.
     *
     * @return string
     */
    function logDebug($func, $mss)
    {

        //        Log::emergency($message);
        //        Log::alert($message);
        //        Log::critical($message);
        //        Log::error($message);
        //        Log::warning($message);
        //        Log::notice($message);
        //        Log::info($message);
        //        Log::debug($message);
        sendTelegarem("Error: " . $func . " | " . $mss . " | " . URL::current());
        return Log::$func($mss);
    }
}


if (!function_exists('getDetail')) {

    function getDetail($data, $type = 0)
    {
        $result = [];
        foreach ($data as $key => $item) {
            if (strpos($key, '_lang_') !== false) {
                $k = explode('_lang_', $key);
                $result[$k[1]][$k[0]] = $item;
            }
        }

        // fix en null
        foreach ($result as  $k => $detail) {
            if (empty($detail['name']) && $k)
                $result[$k]['name'] = $result['vi']['name'] ?? '';
            if (isset($result['vi']['address']) && empty($detail['address']))
                $result[$k]['address'] = $result['vi']['address'] ?? '';

            if ($type == 1)
                $result[$k]['name_search'] = vn_str_filter($result[$k]['name']);

            if (isset($result[$k]['alias']))
                $result[$k]['alias'] = str_replace(' ', '', $result[$k]['alias']);

            if (isset($result[$k]['name']))
                $result[$k]['name'] = strip_tags($result[$k]['name']);
            if (isset($result[$k]['sapo']))
                $result[$k]['sapo'] = strip_tags($result[$k]['sapo']);
            if (isset($result[$k]['seo_description']))
                $result[$k]['seo_description'] = strip_tags($result[$k]['seo_description']);
            if (isset($result[$k]['seo_keywords']))
                $result[$k]['seo_keywords'] = strip_tags($result[$k]['seo_keywords']);
            if (isset($result[$k]['name']))
                $result[$k]['name'] = strip_tags($result[$k]['name']);
            if (isset($result[$k]['alias']))
                $result[$k]['alias'] = strip_tags($result[$k]['alias']);
            if (isset($result[$k]['short_description']))
                $result[$k]['short_description'] = strip_tags($result[$k]['short_description']);
            if (isset($result[$k]['sub_title']))
                $result[$k]['sub_title'] = strip_tags($result[$k]['sub_title']);
            if (isset($result[$k]['seo_title']))
                $result[$k]['seo_title'] = strip_tags($result[$k]['seo_title']);
            if (isset($result[$k]['name_search']))
                $result[$k]['name_search'] = strip_tags($result[$k]['name_search']);
        }

        checkXss($result);
        return $result;
    }
}

if (!function_exists('getDetailSettings')) {

    function getDetailSettings($data)
    {
        $result = [];
        foreach ($data as $key => $item) {

            if (strpos($key, '_lang_') !== false) {
                $k = explode('_lang_', $key);
                $result[$k[0]][$k[1]] = $item;
            }
        }

        foreach ($result as $k => $val) {
            $tmp = '';
            foreach ($val as $key => $valS) {
                if ($key == 'vi')
                    $tmp = $valS;
                if (empty($valS))
                    $result[$k][$key] = $tmp;
            }
        }


        return $result;
    }
}
if (!function_exists('moveProductToTop')) {
    function moveProductToTop(array $categoryProducts, string $mainCategoryKey, string $subCategoryKey, string $productName): array
    {
        if (isset($categoryProducts[$mainCategoryKey][$subCategoryKey])) {
            $products = $categoryProducts[$mainCategoryKey][$subCategoryKey];
            foreach ($products as $key => $productGroup) {
                if (isset($productGroup->name) && $productGroup->name == $productName) {
                    $productToMove = $products[$key];
                    unset($products[$key]);
                    array_unshift($products, $productToMove);
                    $categoryProducts[$mainCategoryKey][$subCategoryKey] = $products;
    
                    break;
                }
            }
        }
    
        return $categoryProducts;
    }
}
if(!function_exists('moveItemToFirstPosition')) {
    function moveItemToFirstPosition($data, $targetAlias) {
        // Tìm vị trí của cặp phần tử có alias cần tìm
    $targetPair = null;

    foreach ($data as $key => &$items) {
        if (isset($items[0]) && is_object($items[0]) && isset($items[0]->alias) && $items[0]->alias === $targetAlias) {
            // Lưu lại cặp phần tử và xóa nó khỏi mảng
            $targetPair = $items;
            unset($data[$key]);
            break;
        }
    }

    // Nếu tìm thấy cặp phần tử cần di chuyển, đưa nó lên đầu của $data
    if ($targetPair) {
        array_unshift($data, $targetPair);
    }
  
    // Trả về mảng sau khi đã xử lý
    return $data;
    }
    
}
if (!function_exists('moveProductToTopStyle2')) {
    function moveProductToTopStyle2( $data = [],  $tab = '', $targetAlias = '')
    {
        if (isset($data[$tab])) {
            $products = $data[$tab] ?? [];
            $targetPair = null;

            foreach ($products as $key => &$items) {
                if (isset($items[0]) && is_object($items[0]) && isset($items[0]->alias) && $items[0]->alias === $targetAlias) {
                    // Lưu lại cặp phần tử và xóa nó khỏi mảng
                    $targetPair = $items;
                    unset($products[$key]);
                    break;
                }
               
            }
            if ($targetPair) {
                array_unshift($products, $targetPair);
            }
            $data[$tab] = $products;
          

       
   
       

        }
        return $data;
       
    
       
    }
}