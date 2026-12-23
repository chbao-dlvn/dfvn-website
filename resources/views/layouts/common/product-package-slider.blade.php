@push('styles')
    @vite([
        // 'resources/frontend/sass/page/partials/_swiper-pagination.scss', => add this SCSS to the view using slider
        'resources/frontend/sass/page/partials/_product-package-slider.scss',
    ])
@endpush

{{-- SẢN PHẨM BẢO HIỂM BỔ TRỢ --}}
<div class="container switch-background {{ $container_class??'reset-padding-container' }} for-slider">
    <div class="product-package-slider radius-24 bg-color-3 position-relative {{ $external_slider_class??'' }}">
        {{-- <div class="row">
            <div class="col-12 m-auto reset-padding-col">

            </div>
        </div> --}}
        <div class="product-header text-center">
            <h2 class="product-header__title">{!! $tab_id === 4 ? $title : getSettingEdit($title) ?? 'Title slider goes here'  !!}</h2>
            @if(isset($desc))
            <p class="product-header__subtitle border-0 m-0">{!! $tab_id === 4 ? $desc : getSettingEdit($desc) !!}</p>
            @endif
        </div>

        @if(isset($tab_id))

            @switch($tab_id)
                @case(1)
                     {{-- Tab --}}
                        <div class="tab-container d-flex justify-content-center">
                            <ul class="nav" id="tabbar" role="tablist">

                                @if(isset($slide))
                                    @foreach($slide as $k => $s)
                                        <li class="nav__item">
                                            <a class="tab-title {{ formatUrl($k) == 'tat-ca'? 'active':'' }}" id="{{ formatUrl($k) .'_'. $tab_id}}-tab" data-bs-toggle="tab"
                                               href="#{{ formatUrl($k).'_'. $tab_id}}-tab-pane" role="tab" aria-controls="{{ formatUrl($k) .'_'. $tab_id }}-tab-pane" aria-selected="true">{{ $k }}</a>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <div class="tab-content" id="myTabContent">

                            @if(isset($slide))
                                @foreach($slide as $k => $s)
                                    <div class="tab-pane fade {{ formatUrl($k) == 'tat-ca'? 'show active':'' }}" id="{{ formatUrl($k) .'_'. $tab_id}}-tab-pane" role="tabpanel"
                                         aria-labelledby="{{ formatUrl($k) .'_'. $tab_id}}-tab" tabindex="0">

                                        <div class="swiper swiper-product-slider {{ $swiper_class }}">
                                            <div class="swiper-wrapper {{ count($s) < 4 ? 'justify-content-lg-center': '' }} {{ $wrapper_class??'' }}">

                                                @foreach ($s as $item)

                                                    <div class="swiper-slide be-pattern radius-32">
                                                        <div class="product-item d-flex flex-column justify-content-start h-100 radius-24">
                                                            <a href="{{ route('frontend.post_detail', [
                                                                    'cateSlug' => explode('_',$key)[0],
                                                                    'cateId'=>explode('_',$key)[1],
                                                                    'postSlug' => $item->alias,
                                                                    'postId' => $item->id
                                                                    ]) }}">
                                                                <div class="product-item__photo">
                                                                    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid" loading="lazy" alt="{{ config('global.alt_default') }}"
                                                                         src="{{ $item->thumbnail ??  '' }}" alt="{{ $item->name }}">
                                                                </div>
                                                                <div class="d-flex flex-column product-item__info flex-grow-1 justify-content-between">
                                                                    <p class="product-item__info__tag">{{ $item->sub_title ? $item->sub_title : $item->cate_name }}</p>
                                                                    <h3 class="product-item__info__title m-0 flex-grow-0 {{ $disable_min_height??'min-height-class' }}">{{ $item->name }}</h3>
                                                                    <ul class="product-item__info__desc m-0 flex-grow-1">
                                                                        @if($item->short_description !== null && count(explode(',', $item->short_description)) > 0)
                                                                            @foreach (explode(',', $item->short_description) as $li)
                                                                                <li>{{ $li }}</li>
                                                                            @endforeach
                                                                        @endif
                                                                    </ul>
                                                                    <a href="{{ route('frontend.post_detail', [
                                                                        'cateSlug' => explode('_',$key)[0],
                                                                        'cateId'=>explode('_',$key)[1],
                                                                        'postSlug' => $item->alias,
                                                                        'postId' => $item->id
                                                                        ]) }}"
                                                                       class="product-item__info__view-more">Xem chi tiết
                                                                        <div class="icon rounded-pill d-inline-flex align-items-center justify-content-center">
                                                                            @include('frontend.partials.svg.right-arrow')
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>

                                                @endforeach

                                            </div>

                                            <div class="{{ $pagination_class }} text-center swiper-pagination-product"></div>

                                        </div>
                                    </div>

                                @endforeach
                            @endif
                        </div>
                @break
                @case(2)
                         {{-- Tab --}}
                    <div class="tab-container d-flex justify-content-center">
                        <ul class="nav" id="tabbar" role="tablist">

                            @if(isset($slide))
                                @foreach($slide as $k => $s)
                                    <li class="nav__item">
                                        <a class="tab-title {{ formatUrl($k) == 'tat-ca'? 'active':'' }}" id="{{ formatUrl($k) .'_'. $tab_id}}-tab" data-bs-toggle="tab"
                                           href="#{{ formatUrl($k).'_'. $tab_id}}-tab-pane" role="tab" aria-controls="{{ formatUrl($k) .'_'. $tab_id }}-tab-pane" aria-selected="true">{{ $k }}</a>
                                    </li>
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    <div class="tab-content" id="myTabContent">

                        @if(isset($slide))
                            @foreach($slide as $k => $s)
                                <div class="tab-pane fade {{ formatUrl($k) == 'tat-ca'? 'show active':'' }}" id="{{ formatUrl($k) .'_'. $tab_id}}-tab-pane" role="tabpanel"
                                     aria-labelledby="{{ formatUrl($k) .'_'. $tab_id}}-tab" tabindex="0">

                                    <div class="swiper swiper-product-slider {{ $swiper_class }}">
                                        <div class="swiper-wrapper {{ count($s) < 4 ? 'justify-content-lg-center': '' }} {{ $wrapper_class??'' }}">

                                            @foreach ($s as $item)

                                                <div class="swiper-slide be-pattern radius-32">
                                                    <div class="product-item d-flex flex-column justify-content-start h-100 radius-24">
                                                        <a href="{{ route('frontend.post_detail', [
                                                                        'cateSlug' => explode('_',$key)[0],
                                                                        'cateId'=>explode('_',$key)[1],
                                                                        'postSlug' => $item->alias,
                                                                        'postId' => $item->id
                                                                        ]) }}">
                                                            <div class="product-item__photo">
                                                                <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid" loading="lazy" alt="{{ config('global.alt_default') }}"
                                                                     src="{{ $item->thumbnail ??  $item->thumbnail }}" alt="{{ $item->name }}">
                                                            </div>
                                                            <div class="d-flex flex-column product-item__info flex-grow-1 justify-content-between">
                                                                <p class="product-item__info__tag">{{ $item->sub_title ? $item->sub_title : $item->cate_name }}</p>
                                                                <h3 class="product-item__info__title m-0 flex-grow-0 {{ $disable_min_height??'min-height-class' }}">{{ $item->name }}</h3>
                                                                <ul class="product-item__info__desc m-0 flex-grow-1">
                                                                    @if($item->short_description !== null && count(explode(',', $item->short_description)) > 0)
                                                                        @foreach (explode(',', $item->short_description) as $li)
                                                                            <li>{{ $li }}</li>
                                                                        @endforeach
                                                                    @endif
                                                                </ul>
                                                                <a href="{{ route('frontend.post_detail', [
                                                                        'cateSlug' => explode('_',$key)[0],
                                                                        'cateId'=>explode('_',$key)[1],
                                                                        'postSlug' => $item->alias,
                                                                        'postId' => $item->id
                                                                        ]) }}"
                                                                   class="product-item__info__view-more">Xem chi tiết
                                                                    <div class="icon rounded-pill d-inline-flex align-items-center justify-content-center">
                                                                        @include('frontend.partials.svg.right-arrow')
                                                                    </div>
                                                                </a>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>

                                            @endforeach

                                        </div>

                                        <div class="{{ $pagination_class }} text-center swiper-pagination-product"></div>

                                    </div>
                                </div>

                            @endforeach
                        @endif
                    </div>
                @break
                @case(3)
                {{-- Tab --}}
{{--                <div class="tab-container d-none d-flex justify-content-center">--}}
{{--                    <ul class="nav" id="tabbar" role="tablist">--}}

{{--                        @if(isset($slide))--}}
{{--                            @foreach($slide as $k => $s)--}}
{{--                                <li class="nav__item">--}}
{{--                                    <a class="tab-title {{ formatUrl($k) == 'tat-ca'? 'active':'' }}" id="{{ formatUrl($k) .'_'. $tab_id}}-tab" data-bs-toggle="tab"--}}
{{--                                       href="#{{ formatUrl($k).'_'. $tab_id}}-tab-pane" role="tab" aria-controls="{{ formatUrl($k) .'_'. $tab_id }}-tab-pane" aria-selected="true">{{ $k }}</a>--}}
{{--                                </li>--}}
{{--                            @endforeach--}}
{{--                        @endif--}}
{{--                    </ul>--}}
{{--                </div>--}}

                <div class="tab-content" id="myTabContent">

                    @if(isset($slide))
                        @foreach($slide as $k => $s)
                            <div class="tab-pane fade {{ formatUrl($k) == 'tat-ca'? 'show active':'' }}"
                                 id="{{ formatUrl($k) .'_'. $tab_id}}-tab-pane" role="tabpanel"
                                 aria-labelledby="{{ formatUrl($k) .'_'. $tab_id}}-tab" tabindex="0">

                                <div class="swiper swiper-product-slider {{ $swiper_class }}">
                                    <div class="swiper-wrapper {{ count($s) < 4 ? 'justify-content-lg-center': '' }} {{ $wrapper_class??'' }}">

                                        @foreach ($s as $item)

                                            <div class="swiper-slide be-pattern radius-32">
                                                <div class="product-item d-flex flex-column justify-content-start h-100 radius-24">
                                                    <a href="{{ route('frontend.post_detail', [
                                                                'cateSlug' => explode('_',$key)[0],
                                                                'cateId'=>explode('_',$key)[1],
                                                                'postSlug' => $item->alias,
                                                                'postId' => $item->id
                                                                ]) }}">
                                                        <div class="product-item__photo">
                                                            <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid" loading="lazy" alt="{{ config('global.alt_default') }}"
                                                                 src="{{ $item->thumbnail ??  $item->thumbnail }}" alt="{{ $item->name }}">
                                                        </div>
                                                        <div class="d-flex flex-column product-item__info flex-grow-1 justify-content-between">
                                                            <p class="product-item__info__tag">{{ $item->sub_title ? $item->sub_title : $item->cate_name }}</p>
                                                            <h3 class="product-item__info__title m-0 flex-grow-0 {{ $disable_min_height??'min-height-class' }}">{{ $item->name }}</h3>
                                                            <ul class="product-item__info__desc m-0 flex-grow-1">
                                                                @if($item->short_description !== null && count(explode(',', $item->short_description)) > 0)
                                                                    @foreach (explode(',', $item->short_description) as $li)
                                                                        <li>{{ $li }}</li>
                                                                    @endforeach
                                                                @endif
                                                            </ul>
                                                            <a href="{{ route('frontend.post_detail', [
                                                                'cateSlug' => explode('_',$key)[0],
                                                                'cateId'=>explode('_',$key)[1],
                                                                'postSlug' => $item->alias,
                                                                'postId' => $item->id
                                                                ]) }}"
                                                               class="product-item__info__view-more">Xem chi tiết
                                                                <div class="icon rounded-pill d-inline-flex align-items-center justify-content-center">
                                                                    @include('frontend.partials.svg.right-arrow')
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>

                                        @endforeach

                                    </div>

                                    <div class="{{ $pagination_class }} text-center swiper-pagination-product"></div>

                                </div>
                            </div>

                        @endforeach
                    @endif
                </div>
                @break
                @case(4)
                    <div class="tab-content" id="myTabContent">

                    @if(isset($slide))
                        <div class="swiper swiper-product-slider {{ $swiper_class }}">
                            <div class="swiper-wrapper {{ count($slide) < 4 ? 'justify-content-lg-center': '' }} {{ $wrapper_class??'' }}">

                                @foreach ($slide as $item)

                                    <div class="swiper-slide be-pattern radius-32">
                                        <div class="product-item d-flex flex-column justify-content-start h-100 radius-24">
                                            <a href="{{ route('frontend.post_detail', [
                                                        'cateSlug' => $item[1]['parent_cate_slug']??$item[0]->cate_alias,
                                                        'cateId'=> $item[1]['id']??$item[0]->cate_id,
                                                        'postSlug' => $item[0]->alias,
                                                        'postId' => $item[0]->id
                                                        ]) }}">
                                                <div class="product-item__photo">
                                                    <img title="{!! config('global.title_img_default') !!}" width="auto" height="auto" class="img-fluid" loading="lazy" alt="{{ config('global.alt_default') }}"
                                                         src="{{ $item[0]->thumbnail ??  $item[0]->thumbnail }}" alt="{{ $item[0]->name }}">
                                                </div>
                                                <div class="d-flex flex-column product-item__info flex-grow-1 justify-content-between">
                                                    <p class="product-item__info__tag">{{ $item[0]->sub_title ? $item[0]->sub_title : $item[0]->cate_name }}</p>
                                                    <h3 class="product-item__info__title m-0 flex-grow-0 {{ $disable_min_height??'min-height-class' }}">{{ $item[0]->name }}</h3>
                                                    <ul class="product-item__info__desc m-0 flex-grow-1">
                                                        @if($item[0]->short_description !== null && count(explode(',', $item[0]->short_description)) > 0)
                                                            @foreach (explode(',', $item[0]->short_description) as $li)
                                                                <li>{{ $li }}</li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                    <a href="{{ route('frontend.post_detail', [
                                                        'cateSlug' => $item[1]['parent_cate_slug']??$item[0]->cate_alias,
                                                        'cateId'=> $item[1]['id']??$item[0]->cate_id,
                                                        'postSlug' => $item[0]->alias,
                                                        'postId' => $item[0]->id
                                                        ]) }}"
                                                       class="product-item__info__view-more">Xem chi tiết
                                                        <div class="icon rounded-pill d-inline-flex align-items-center justify-content-center">
                                                            @include('frontend.partials.svg.right-arrow')
                                                        </div>
                                                    </a>
                                                </div>
                                            </a>

                                        </div>
                                    </div>

                                @endforeach

                            </div>

                            <div class="{{ $pagination_class }} text-center swiper-pagination-product"></div>

                        </div>
                    @endif
                </div>
                @break

                @default

            @endswitch

        @endif

        @if($hide_view_more == false && !empty($slide) && !is_null($key))
            <div class="d-flex justify-content-center text-center view-more-btn-wrapper">
                <a href="{{ route('frontend.listing', [
                    'cateSlug' => explode('_',$key)[0],
                    'cateId'=>explode('_',$key)[1],
                    ]) }}"
                   class="dai-btn sp-bh-bo-tro rounded-pil">
                    Xem tất cả
                </a>
            </div>
        @endif
    </div>
</div>
