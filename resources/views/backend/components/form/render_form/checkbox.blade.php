@if(isset($label))
    <strong class="col-form-label" style="color: #607080">
        {{ $label }}
    </strong>
@endif
<div class="form-check form-check-inline">
    <input class="form-check-input" type="checkbox" id="checkAll" value="0">
    <label class="form-check-label" for="checkAll"> chọn all (click 2 lần remove all)</label>
</div>
<div class="container">
    @foreach($permissions as $p => $per)
        <div class="row">
                @foreach($per as $k => $val)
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

                        <div class="col-2 form-check form-check-inline">
                            <input name="{{$name}}[]" {{$checked}} class="form-check-input js-checkbox" type="checkbox" id="inlineCheckbox{{$k}}" value="{{$k}}">
                            <label class="form-check-label" for="inlineCheckbox{{$k}}">{{$val}}</label>
                        </div>
                @endforeach
        </div>
    @endforeach

</div>

