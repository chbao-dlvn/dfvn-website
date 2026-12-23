{{-- Khỏe tài chính vững tinh thần --}}
@if(isset($listNews['data']['hotNews']) && !empty($listNews['data']['hotNews']))
    <div class="col-md-5 c-1">
        @if(isset($listNews['data']['hotNews'][0]))
            @include('layouts/common/item-news-ajax', ['data' => [
                'image' => $listNews['data']['hotNews'][0]['physicalImgUrl'],
                'class-image' => '',
                'content' => [
                    'title-1' => $listNews['data']['hotNews'][0]['newsCategory'],
                    'title-2' => $listNews['data']['hotNews'][0]['title'],
                    'publish_at' => date('d/m/Y', str_replace('000','',$listNews['data']['hotNews'][0]['postedDate']))
                ],
                'link' => 'https://kh.daiichilife.com.vn'. $listNews['data']['hotNews'][0]['articlePathName'],
                'target' => '_blank'
            ],'importCssJs' => true])
        @endif
    </div>
    <div class="col-md-7 c-2">
        @if(isset($listNews['data']['hotNews']) && count($listNews['data']['hotNews']) > 1)
            @foreach($listNews['data']['hotNews'] as $k => $value)
                @if($k > 0)
                    @include('layouts/common/item-news-horizontal-ajax',['data' => [
                        'image' => $value['physicalImgUrl'],
                        'class-image' => '',
                        'content' => [
                            'title-1' => $value['newsCategory'],
                            'title-2' => $value['title'],
                            'publish_at' => date('d/m/Y', str_replace('000','',$value['postedDate']))
                        ],
                        'link' => 'https://kh.daiichilife.com.vn'. $value['articlePathName'],
                        'target' => '_blank'
                    ],'importCssJs' => $k == 1 ? true : false])
                @endif
            @endforeach
        @endif

    </div>
    <div class="col-lg-3 text-center align-self-center d-block d-lg-none">
        <a target="_blank" rel="nofollow" href="https://kh.daiichilife.com.vn/song-vui-khoe" class="dai-btn product-overview">Xem tất cả</a>
    </div>
@endif

