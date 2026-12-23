@if (@isset($importCssJs) && $importCssJs)
    @push('styles')
        @vite([
            "resources/frontend/sass/page/partials/_item-news-horizontal.scss"
        ])
    @endpush
@endisset
<div onclick='window.location="{{ $data['link']??'#' }}"' class="d-md-flex align-items-center item-news-horizontal cursor-pointer {{ $data['class-item'] ?? '' }}">
    <div class="flex-shrink-0">
        @include('frontend.components.lazay.image',[
        'class' => 'img-fluid card-img-top '.$data['class-image'] ?? '',
        'src' => $data['image']
    ])
    </div>
    <div class="flex-grow-1 ms-md-2 ms-lg-3">
        <p class="card-title">{{ $data['content']['title-1'] }}</p>
        <h3 class="card-title-2 mb-0"><a {{ isset($data['target']) ? 'target="'.$data['target'].'"':'' }} href="{{ $data['link'] }}">{{ $data['content']['title-2'] }}</a></h3>
        <p class="publish_at">
            @include('frontend/partials/svg/calender')
            {{ $data['content']['publish_at'] }}
        </p>
    </div>
</div>

