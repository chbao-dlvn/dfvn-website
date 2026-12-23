<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRedirect
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $path = $request->path();
        foreach (config('redirect') as $key => $v){
            if(strpos($path, $key) !== false)
                return redirect($v);
        }


//        $temp = [];
//        $value = config('redirect.value');
//
//        foreach (config('redirect.key') as $k => $v){
//            $temp['"'.trim($v).'"'] = '"'.trim($value[$k]).'"';
//        }
//        echo "<pre>";
//        print_r($temp);
//        dd(1);
//       dd($request->url());
//
//        return redirect(RouteServiceProvider::ADMIN);

        return $next($request);
    }
}
