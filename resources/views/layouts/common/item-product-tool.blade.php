@if (@isset($importCssJs) && $importCssJs)
    @push('styles')
        @vite([
            "resources/frontend/sass/page/partials/_item-product.scss"
        ])
    @endpush
@endisset


<a href="{{ $data['link'] }}" class="card cursor-pointer item-product border-0 {{ isset($is_quy)?'box-quy':'' }}">
    <img title="Daiichi Life Việt Nam" width="auto" height="auto"  loading="lazy" alt="{{ $data['content']['title-2'] }}"
         class="img-fluid card-img-top {{ $data['class-image'] ?? '' }}"
         src="{{ $data['image'] }}"/>

    <div class="card-body">
        @if(!isset($is_quy))
            <p class="card-title">{{ $data['content']['title-1'] }}</p>
        @endif
        <h3 class="card-title-2">{{ $data['content']['title-2'] }}</h3>
        @if(isset($data['content']['desc']))
            @if(!isset($is_quy))
                <ul>
                    @foreach($data['content']['desc'] as $desc)
                        <li>{{ $desc }}</li>
                    @endforeach
                </ul>
            @else
                <p class="desc">{!! $data['content']['desc'] !!}</p>
            @endif
        @endif
        <div class="card-footer border-0 bg-transparent p-0">
            <span class="btn-link">Xem chi tiết
                @include('frontend/partials/svg/circle-arrow')
            </span>
        </div>
    </div>
</a>

