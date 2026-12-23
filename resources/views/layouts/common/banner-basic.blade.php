@push('styles')
    @vite([
    "resources/frontend/sass/page/partials/_one-banner.scss"
    ])
@endpush

<div class="one-banner position-relative {{ $page_class??'' }} banner-simple" style="background-image: url('{{ $image['image-bg']??'' }}')">
    <?php $classImg = $image['class'] ?? ''?>
    <picture class="d-flex flex-row justify-content-end align-items-end">
        @if(isset($image['src-mobile']))
            <source media="(min-width: 425px)" srcset="{{ $image['src']??'' }}" />
        @endif
{{--        <img class="img-fluid {{ $classImg }} {{  $page_class??'' }}" src="{{ $image['src-mobile'] ?? $image['src'] }}" alt="{{ $image['alt'] ?? $image['src'] }}">--}}
    </picture>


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
                <div class="col-lg-12 text-center">
                    <h1 class="title">{!!  $content['title-2']??'' !!}</h1>
                </div>
            </div>
        </div>
    </div>
</div>

