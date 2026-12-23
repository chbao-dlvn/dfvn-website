
<div class="section-take">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <p class="title-section"> {!! isset($desc) ? getSettingEdit($desc) : 'description' !!}</p>
                <h2 class="h-section">{!! isset($title) ? getSettingEdit($title) : 'Title' !!}</h2>
            </div>
            <div class="col-lg-3 text-end align-self-center  d-none d-lg-block">
                <a href="/hoat-dong-cong-dong-16" class="dai-btn">Xem tất cả</a>
            </div>
        </div>

        <div class="row r-2">
            @if(count($data) > 0)
            <div class="col-md-5 c-1">
                @include('layouts/common/item-news', ['data' => [
                    'image' => $data[0]->image??'',
                    'class-image' => '',
                    'content' => [
                        'title-1' => $data[0]->cate_name??'',
                        'title-2' => $data[0]->name??'',
                        'publish_at' => date('d/m/Y', strtotime($data[0]->published_at??''))
                    ],
                    'link' => route('frontend.post_detail', [
                        'cateSlug' => $data[0]->cate_alias,
                        'cateId'=> $data[0]->cate_id,
                        'postSlug' => $data[0]->alias,
                        'postId' => $data[0]->id
                        ])
            ],'importCssJs' => true])
            </div>
            <div class="col-md-7 c-2">
                @if(count($data) > 1)
                    @for($i = 1; $i <= 4; $i++)
                        @if(isset($data[$i]))
                            @include('layouts/common/item-news-horizontal',['data' => [
                            'image' => $data[$i]->image??'',
                            'class-image' => '',
                            'content' => [
                                'title-1' => $data[$i]->cate_name??'',
                                'title-2' => $data[$i]->name??'',
                                'publish_at' => date('d/m/Y', strtotime($data[$i]->published_at??''))
                            ],
                            'link' => route('frontend.post_detail', [
                                'cateSlug' => $data[$i]->cate_alias,
                                'cateId'=> $data[$i]->cate_id,
                                'postSlug' => $data[$i]->alias,
                                'postId' => $data[$i]->id
                                ])
                        ],'importCssJs' => $i == 1 ? true : false])
                        @endif
                    @endfor
                @endif

            </div>
            @endif
            <div class="col-lg-3 text-center align-self-center d-block d-lg-none">
                <a href="/hoat-dong-cong-dong-16" class="dai-btn">Xem tất cả</a>
            </div>
        </div>
    </div>
</div>
