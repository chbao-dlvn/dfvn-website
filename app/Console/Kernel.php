<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\PagesDetail;
use Spatie\Crawler\Crawler;
use Spatie\Sitemap\SitemapGenerator;
use Spatie\Sitemap\Tags\Url;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();

        $schedule->call(function () {

            ini_set('max_execution_time', 30000000);

            $pages = PagesDetail::all();

            SitemapGenerator::create(env('APP_URL'))
                ->configureCrawler(function (Crawler $crawler) {
                    $crawler->ignoreRobots();
                    //$crawler->setMaximumDepth(1);
                })
                ->hasCrawled(function (Url $url) use ($pages) {

                    $now = Carbon::now();

                    foreach ($pages as $page){
                        if($page->page != null){
                            if($page->page->status == 1 && $page->page->published_at < $now->toDateTimeString()){
                                if (str_contains($url->segment(count($url->segments())), $page->alias.'-'.$page->page_id)) {
                                    $url->setPriority(0.8)
                                        ->setLastModificationDate($page->page->updated_at);
                                    break;
                                }
                            }
                        }
                    }

                    if(str_contains((string)$url->path(), "/en/")){
                        return;
                    }

                    if(str_contains((string)$url->path(), "/storage/")){
                        return;
                    }

                    if(str_contains((string)$url->path(), "/ket-qua-tim-kiem")){
                        return;
                    }

                    if(str_contains((string)$url->path(), "/images/")){
                        return;
                    }

                    if(str_contains((string)$url->url, "/co-hoi-nghe-nghiep?page=")){
                        return;
                    }

                    if(str_contains((string)$url->url, "/viec-lam-ldp?page=")){
                        return;
                    }

                    if(str_contains((string)$url->url, "/hoat-dong-kinh-doanh-15?page=")){
                        return;
                    }

                    if(str_contains((string)$url->url, "/hoat-dong-cong-dong-16?page=")){
                        return;
                    }
                    return $url;
                })
                ->getSitemap()
                ->writeToFile('sitemap.xml');

        })->daily();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
