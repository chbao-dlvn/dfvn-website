<?php

use Illuminate\Support\Facades\Route;
use App\Models\ContactUs;
// All route names are prefixed with 'admin.'.
use Spatie\Menu\Html;
use Spatie\Menu\Link;

Menu::macro('main', function() {

    $menu = Menu::new();
    $menu->addClass('menu')
         ->add(Html::raw('<span>Hi! '.Auth::user()->email.'</span>')->addParentClass('sidebar-title'));
    $navigationAdmin = config('navigation.admin');
    $user = Auth::user();

    foreach ($navigationAdmin as $v){

        if(isset($v['permission']) && !$user->can($v['permission']))
            continue;

        if(isset($v['liClass'] ) && $v['liClass'] == "sidebar-title"){

            $menu->add(Html::raw('<span>'.$v['label'].'</span>')->addParentClass($v['liClass']));
            continue;
        }

        if(!isset($v['pages'])){

            if(isset($v['permission']) && !$user->can($v['permission']))
                continue;

            if($v['permission'] == 'contact-us-list'){
                $countContactUnRead = ContactUs::getCountContactUnRead();
                if($countContactUnRead > 0){
                    $menu->add(Link::to(route($v['route']), Html::raw($v['extended']['before']. '<span>'.$v['label'].'</span>'. '<div class="rounded ms-1 px-1 text-center bg-danger bg-gradient text-white">'. $countContactUnRead  .'</div>')->render())
                    ->addParentClass($v['liClass'])->addClass($v['aclass']));
                    continue;
                }
            }

            $menu->add(Link::to(route($v['route']), Html::raw($v['extended']['before']. '<span>'.$v['label'].'</span>')->render())
                ->addParentClass($v['liClass'])->addClass($v['aclass']));
            continue;
        }

        // has sub menu
        $submenu = Menu::new()->addClass('submenu');

        foreach ($v['pages'] as $p){

            if(isset($p['permission']) && !$user->can($p['permission']))
                continue;

            $submenu->add(Link::to(route($p['route']), $p['label'])->addParentClass($p['liClass']));
        }

        $menu->submenu(
            '<a href="#" class=\''.$v['class'].'\'>'.$v['extended']['before'].'<span>'.$v['label'].'</span></a>',
            $submenu->addParentClass('sidebar-item has-sub')
        );

    }

    $menu->add(Html::raw(view('backend.logout')->render())->addParentClass('sidebar-item'));

    $menu->setActive(URL::current());

    return $menu;
});
