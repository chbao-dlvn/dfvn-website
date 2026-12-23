<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;
use UniSharp\LaravelFilemanager\Events\ImageWasUploaded;

class OptimizeUploadedImageListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {

    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $method = 'on'.class_basename($event);
        if (method_exists($this, $method)) {
            call_user_func([$this, $method], $event);
        }

        // $image = Image::make($event->path());

        // if($image->width() <= 1000) {
        //     return;
        // }

        // $image->fit(500, 500)
        //     ->save();
    }

    public function onImageWasUploaded(ImageWasUploaded $event)
    {
        $path = $event->path();
        //your code, for example resizing and cropping

          // the image will be replaced with an optimized version which should be smaller
        ImageOptimizer::optimize($path,);
    }
}
