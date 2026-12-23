<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\EnumCommon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\InvestorRelationsNews;
use SimplePie\SimplePie;

class InvestorRelationsNewsController extends Controller
{
    public function index(Request $request)
    {
        $langId = getCurrentLangId();
        $lang = $request->route('lang', null);
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTOR_RELATIONS_NEWS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $mNews = new InvestorRelationsNews();
        $investorsRelationsNewsSticky = $mNews->getStickyNews($langId, $sticky = 1);

        $investorsRelationsNewsHighlights = $mNews->getHighlightsNews($langId, $sticky = 0, $highlights = 1, $limit = 9);

        $investorsRelationsNews = $mNews->getNews($langId, $limit = 5);

        $rssItems = $this->getRSS('https://vnexpress.net/rss/kinh-doanh.rss');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.fund-news', [
            'page' => $page,
            'lang' => $lang,
            'investorsRelationsNewsSticky' => $investorsRelationsNewsSticky,
            'investorsRelationsNewsHighlights' => $investorsRelationsNewsHighlights,
            'investorsRelationsNews' => $investorsRelationsNews,
            'rssItems' => $rssItems,
            'classPage' => 'investor-news-page'
        ]);
    }

    public function detail(Request $request)
    {
        $langId = getCurrentLangId();
        $lang = $request->route('lang', null);
        $nodeId = $request->route('nodeId', null);
        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTOR_RELATIONS_NEWS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $mNews = new InvestorRelationsNews();

        $investorsRelationsNews = $mNews->getRelatedNews($langId)->paginate(5);
        $investorsRelationsNewsDetail = $mNews->getNewsById($langId, $nodeId);

        if (!$investorsRelationsNewsDetail) {
            $investorsRelationsNewsDetail = $mNews->getNewsById($langId == 1 ? 2 : 1, $nodeId);
            if (!$investorsRelationsNewsDetail)
                return redirect()->route('frontend.notFound');
        }

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.fund-news-detail', [
            'page' => $page,
            'lang' => $lang,
            'investorsRelationsNewsDetail' => $investorsRelationsNewsDetail,
            'investorsRelationsNews' => $investorsRelationsNews,
            'classPage' => 'news-detail-page'
        ]);
    }

    public function rssNews(Request $request)
    {
        $langId = getCurrentLangId();
        $lang = $request->route('lang', null);
        $id = $request->route('id', null);

        if ($id != '4')
            return redirect()->route('frontend.notFound');

        $mPage = new Page();
        $page = $mPage->getLayoutPage(EnumCommon::TYPE_LAYOUT_INVESTOR_RELATIONS_NEWS, getCurrentLangId());
        if (!$page)
            return redirect()->route('frontend.notFound');

        $rssItems = $this->getRSS('https://vnexpress.net/rss/kinh-doanh.rss');

        if (!empty($lang)) {
            $lang = '/' . $lang;
        }

        return view('frontend.home.rss-news', [
            'page' => $page,
            'lang' => $lang,
            'rssItems' => $rssItems,
            'classPage' => 'rss-feed-page'
        ]);
    }

    public function getRSS($url)
    {
        $feed = new \SimplePie\SimplePie();
        $feed->set_feed_url($url);
        $feed->enable_cache(false);
        $feed->init();
        $items = $feed->get_items();
        $rssItems = [];

        foreach ($items as $item) {
            $rssItems[] = [
                'title'       => $item->get_title(),
                'link'        => $item->get_link(),
                'description' => $item->get_description(),
                'pubDate'     => $item->get_date(),
            ];
        }

        return $rssItems;
    }
}
