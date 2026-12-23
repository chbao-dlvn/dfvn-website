<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Mail\NotifyMail;
use Mail;
use Throwable;

class SendEmailController extends Controller
{
    public function index()
    {

        try {

            Mail::to('thang.lh@starseed.fr')->send(new NotifyMail());

          } catch (Throwable $exception) {

            return response($exception->getMessage(), 200)
                ->header('Content-Type', 'text/plain');
        }

        return response('Great! Successfully send in your mail', 200)
            ->header('Content-Type', 'text/plain');
    }
}
