<div class="row">
    <div class="col-6 col-sm-6 col-lg-3 mt-2 mt-md-0 mb-md-0 mb-2">
        <a target="_blank" href="{{$value}}">
            <div id="holder-{{$name}}"  style="margin-top:15px;height:100%;">
                @if ($value)
                    <img
                        src="{{ $value }}"
                        alt="{{ $value }}"
                        style="height:100px"/>
                @endif
            </div>
        </a>
    </div>
</div>
