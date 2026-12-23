<?php

namespace App\Http\Middleware;

use App\Models\Page;
use App\Models\PagesDetail;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Spatie\ResponseCache\Facades\ResponseCache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
class ClearCache
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string|null  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        //addColumn();
        flushCached();
        ResponseCache::clear();
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('route:clear');
        Artisan::call('config:clear');
        return $next($request);
    }

    private function _getRange($data)
    {
        if (count($data) == 0) {
            return;
        }
        foreach ($data as $key => $val) {
            $injected = yield $key => $val;

            if ($injected === 'stop') {
                return;
            }
        }
    }
}
