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
    <div class="item-tuyen-dung">
        <a class="w-100" href="{{route('frontend.tuyendung_detail', [
                        'slug' => $v['alias'],
                        'id' => $v['id'],
                        'tuyendung_listing' => Lang::get('routes.tuyendung_listing')
                    ])}}">
            <p class="note">{{$v['options_name']}}</p>
            <p class="title">{{$v['name']}}</p>
            <div class="swap-location-date">
                @php
                    $expired =  Carbon::parse($v['expired_at']);
                @endphp

                <p class="note d-flex align-items-center">
                    @include('frontend/partials/svg/calender')
                    <span>{{ $expired->format('d/m/Y') }}</span>
                </p>
                @if(isset($v['optionDiadiem']))
                    <p class="note d-flex align-items-center">@include('frontend/partials/svg/location')
                        <span>{{$v['optionDiadiem']['name']}}</span>
                    </p>
                @endif
            </div>
            <div class="btn-link my-3">Xem chi tiết
                @include('frontend/partials/svg/circle-arrow')
            </div>
        </a>
    </div>
@endif
