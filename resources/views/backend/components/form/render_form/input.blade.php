@if(isset($label))
    <strong class="col-form-label" style="color: #607080">
        {{ $label }}
    </strong>
    @if(isset($required) && $required)
    <b class="required-input">*</b>
    @endif
@endif

<?php if(isset($item) && isset($type) && $type === 'password')   $item->$name = '*********'  ?>
<input type="{{ isset($type) && !is_array($type) ? $type : 'text' }}" name="{{ $name }}" class="form-control {{ $class ?? '' }}" placeholder="{{ __($label) }}"
       value="{{ old($name) ?? $item->$name ?? $value ?? '' }}" {{ (isset($required) && $required) ? 'required' : '' }} />
