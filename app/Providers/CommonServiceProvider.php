<?php

namespace App\Providers;

use App\Enums\EnumCommon;
use App\Http\Middleware\setLocale;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Repository\CategoryRepositoryInterface;
use App\Repository\Eloquent\CategoryRepository;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;

class CommonServiceProvider extends ServiceProvider
{
    public $menuItems;
    public $langIdDefault;
    public $lang;

    protected $middleware = [
        'setLocale' => 'App\Http\Middleware\setLocale'
    ];

    /**
     * Register services.
     */
    public function register() {}

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->lang = DB::table('language')->where('code', app()->getLocale())->first();
        $this->langIdDefault = $this->lang ? $this->lang->id : 1;

        $mCategory = new Category();
        $mPage = new Page();
        $cateParent = $mCategory->getCategoryProductParent($this->langIdDefault);

        if ($cateParent) {
            $cate = $mCategory->getListCateChild($cateParent->id, $this->langIdDefault, EnumCommon::TYPE_CATEGORY_PRODUCT, 3);

            if ($cate) {
                $productByCate = [];
                foreach ($cate as $value) {
                    //lấy cate con
                    $listCateChild = $this->getCateChild($mCategory, $value->id);

                    $product = $mPage->getAllProductByCate($listCateChild, $this->langIdDefault);
                    $productByCate[$value->name . '_' . $value->alias . '_' . $value->id] = $product;
                }
                $list = [];

                foreach ($productByCate as $k => $pro) {
                    foreach ($pro as $j => $i) {
                        $list[$k][$i->cate_name][] = $i;
                    }
                }
                $list = moveProductToTop($list, 'Bảo vệ và chăm sóc sức khỏe_bao-ve-va-cham-soc-suc-khoe_6', 'Chi phí y tế', 'Chăm Sóc Sức Khoẻ Toàn Cầu 24/7');
                $this->menuItems = $list;
            }
        }

        view()->composer('layouts.app', function ($view) {
            $view->with([
                'menus' => $this->menuItems
            ]);
        });
    }

    private function getCateChild(Category $mCategory, $cateId)
    {

        $temp = [];
        $cateChild = $mCategory->getListCateChild2($cateId, $this->langIdDefault, EnumCommon::TYPE_CATEGORY_PRODUCT)->toArray();

        if ($cateChild) {
            foreach ($cateChild as $c) {
                array_push($temp, (int)$c->id);
                $this->getCateChild($mCategory, $c->id);
            }
        } else {
            array_push($temp, (int)$cateId);
        }

        return $temp;
    }
}
