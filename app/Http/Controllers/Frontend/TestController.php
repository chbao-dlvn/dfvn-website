<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PagesDetail;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\ResponseCache\Facades\ResponseCache;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Monolog\Level;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Monolog\Formatter\LineFormatter;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


class TestController extends Controller
{
    public function indexAction(Request $request){

        $type = (int) $request->get('type');

        if($type == 2){
            // https://dai-ichi-life.com.vn/thong-tin-quy-dau-tu   layout 31

            $page = Page::where('layout', 31)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                    $s->seo_keywords = $s->seo_keywords." 111";
                    //$s->update();
                }
            }


            // https://dai-ichi-life.com.vn/tuyen-dung layout 15

            $page = Page::where('layout', 15)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }


            // https://dai-ichi-life.com.vn/gioi-thieu layout 4

            $page = Page::where('layout', 4)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/lien-he layout 29

            $page = Page::where('layout', 29)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/tinh-phi-bao-hiem layout 37

            $page = Page::where('layout', 37)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/chuong-trinh-uu-tien-tuyen-sinh layout 35

            $page = Page::where('layout', 35)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/quy-dau-tu-mo-dfvn layout 36

            $page = Page::where('layout', 36)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/ve-tap-doan-dai-ichi layout 25

            $page = Page::where('layout', 25)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/dfvn layout 23

            $page = Page::where('layout', 23)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/thanh-tuu-giai-thuong layout 24
            echo "cate <br>";
            $page = Page::where('layout', 24)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/quy-lien-ket-don-vi-36 cate 36

            $page = Category::where('id', 36)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/quy-lien-ket-chung-37

            $page = Category::where('id', 37)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/quy-huu-tri-tu-nguyen-38\

            $page = Category::where('id', 38)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/lai-suat-san-pham-an-phuc-hung-thinh-40

            $page = Category::where('id', 40)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/lai-suat-ap-dung-cho-hop-dong-bao-hiem-41

            $page = Category::where('id', 41)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/bao-cao-tai-chinh-32

            $page = Category::where('id', 32)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            // https://dai-ichi-life.com.vn/quy-vi-cuoc-song-tuoi-dep layout cate 31

            $page = Category::where('id', 31)->get();
            foreach ($page as $v){
                var_dump($v->id);
                foreach ($v->detail()->get() as $s){
                    var_dump($s->seo_keywords);
                }
            }

            var_dump($type);
        }

        if($type ==1){

            Schema::table('pages_detail', function ($table) {
                $table->string('seo_keywords')->length('4096')->nullable()->change();
            });
            $check= Permission::where(['name' => 'contact-potential']);
            if($check->count() == 0){
                Permission::create([
                    'guard_name' => 'web',
                    'name' => 'contact-potential'
                ]);
            }


//            addColumn();
            var_dump($type);
        }


        //flushCached();
//        if(Cache::get('db_query')){
//            var_dump(Cache::get('db_query'));
//            var_dump("abd");
//            dd(Cache::get('db_query'));
//
//        }
//        var_dump(Cache::get('db_query'));
//        Cache::put('db_query', '123', 10000);
//        var_dump(Cache::get('db_query'));
//        dd(Cache::get('db_query'));
        //Artisan::call('responsecache:clear');
      //  $search= "đồn";
      //  Artisan::call('tntsearch:import', ['model' => 'App\\Models\\PagesDetail']);
      //  Request::session()->flash('status', 'All article was index!');
       // $data = PagesDetail::search($search)->get();
        //ResponseCache::clear();
//        logDebug('debug', 'An informational message.');
//        logDebug('error', 'An informational message.');
//        logDebug('warning', 'An informational message.');
//        logDebug('notice', 'An informational message.');
//        logDebug('alert', 'An informational message.');
//        logDebug('emergency', 'An informational message.');
       // $string = getSetting('global_title');

//        Schema::create('users1', function (Blueprint $table) {
//            $table->id();
//            $table->string('name');
//            $table->string('email')->unique();
//            $table->timestamp('email_verified_at')->nullable();
//            $table->string('password');
//            $table->rememberToken();
//            $table->timestamps();
//        });

//        Schema::table('users1', function($table)
//        {
//            $table->integer('email')->change();
//        });

        // create a log channel
//        $log = new Logger('name');
//
//        $dateFormat = "j/n/Y, g:i a";
//        $output = "[%datetime%] %message%\n";
//
//        // finally, create a formatter
//        $formatter = new LineFormatter($output, $dateFormat);
//        $fileName = 'test.log';
//
//        if (File::exists(storage_path('logs/'.$fileName))) {
//            unlink(storage_path('logs/'.$fileName));
//        }
//
//
//        $file = new StreamHandler(storage_path('logs/'.$fileName), Level::Warning);
//        $file->setFormatter($formatter);
//
//
//        $log->pushHandler($file);
//        // add records to the log
//        $log->warning('Foo');
//        $log->error('Bar');
//
//        $content = file_get_contents(storage_path('logs/' . $fileName));
//
//        var_dump($content);

        return view('frontend.test.index');
    }

    public function index2Action(){
        dd(Cache::get('db_query'));
        return view('frontend.test.index', compact('string', 'data', 'search'));
    }

    public function checkImage(){

        $articles = PagesDetail::where([
            ['language_id', 1]
        ])->get();

        $articles_miss_image = [];

        foreach($articles as $article){
            $image = $article->image;

            if (str_contains($image , "/storage/")) {
                $image = str_replace('/storage','', $image);
                if(!Storage::disk('public')->exists($image)){
                    $articles_miss_image[] = $article;
                }
            }
            else{
                if(!File::exists(public_path($image))){
                    $articles_miss_image[] = $article;
                }
            }
        }

        return view('frontend.test.check-image',[
            'articles' => $articles_miss_image
        ]);
    }
}
