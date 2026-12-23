<?php

namespace App\Providers;

//use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use \Illuminate\Support\Facades\Vite;
use Illuminate\Pagination\Paginator;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
//use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->register(RepositoryServiceProvider::class);
        //$this->app->register(\KitLoong\MigrationsGenerator\MigrationsGeneratorServiceProvider::class);

    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        //        if(!Storage::exists('/public/file-career-tmp')) {
        //            Storage::makeDirectory('/public/file-career-tmp', 0777, true, true);
        //            Storage::move('/public/file-career', '/public/file-career-tmp', false);
        //        }else{
        //            $oldBackupImages = Storage::allFiles('/public/file-career');
        //            foreach ($oldBackupImages as $v){
        //                Storage::copy($v, '/public/file-career-tmp/'.basename($v));
        //            }
        //            Storage::deleteDirectory('/public/file-career');
        //        }


        if (!\App::environment('local') || strpos(Request()->url(), 'https') !== false) {
            \URL::forceScheme('https');
        }
        Vite::useBuildDirectory('dist');
        Paginator::useBootstrap();

        $tooManyResponse = static fn() => response()->json([
            'success' => false,
            'message' => 'Too many requests. Please try again later.',
        ], 429);

        RateLimiter::for('api-v1', function (Request $request) use ($tooManyResponse) {
            return Limit::perMinute(60)
                ->by($request->ip())
                ->response($tooManyResponse);
        });

        RateLimiter::for('api-auth', function (Request $request) use ($tooManyResponse) {
            return Limit::perMinute(10)
                ->by($request->ip())
                ->response($tooManyResponse);
        });
    }
}
