<div class="search-result__results__item">
    <a href="{{$v['data']['link']}}">
        <div class="d-flex flex-row justify-content-between align-items-start align-items-lg-center">
            <div class="w-75">
                <p class="search-result__results__item__tag">{{ $v['data']['cate'] }}</p>
                <p class="search-result__results__item__title">{{$v['data']['name']}}</p>
                <p class="search-result__results__item__desc m-0">{!! $v['data']['description'] !!}</p>
            </div>
            @if($v['data']['catetype'] !== 3)
                <div style="background-image: url('{{ url($v['data']['img']) }}')" class="search-result__results__item__img d-flex align-items-start align-items-md-center  px-0 px-lg-3">
                </div>
            @endif
        </div>
    </a>
</div>
