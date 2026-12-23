<?php

use Illuminate\Support\Facades\DB;

if (! function_exists('includeFilesInFolder')) {
    /**
     * Loops through a folder and requires all PHP files
     * Searches sub-directories as well.
     *
     * @param $folder
     */
    function includeFilesInFolder($folder)
    {
        try {

            $rdi = new RecursiveDirectoryIterator($folder);

            $it = new RecursiveIteratorIterator($rdi);
            $temp = [];
            while ($it->valid()) {
                if (! $it->isDot() && $it->isFile() && $it->isReadable() && $it->current()->getExtension() === 'php') {
//                    var_dump($it->key()."<br>");
                    $temp[$it->key()] = $it->key();

                }
                $it->next();
            }
            ksort($temp);
            foreach ($temp as $a){
                require $a;
            }

        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }
}

if (! function_exists('includeRouteFiles')) {

    /**
     * @param $folder
     */
    function includeRouteFiles($folder)
    {
        includeFilesInFolder($folder);
    }
}

if (! function_exists('getCurrentLangIdByCode')) {

    function getCurrentLangIdByCode($code)
    {
        $resultLang = getCached('getCurrentLangIdByCode');

        if(empty($resultLang)){
            $resultLang = DB::table('language')->where('code', '=', $code)->first();
            setCached('getCurrentLangIdByCode',$resultLang,60*60);
        }

        return $resultLang;
    }
}
