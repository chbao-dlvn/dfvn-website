<div class="nav-top-item nav-language">


    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto"  loading="lazy" alt="{{ config('global.alt_default') }}"
         class="img-icon-lang img-fluid"
         src="{{ Vite::asset(app()->getLocale() === 'en' ? 'resources/frontend/images/common/flag-en.svg' : 'resources/frontend/images/common/flag.svg') }}"/>

    <span class="text-uppercase cursor-pointer custom-a">{{ app()->getLocale() === 'en' ? 'EN': 'VN' }}
{{--        @include('frontend/partials/svg/chevron-down')--}}
    </span>

{{--    <div class="dropdown-menu-custom">--}}
{{--        @php--}}
{{--            $route = Route::getCurrentRoute();--}}
{{--            $key = array_shift($route->parameterNames);--}}

{{--            $r = '';--}}
{{--            if ($key !== null){--}}
{{--                if(Lang::has('routes.'. $key) === false){--}}
{{--                    $r = str_replace('/en','', getUrlEn(request()));--}}
{{--                    // nên return về home--}}
{{--                }--}}
{{--                else{--}}
{{--                    $r = '/' . Lang::get('routes.'. $key , [] , app()->getLocale() == 'en' ? 'vi': 'en');--}}
{{--                }--}}
{{--            }--}}

{{--        @endphp--}}
{{--        <a class="custom-a" href="{{ url((app()->getLocale() == 'en' ? '': 'en').$r) }}">--}}
{{--            @if(app()->getLocale() === 'en')--}}
{{--                @include('frontend.components.lazay.image',[--}}
{{--                    'class' => 'img-hotline img-fluid',--}}
{{--                    'src' => Vite::asset('resources/frontend/images/common/flag.svg')--}}
{{--                ])--}}
{{--                VN--}}
{{--            @else--}}
{{--                @include('frontend.components.lazay.image',[--}}
{{--                    'class' => 'img-hotline img-fluid',--}}
{{--                    'src' => Vite::asset('resources/frontend/images/common/flag-en.svg')--}}
{{--                ])--}}
{{--                EN--}}
{{--            @endif--}}
{{--        </a>--}}

{{--    </div>--}}
</div>
