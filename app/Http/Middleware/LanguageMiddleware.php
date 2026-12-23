<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;

class LanguageMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Lấy subdomain (ngôn ngữ) từ URL
        $lang = $request->route('lang');

        // Kiểm tra xem ngôn ngữ có hợp lệ không (Ví dụ: 'en' hoặc 'vi')
        if (in_array($lang, ['en', 'vi'])) {
            // Thiết lập ngôn ngữ cho ứng dụng
            App::setLocale($lang);
        } else {
            // Nếu ngôn ngữ không hợp lệ, mặc định là tiếng Việt
            App::setLocale('vi');
        }

        return $next($request);
    }
}
