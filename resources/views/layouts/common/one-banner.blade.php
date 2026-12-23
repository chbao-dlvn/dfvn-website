@push('styles')
    @vite([
        "resources/frontend/sass/page/partials/_one-banner.scss"
    ])
@endpush

<div {!! isset($content['external_link_1']) ? "onclick='window.open(".$content['external_link_1'].",  '_blank')'":"" !!} class="one-banner {{ isset($content['external_link_1'])?'cursor-pointer':'' }} position-relative {{ $page_class??'' }}" style="background-image: url('{{ $image['image-bg']??'' }}')">
    <?php $classImg = $image['class'] ?? ''?>
    <div class="{{ $img_container_class??'' }}">
        <picture class="d-flex flex-row justify-content-end align-items-end">
            @if(isset($image['src-mobile']))
                <source media="(min-width: 425px)" srcset="{{ $image['src']??'' }}" />
            @endif
            <img title="{{ config('global.title_img_default') }}" width="auto" height="auto" class="img-fluid {{ $classImg }} {{  $page_class??'' }}" src="{{ $image['src-mobile'] ?? ($image['src']??'') }}" alt="{{ $image['alt'] ?? ($image['src'] ??'') }}">
        </picture>
    </div>

    <div class="content">
        @if(isset($breadcrumb) && count($breadcrumb) > 0)
            <ul class="breadcrumb align-items-center d-none d-lg-flex">
                @foreach($breadcrumb as $k => $item)
                    <li class="breadcrumb-item d-flex {{ $item['disable'] ? 'active':'' }}">
                        @if ($k === 0)
                            @include('frontend/partials/svg/circle-arrow-left')
                        @endif

                        @if ($item['disable'])
                            {{ $item['title'] }}
                            @if ($k <= count($breadcrumb)-2)
                                /
                            @endif
                        @else
                            <a href="{{ isset($item['params']) ? route($item['name-route'], $item['params']) : route($item['name-route']) }}">
                                {{ $item['title'] }}
                                @if ($k < count($breadcrumb))
                                    /
                                @endif
                            </a>
                        @endif

                    </li>
                @endforeach
            </ul>
        @endif
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    @if(isset($content['title-1']))
                        <p class="title-1">{{ $content['title-1'] }}</p>
                    @endif

                    @if(isset($content['title-2']))
                        @if(isset($h1) && $h1 )
                            <h1 class="title-2 {{ $title_class??'' }}">{!! $content['title-2'] !!}</h1>
                        @else
                            <p class="title-2 {{ $title_class??'' }}">{!! $content['title-2'] !!}</p>
                        @endif
                    @endif

                    @if(isset($content['desc']))
                        <p class="desc {{ $desc_class??'' }}">{!! $content['desc'] !!}</p>
                    @endif

                    @if(isset($link))
                        <a target="_blank" rel='canonical' href="{{ $link }}">
                            @include('frontend/partials/svg/long-arrow-right')
                        </a>
                    @endif

                    @if(isset($content['external_link_1_title']) && !empty($content['external_link_1_title']))
                        <a target="_blank" rel='canonical' href="{{ $content['external_link_1'] }}" class="external-link">
                            <span>{{ $content['external_link_1_title']  }}</span>
                            @include('frontend/partials/svg/'. (isset($content['external_link_icon'])? $content['external_link_icon'] :'tray-arrow-down'))
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>

