<?php
$val = 0;
if(isset($item) && $item->$name)
    $val = $item->$name;
if(isset($value) )
    $val = (int) $value
?>

@if(isset($label))
    <strong class="col-form-label">
        {{ $label }}
    </strong>
    @if((isset($required) && $required))
    <b class="required-input">*</b>
    @endif
@endif

<select name="{{ $name }}" class="form-control {{ $class ?? '' }}" {{ (isset($required) && $required) ? 'required' : '' }}>

    <option value="{{ null }}" <?= (empty($item)) ? 'selected' : '' ?>>
        Choose a option
    </option>

    @foreach($options as $key => $value)

        <?php
            if(isset($keys_value)) {
                $active = ($keys_value == $key) ? true : false;
            } else {
                $active = ($val == $key) ? true : false;
            }

            if(!empty(old($name))) {
                $active = (old($name) == $key) ? true : false;
            }
        ?>

        <option class="{{ strpos($value, '+') !== false ? 'fw-bold text-danger':'' }}" value="{{ $key }}" <?= ($active) ? 'selected' : '' ?>>
            {{ $value }}
        </option>

    @endforeach

</select>
