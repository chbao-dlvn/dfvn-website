<?php

namespace App\Providers;

use App\Enums\EnumCommon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Page;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/home';

    public const ADMIN = '/control/dashboard';
    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));


            $request = new \Illuminate\Support\Facades\Request();

            if($request::segment(1) !== config('app.route-backend')){
                
                $lang = $request::segment(1) == null ? 'vi' : $request::segment(1);
                
                if (in_array($lang, Config::get('app.alt_langs'))) {
                    App::setLocale($lang);
                    //Config::set('app.locale_prefix', $lang);
                }

                $temp  =Lang::get('routes');

                if($request::segment(1) == 'landing-page-tuyen-dung'){
                    $mPage = new Page();
                    $pageMain = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_LDP_TUYEN_DUNG, 1);

                    $temp['tuyendung_landing_page'] = $pageMain->alias;
                }

                /*
                 * Set up route patterns - patterns will have to be the same as in translated route for current language
                 */
                foreach($temp as $k => $v) {
                    Route::pattern($k, $v);
                }

            }

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });





    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
