<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function getFile($foldername,$filename)
    {
//        if (auth()->check() )
//        {
//            $fullpath="{$foldername}-tmp/{$filename}";
//            Storage::makeDirectory('/public/file-career-tmp');
//            Storage::move('/public/file-career', '/public/file-career-tmp', false);
//
//            if (!file_exists(storage_path('app/public/'.$fullpath))) {
//                return abort(404);
//            }
//            return response()->download(storage_path('app/public/'.$fullpath), null, [], null);
//        }
        dd(1);
    }
}
