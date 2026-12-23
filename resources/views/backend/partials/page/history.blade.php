@extends('backend.layouts.app')

@section('title', __("$titlePrefix"))

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2> History {{$descriptionPage}}</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route("admin.$routePage.index") }}"> Back</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="card mt-5">
                <div class="card-content">
                    <div class="card-body">
                        <!-- Table with outer spacing -->
                        <div class="table-responsive">
                            <table class="table table-lg table-striped table-hover">
                                <thead class="table-info">
                                    <tr>
                                        <th scope="col">#</th>
                                        @if(!empty($history))
                                            @foreach($history  as $key => $val)
                                                @if($key > 0)
                                                    @break
                                                @endif
                                                @foreach($val as $k => $v)
                                                    @if($k  == 'id_customer')
                                                        @continue
                                                    @endif
                                                    <th scope="col">{{$k}} </th>
                                                @endforeach
                                            @endforeach
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                @php($i=1)
                                @if(!empty($history))
                                    @foreach($history  as $key => $val)
                                        @if($key == 0 && $val['type'] != "create")
                                            <?php
                                                $tmp = [];
                                                if(isset($pages->created_by)){
                                                    $user = App\Models\User::where('id', $pages->created_by)->first();
                                                    $tmp = [
                                                        'id_customer' => $pages->created_by,
                                                        'name' => $user->name,
                                                        'email' => $user->email,
                                                        'date' => date('d/m/Y H:i:s',strtotime($pages->created_at)),
                                                        'type' => 'create',
                                                    ];
                                                }
                                            ?>
                                            @if(count($tmp)> 0)
                                                <tr>
                                                    <td class="text-bold-500"> {{$i++}}</td>
                                                    @foreach($tmp  as $k => $v)
                                                        @if($k  == 'id_customer')
                                                            @continue
                                                        @endif
                                                        <td class="text-bold-500">
                                                            {{$v}}
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            @endif
                                        @endif
                                        <tr>
                                            <td class="text-bold-500"> {{$i++}}</td>
                                            @foreach($val  as $k => $v)
                                                @if($k  == 'id_customer')
                                                    @continue
                                                @endif
                                                    <td class="text-bold-500">
                                                        @if($v == 'publisher')
                                                            publish
                                                        @elseif($v == 'update')
                                                            edit
                                                        @else
                                                            {{$v}}
                                                        @endif

                                                    </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
