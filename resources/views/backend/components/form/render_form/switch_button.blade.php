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
@endif
<div class="theme-toggle d-flex gap-2  align-items-center mt-2">
    <div class="form-check form-switch fs-6">
        <input value="{{ \App\Enums\EnumCommon::STATUS_ACTIVE }}" {{ ($val === \App\Enums\EnumCommon::STATUS_ACTIVE || old('status')  ==  \App\Enums\EnumCommon::STATUS_ACTIVE) ? 'checked' : ''}}
            name="{{ $name }}" class="form-check-input me-0 form-check-custom" type="checkbox" >
        <label class="form-check-label" ></label>
    </div>
</div>

<style>
    .form-check-custom{
        width: 4em !important;
        height: 2.2em !important;
    }
</style>
