<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="card mt-5">
            <div class="card-content">
                <div class="card-body">

                    <!-- Table with outer spacing -->
                    <div class="table-responsive">
                        <table class="table table-lg">
                            <tbody>
                            @foreach($data->toArray()  as $key => $val)
                                <tr>
                                    <td class="text-bold-500"> {{$key}}</td>
                                    @if($key === 'image' || strpos($key,'thumbnail') !== false || strpos($key,'-image') !== false)
                                        <td>
                                            <a href="javascript:void(0)" data-src="{{$val}}" data-bs-toggle="modal" data-bs-target="#singleModal">
                                                <img src="{{$val}}" style="height:100px">
                                            </a>
                                        </td>
                                    @elseif($key === 'detail')
                                        <td>
                                            @include('backend.components.form.view-muti-lang', ['val' => $val])
                                        </td>

                                    @elseif($key === 'status')
                                        <td>
                                            {{config('global.common_status')[$val]}}
                                        </td>

                                    @elseif($key === 'dang_la')
                                        <td>
                                            {{config('global.iam')[$val]?? '--'}}
                                        </td>

                                    @elseif($key === 'seen')
                                        <td>
                                            {{config('global.status_seen')[$val]}}
                                        </td>

                                    @elseif($key === 'address')
                                        <td>
                                            {{ $val ? getProvinceById($val, getCurrentLangId()): '--' }}
                                        </td>

                                    @elseif($key === 'province')
                                        <td>
                                            {{ $val ? getProvinceById($val, getCurrentLangId()): '--' }}
                                        </td>

                                    @elseif($key === 'district')
                                        <td>
                                            {{ $val ? getProvinceById($val, getCurrentLangId()): '--' }}
                                        </td>

                                    @elseif($key === 'gender')
                                        <td>
                                            {{config('global.gender')[$val]}}
                                        </td>

                                    @elseif($key === 'created_by' || $key === 'updated_by')
                                        <td>
                                            {{ $val ? \Illuminate\Support\Facades\DB::table('users')->where('id','=', $val)->first()->name : '--' }}
                                        </td>

                                    @elseif($key === 'permissions')
                                        <td>
                                            @foreach($val as $k => $p)
                                                <label class="badge {{ ($k % 2) == 0 ? 'bg-secondary':'bg-success' }} me-2 ">{{ $p['name'] }}</label>
                                            @endforeach
                                        </td>
                                    @elseif($key === 'link_pdf')
                                        <td>
                                            {{ env('APP_URL'). $val}}
                                        </td>
                                    @elseif($key === 'field_image_uri')
                                    <td>
                                        <a target="_blank" href="{{ json_decode($val, true)[0] ?? '' }}"><span>{{ json_decode($val, true)[0] ?? '' }}</span></a>
                                    </td>
                                    @else
                                        <td> {!! $val !!}</td>
                                    @endif
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
