<?php

namespace App\Providers;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;

class SetLocaleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(Request $request): void
    {
        $lang = $request->segment(1) == null ? config('app.locale') : $request->segment(1);
        $listLocales = config('app.locales');

        if (isset($listLocales[$lang])) {
            app()->setLocale($lang);
            $lang = Language::select('id')->where('code', '=', $lang)->get();
            $langId =  $lang[0]->id;
        }
        else {
            app()->setLocale(config('app.locale'));
            $lang = Language::select('id')->where('code', '=', config('app.locale'))->get();
            $langId =  $lang[0]->id;
        }
        view()->share('langId',$langId);
    }
}
