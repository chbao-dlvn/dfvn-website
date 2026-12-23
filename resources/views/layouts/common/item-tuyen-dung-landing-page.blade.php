@php
    use Carbon\Carbon;
@endphp

@if (@isset($importCssJs) && $importCssJs)
    @push('styles')
        @vite([
        "resources/frontend/sass/page/partials/_item-tuyen-dung.scss"
        ])
    @endpush
@endif

@if(isset($v))
    <a class="w-100" href="{{route('frontend.tuyendung_detail_landing_page', [
                        'slug' => $v['alias'],
                        'id' => $v['id'],
                        'tuyendung_listing_landing_page' => Lang::get('routes.tuyendung_listing_landing_page')
                    ])}}" class="btn-link">
        <div class="item-tuyen-dung">
            <p class="note">{{$v['options_name']}}</p>
            <p class="title">{{$v['name']}}</p>
            <div class="swap-location-date">
                @php
                    $expired =  Carbon::parse($v['expired_at']);
                @endphp

                <p class="note">@include('frontend/partials/svg/calender'){{ $expired->format('d/m/Y')  }}</p>
                @if(isset($v['optionDiadiem']))
                    <p class="note">@include('frontend/partials/svg/location'){{$v['optionDiadiem']['name']}}</p>
                @endif
            </div>
            <div class="btn-link card-footer border-0 bg-transparent p-0">
               Xem chi tiết
                    @include('frontend/partials/svg/circle-arrow')
            </div>
        </div>
    </a>
@endif
