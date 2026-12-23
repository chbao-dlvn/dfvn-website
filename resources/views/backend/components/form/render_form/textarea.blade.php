<strong> {{ $label }}:</strong>
<textarea placeholder=" {{ $label }}"
          class="form-control {{ $class ?? '' }}" {{ (isset($required) && $required) ? 'required' : '' }}
          name="{{ $name }}" type="text" >{{ $item->$name ??  $value ?? old($name)}}</textarea>
