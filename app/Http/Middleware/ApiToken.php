<?php

namespace App\Http\Middleware;

use App\Http\Traits\Common;
use Closure;
use Illuminate\Http\Request;

class ApiToken
{
    //use Common;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {

//        if (!$request->session()->has('token'))
//            $this->_initApi($request);
//
//        if (!$request->session()->has('stores'))
//            $this->_initStore($request);

        return $next($request);
    }


}
