@php
    use Carbon\Carbon;
@endphp


@if (@isset($importCssJs) && $importCssJs)
    @push('styles')
        @vite([
            "resources/frontend/sass/page/partials/_item-news.scss"
        ])
    @endpush
@endisset

<div onclick='window.location="{{ $data['link']??'#' }}"' class="card item-news cursor-pointer">
    <div class="card-body">
        @include('frontend.components.lazay.image',[
            'class' => 'img-fluid w-100 card-img-top '.$data['class-image'] ?? '',
            'src' => $data['image']
        ])
        <p class="card-title">{{ $data['content']['title-1'] }}</p>
        <h3 class="card-title-2"><a {{ isset($data['target']) ? 'target="'.$data['target'].'"':'' }} href="{{ $data['link'] }}">{{ $data['content']['title-2'] }}</a></h3>
        @php
            $expired =  Carbon::parse($data['content']['publish_at']);
        @endphp
        <p class="publish_at">@include('frontend/partials/svg/calender')<span>{{ $expired->format('d/m/Y') }}</span></p>
    </div>
</div>

