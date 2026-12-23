<p>
    <a class="btn btn-primary" data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
        Lọc
    </a>
</p>
<div class="collapse {{  !empty(request()->session()->get('filter')) && request()->session()->get('filter') != 'null'  ? 'show' : '' }}" id="collapseExample">
    <form id="formFilter">
        <div class="card">
            <table border="0">
                    <tbody>
                        @foreach ($filter as $c)
                        <tr>
                            <td style="width: 200px">{{$c['label']}}:</td>
                            <td>
                                @if ($c['type'] == 'number')
                                    <input data-type="{{$c['type']}}" class="form-control" type="number" id="{{$c['name']}}" name="{{$c['name']}}">
                                @elseif ($c['type'] == 'radio')
                                    <div class="row">
                                        <div class="col-sm-1">
                                            <div class="input-group mb-3">
                                                <div class="form-check">
                                                    <input {{isset($c['value']) &&  $c['value'] == 1 ? 'checked' : ''}} name="{{$c['name']}}" data-type="{{$c['type']}}" class="form-check-input {{$c['name']}}" type="radio" value="1"  id="{{$c['name']}}1">
                                                    <label class="form-check-label" for="{{$c['name']}}1">
                                                        On
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-1">
                                            <div class="input-group mb-3">
                                                <div class="form-check">
                                                    <input {{isset($c['value'] ) &&  $c['value'] == 0 ? 'checked' : ''}}  name="{{$c['name']}}" data-type="{{$c['type']}}" class="form-check-input {{$c['name']}}" type="radio" value="0"  id="{{$c['name']}}2">
                                                    <label class="form-check-label" for="{{$c['name']}}2">
                                                        Off
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($c['type'] == 'date')
                                    <div class="row mt-4">
                                        <div class="col-sm-3">
                                            <div class="input-group mb-3">
                                                <label class="form-check-label me-2 pt-2" for="{{$c['name']}}1">
                                                    Bắt đầu
                                                </label>
                                                <input value="{{isset($c['value'] ) &&  is_array($c['value']) ? $c['value'][0]['start'] : ''}}" data-type="{{$c['type']}}"  class="form-control {{$c['name']}}" type="datetime-local" id="{{$c['name']}}1" name="{{$c['name']}}1">
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="input-group mb-2">
                                                <label class="form-check-label me-2 pt-2" for="{{$c['name']}}2">
                                                    Kết thúc
                                                </label>
                                                <input value="{{isset($c['value'] ) &&  is_array($c['value']) ? $c['value'][0]['end'] : ''}}" data-type="{{$c['type']}}"  class="form-control {{$c['name']}}" type="datetime-local" id="{{$c['name']}}2" name="{{$c['name']}}2">
                                           </div>
                                        </div>
                                    </div>
                                @elseif ($c['type'] == 'select')
                                    <select  data-type="{{$c['type']}}" id="{{$c['name']}}" class="choices form-select {{$c['name']}} {{$c['class'] ?? '' }}" {{$c['multiple'] ?? ''}} ">

                                       <option value=""> == Select ==</option>
                                        @if(isset($c['data']) and count($c['data']) > 0)
                                            @foreach ($c['data'] as $key => $s)
                                                @if(is_array($s))
                                                    <optgroup label="{{$key}}">
                                                        @foreach ($s as $k => $t)
                                                            <option <?php if(isset($c['value'] ) && is_array($c['value']) && in_array($k, $c['value'])) echo 'selected="selected"'; elseif(isset($c['value'] ) && $c['value'] == $k) echo 'selected="selected"' ;?> value="{{$k}}">{{$t}}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @else
                                                    <option <?php if(is_array(isset($c['value'] ) && $c['value']) && in_array($key, $c['value'])) echo 'selected="selected"'; elseif(isset($c['value'] ) && $c['value'] == $key) echo 'selected="selected"'; ?> value="{{$key}}">{{$s}}</option>
                                                @endif
                                            @endforeach
                                        @endif



                                    </select>
                                @elseif ($c['type'] == 'text')
                                    <input data-type="{{$c['type']}}" class="form-control {{$c['name']}}" type="text" id="{{$c['name']}}" name="{{$c['name']}}">
                                @endif
                            </td>
                        </tr>
                        @endforeach
                </tbody>
            </table>
            <div class="col-12 mt-2">
                <a href="javascript:void(0)" class="filter-js btn btn-primary col-1 float-end">Submit</a>
                <input class="filter-clear-js btn btn-info col-1 float-end me-1" type="reset" value="Reset">
            </div>
        </div>
    </form>
</div>
