@if(isset($label))
    <strong class="col-form-label">
        {{ $label }}
    </strong>
@endif
<select name="{{ $name . '[]' }}" class="choices form-select multiple-remove" {{!isset($multiple) ? 'multiple="multiple"' : ''}}  {{ (isset($required) && $required) ? 'required' : '' }}>

        @if(count($options) > 0)
            @foreach($options as $key => $option)

                @if(is_array($option))
                    <optgroup label="{{$key}}">
                        @foreach($option as $k => $op)
                            <?php
                            $name = str_replace('_id', '', $name);
                            ?>

                            @if(!empty($item) && !empty($item->$name)  && count($item->$name) > 0)

                                <?php
                                $select = false;
                                foreach($item->$name as $itemActive){
                                    if(!empty($itemActive) && $itemActive->id === $k){
                                        $select = true;
                                    }
                                }
                                ?>

                                <option value="{{ $k }}" {{ $select ? 'selected' : '' }}>
                                    {{ $op }}
                                </option>

                            @else

                                <?php
                                $select = false;
                                if(!empty(old($name)) && in_array($k, old($name))){
                                    $select = true;

                                }
                                ?>

                                <option value="{{ $k }}" {{ $select ? 'selected' : '' }}>
                                    {{ $op }}
                                </option>

                            @endif
                        @endforeach
                    </optgroup>
                @else
                    <?php
                    $name = str_replace('_id', '', $name);
                    ?>

                    @if(!empty($item) && !empty($item->$name)  && count($item->$name) > 0)

                        <?php
                        $select = false;
                        foreach($item->$name as $itemActive){
                            if(!empty($itemActive) && $itemActive->id === $key){
                                $select = true;
                            }
                        }
                        ?>

                        <option value="{{ $key }}" {{ $select ? 'selected' : '' }}>
                            {{ $option }}
                        </option>

                    @else

                        <?php
                        $select = false;
                        if(!empty(old($name)) && in_array($key, old($name))){
                            $select = true;

                        }
                        ?>

                        <option value="{{ $key }}" {{ $select ? 'selected' : '' }}>
                            {{ $option }}
                        </option>

                    @endif
                @endif

            @endforeach
        @endif

</select>
