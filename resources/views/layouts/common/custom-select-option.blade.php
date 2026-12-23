<div class="select-wrapper {{$name??''}}">
    @php
        $temp = array_slice($data, 0, 1);
        $first = array_shift($temp);
    @endphp
    <div class="select">
        <div class="select__trigger">
            @if(isset($filter))
                <div class="icon-filter">
                    @include('frontend.partials.svg.filter')
                </div>
            @endif
            <div class="swap-span"><span>{{ $label?? $first }}</span></div>
            <div class="arrow">
                @if(isset($arrow) && $arrow)
                    @include('frontend.partials.svg.chevron-down-14')
                @else
                    @include('frontend.partials.svg.arrow-down')
                @endif
            </div>
        </div>
        <div class="custom-options">
            <span class="custom-option selected label">{{ $label??'' }}</span>
            @foreach($data as $key => $value)
                <span class="custom-option" data-value="{{ $key }}">{{ $value }}</span>
            @endforeach
        </div>
    </div>
    <select class="sl-{{  $name??'' }}" style="width: 1px;height: 1px;border: 0;background: none; " name="{{ $name??'' }}" >
        @if(isset($label))
            <option value="" >{{ $label }}</option>
        @endif
        @php
            $i = 0;
        @endphp
        @foreach($data as $key => $value)
            <option {{ ($i === 0 && !isset($label)) ? 'selected':'' }} value="{{ $key }}" >{{ $value }}</option>
            @php
                $i++;
            @endphp
        @endforeach
    </select>
</div>
