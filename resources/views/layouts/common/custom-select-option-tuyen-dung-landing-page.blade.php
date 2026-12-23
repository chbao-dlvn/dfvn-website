<div class="select-wrapper">
    @php
        $temp = array_slice($data, 0, 1);
        $first = array_shift($temp);
    @endphp
    <div class="select selected-tuyen-dung">
        <div class="select__trigger">
            @if(isset($filter))
                <div class="icon-filter">
                    @include('frontend.partials.svg.filter')
                </div>
            @endif
            <div class="swap-span"><span>{{ $label?? $first }}</span></div>
            <div class="arrow">
                @if(isset($arrow) && $arrow)
                    @include('frontend.partials.svg.chevron-down-14')
                @else
                    @include('frontend.partials.svg.arrow-down')
                @endif
            </div>
        </div>
        <div class="custom-options for-tuyen-dung">
            <span class="custom-option selected label">{{ $label??'' }}</span>
            @foreach($data as $key => $value)
                <a href="{{route('frontend.tuyendung_listing_landing_page', [  'page' => $page,  $otherName => $otherValue , $name => $key , 'id'=> $idActive ,'tuyendung_listing_landing_page' => \Illuminate\Support\Facades\Lang::get('routes.tuyendung_listing_landing_page')])}}">
                    <span class="custom-option" data-value="{{ $key }}">{{ $value }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>
