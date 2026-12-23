<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;


class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function render($request, Throwable $e)
    {
        if ($request->is('api/*')) {
            if ($e instanceof \Spatie\Permission\Exceptions\UnauthorizedException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden',
                ], 403);
            }

            return parent::render($request, $e);
        }
        if ($this->isHttpException($e)) {
            switch ($e->getStatusCode()) {
                case '404':
                    if($e->getMessage() != 'Attempt to read property "image" on null')
                        return redirect()->route('frontend.notFound');
                    return parent::render($request, $e);
                default:
                    if($e->getMessage() == 'Attempt to read property "image" on null')
                        return parent::render($request, $e);
                    return abort(404);
            }
        } else {
            return parent::render($request, $e);
        }
    }

    public function register()
    {
    }


}
