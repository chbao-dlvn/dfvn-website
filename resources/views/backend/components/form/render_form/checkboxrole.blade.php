@if(isset($label))
    <strong class="col-form-label" style="color: #607080">
        {{ $label }}
    </strong>
@endif
<div class="form-check form-check-inline">
    <input class="form-check-input" type="checkbox" id="checkAll" value="0">
    <label class="form-check-label" for="checkAll"> chọn all (click 2 lần remove all)</label>
</div>
<div class="container pt-5">
    @foreach($permissions as $p => $per)
        @if(is_numeric($p))
            @if($p!==0)
                <hr>
                <div class="row my-2 text-danger">
                    NHÓM {{$per}}
                </div>
            @endif
        @else
            <div class="row">
                <h6 class="p-0 mt-2">{{$per['title']}}</h6>
            </div>
            <div class="col-12 my-2 ms-5">
                @if(isset($per['list']))
                    @foreach($per['list'] as $k => $val)
                        <?php
                        $select = false;
                        $checked = '';
                        if(isset($item))
                            foreach($item->$name as $itemActive){
                                if(!empty($itemActive) && $itemActive->id === $k){
                                    $checked = 'checked';
                                }
                            }
                        ?>

                    <div class="col-2 p-0 form-check form-check-inline">
                        <input name="{{$name}}[]" {{$checked}} class="form-check-input js-checkbox" type="checkbox" id="inlineCheckbox{{$k}}" value="{{$k}}">
                        <label class="form-check-label" for="inlineCheckbox{{$k}}">{{$val}}</label>
                    </div>
                @endforeach
                @endif
            </div>
        @endif
    @endforeach

</div>

