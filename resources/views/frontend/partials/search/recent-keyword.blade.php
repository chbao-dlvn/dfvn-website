<div class="recent-keyword">
    <p class="recent-keyword__title m-0">Tìm kiếm của bạn gần đây</p>
    <ul class="recent-keyword__list p-0">
        @foreach(getSearchSession(request()) as $val)
            <li><a href="{{
                            route('frontend.search', [
                                                'key' => $val,
                                                'type'=> $type,
                                            ])
                        }}">{{$val}}</a></li>
        @endforeach
</div>
