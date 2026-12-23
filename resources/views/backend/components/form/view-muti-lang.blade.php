<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
    @foreach($val as $k => $v)
        <li class="nav-item" role="presentation">
            <button class="nav-link {{$k === 0 ? 'active':''}}" id="pills-{{$v['language_id']}}-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-{{$v['language_id']}}"
                    type="button" role="tab" aria-controls="pills-{{$v['language_id']}}" aria-selected="true">
                {{ \Illuminate\Support\Facades\DB::table('language')->where('id','=', $v['language_id'])->first()->name }}
            </button>
        </li>
    @endforeach
</ul>
<div class="tab-content" id="pills-tabContent">
    @foreach($val as $k => $v)
        <div class="tab-pane fade show {{$k === 0 ? 'active':''}}" id="pills-{{$v['language_id']}}" role="tabpanel"
             aria-labelledby="pills-{{$v['language_id']}}-tab">
            <table class="table table-lg">
                <tbody>
                @foreach($v as $i => $j)
                    <tr class="{{ (strpos($i,'_id') !== false || $i === 'id' ) ? 'd-none': ''}}">
                        <td class="text-bold-500"> {{$i}}</td>

                        @if($i === 'image' || strpos($i,'thumbnail') !== false || strpos($i,'-image') !== false)
                            <td><img src="{!! $j !!}" height="50px" alt="{!! $j !!}"></td>
                        @elseif($i === 'data_layout')
                            <?php $data = json_decode($j, true) ?>
                                <td>
                                    <table class="table table-lg">
                                        <tbody>
                                            @if(is_array($data))
                                                @foreach($data  as $k => $v)
                                                    <tr class="{{ (strpos($k,'_id') !== false || $k === 'id' ) ? 'd-none': ''}}">
                                                        <td class="text-bold-500 bg-info"> {{$k}}</td>
                                                        @if($k === 'image' || strpos($k,'_image') || strpos($k,'thumbnail') !== false || strpos($k,'-image') !== false)
                                                            <td><img src="{!! $v !!}" height="50px" alt="{!! $v !!}"></td>
                                                        @else
                                                            <td> {!! $v !!}</td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </td>
                        @else
                            <td> {!! $j !!}</td>
                        @endif
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
</div>
