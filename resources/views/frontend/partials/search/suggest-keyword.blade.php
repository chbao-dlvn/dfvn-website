<div class="suggest-keyword">
    <p class="suggest-keyword__title m-0">Từ khoá gợi ý:</p>

    <div class="suggest-keyword__grid">
        @foreach($recommend as $val)

                <a href="{{ route('frontend.search', [
                                                                'key' => $val,
                                                                'type'=> $type,
                                                            ])
                                        }}">
                    <div class="suggest-keyword__grid__item {{ trim($keywordOrgin) == trim($val) ? "suggest-keyword__grid__item__active" : '' }}">
                        {{$val}}
                    </div>
                </a>
        @endforeach
    </div>

</div>
