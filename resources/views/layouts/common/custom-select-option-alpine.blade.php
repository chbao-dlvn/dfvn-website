<div class="select-wrapper {{$name??''}}">
    @php
        $temp = array_slice($data, 0, 1);
        $first = array_shift($temp);

        $defaultV = $default ?? null;
        $check = ($name === 'gender' && isset($_COOKIE['genderL']) ) ? true: false;
        $val = '';
        if (isset($_COOKIE['genderL'])){
            $val = (string)$_COOKIE['genderL'] === '0' ? 'Nữ': 'Nam';
        }

    @endphp
    <div class="select {{ $check ? 'click-cus': '' }}">
        @if(isset($label))
            <label class="label">{{ $label?? '' }}</label>
        @endif
        <div class="select__trigger">
            @if(isset($filter))
                <div class="icon-filter">
                    @include('frontend.partials.svg.filter')
                </div>
            @endif
            <div class="swap-span">
                <span class="{{ $check ? 'yes':'' }} first">{{ $check ? ($val ?? $label ?? $first ?? '') : ( $label ?? $first ?? '') }}</span>
            </div>
            <div class="arrow">
                @if(isset($arrow) && $arrow)
                    @include('frontend.partials.svg.chevron-down-14')
                @else
                    @include('frontend.partials.svg.arrow-down')
                @endif
            </div>
        </div>
        <div class="custom-options" x-model="{{ $name??'' }}">
            <span x-on:click="{{ $name??'' }}=''" class="custom-option selected label">{{ $label??'' }}</span>
            @foreach($data as $key => $value)
                <span x-on:click="{{ $name??'' }}='{{ $key }}'" class="custom-option {{ $key === $defaultV ? 'selected': '' }}" data-value="{{ $key }}">{{ $value }}</span>
            @endforeach
        </div>
    </div>
    <select class="sl-{{  $name??'' }}" style="position: absolute;width: 1px;height: 1px;border: 0;background: transparent; " x-model="{{ $name??'' }}" name="{{ $name??'' }}" >
        @if(isset($label))
            <option value="" >{{ $label }}</option>
        @endif
        @php
            $i = 0;
        @endphp
        @foreach($data as $key => $value)
            <option {{ (($i === 0 && !isset($label)) || $key === $defaultV) ? 'selected':'' }} value="{{ $key }}" >{{ $value }}</option>
            @php
                $i++;
            @endphp
        @endforeach
    </select>
</div>
