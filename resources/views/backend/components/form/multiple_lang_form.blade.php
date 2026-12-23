<input type="hidden" class="idRoute" value="{{$item->id ?? ''}}">
<input type="hidden" class="routePage" value="{{$routePage}}">
<div class="form-group row mt-3">
    <div class="divider divider-left">
        <div class="divider-text font-bold">NHIỀU NGÔN NGỮ</div>
    </div>
    <input type="hidden" class="route-js" value="{{ env('APP_ADMIN', 'control')}}">
    <ul class="nav nav-pills mb-3 px-3" id="pills-tab" role="tablist">
        @foreach($language as $k => $v)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{$k === 0 ? 'active':''}}" id="pills-{{$v->code}}-tab"
                        data-bs-toggle="pill" data-bs-target="#pills-{{$v->code}}"
                        type="button" role="tab" aria-controls="pills-{{$v->code}}" aria-selected="true">
                    {{ $v->name }}
                </button>
            </li>
        @endforeach
    </ul>
    <div class="tab-content" id="pills-tabContent">
        @foreach($language as $k => $v)

            <div class="tab-pane fade show {{$k === 0 ? 'active':''}}" id="pills-{{$v->code}}" role="tabpanel"
                 aria-labelledby="pills-{{$v->code}}-tab">
                @if(isset($options) && count($options) > 0)

                    @foreach($options as $key => $option)

                        <?php if(isset($item) && "setting-".$item->type == $option['name']) {
                            $itemDetail[$v->code][$option["name"]] =  $itemDetail[$v->code]['name'];
                            $option['classDiv'] = str_replace('d-none', '', $option['classDiv']);
                        } ?>

                        <?php
                            if (isset($item) && $item->type == 5){

                                $arr = json_decode($itemDetail[$v->code]['name'], true);

                                if("setting-".$item->type.'-link' == $option['name']) {

                                    $itemDetail[$v->code][$option["name"]] =  isset($arr['urlVideo']) ? $arr['urlVideo']:'';
                                    $option['classDiv'] = str_replace('d-none', '', $option['classDiv']);
                                }
                                if("setting-".$item->type.'-thumb' == $option['name']) {
                                    $itemDetail[$v->code][$option["name"]] =  isset($arr['thumb']) ? $arr['thumb']:'';
                                    $option['classDiv'] = str_replace('d-none', '', $option['classDiv']);
                                }
                                if("setting-".$item->type.'-note' == $option['name']) {
                                    $itemDetail[$v->code][$option["name"]] =  isset($arr['note']) ? $arr['note']:'';
                                    $option['classDiv'] = str_replace('d-none', '', $option['classDiv']);
                                }
                            }
                        ?>

                        <div class="{{ ($key+1 < count($options)) ? 'mb-3' : '' }} {{ $option['classDiv'] ?? '' }}">

                            <strong class="col-form-label font-weight-bold">
                                {{ $option['label'] }}
                            </strong>
                            @if((isset($option['required']) && $option['required']))
                            <b class="required-input">*</b>
                            @endif

                            @switch($option['type'])

                                @case('input')
                                    <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}"
                                           class="form-control"
                                           placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                           value="{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                        {{ (isset($required) && $required) || (isset($option['required']) && $option['required']) ? 'required' : '' }} />
                                    @break

                                @case('input_image')
                                    <div class="input-group">
                                        <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}"
                                               class="form-control" id="imageJs-{{ $option['name'] }}_lang_{{ $v->code }}"
                                               placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                               value="{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                               maxlength="200"
                                            {{ (isset($required) && $required) || (isset($option['required']) && $option['required']) ? 'required' : '' }} />
                                        <span class="input-group-btn">
                                            <a id="lfm" data-input="imageJs-{{ $option['name'] }}_lang_{{ $v->code }}" data-preview="holder-{{ $option['name'] }}_lang_{{ $v->code }}" data-modal="holderModal-{{ $option['name'] }}_lang_{{ $v->code }}"
                                               class="btn btn-primary {{isset($option['path']) ? $option['path'] : 'lfm'}} ">
                                              <i class="fa fa-picture-o"></i> Choose
                                            </a>
                                        </span>
                                    </div>
                                    @if(isset($option['note']) && !empty($option['note']))
                                        @if(preg_match('/<([a-z][a-z0-9]*)[^>]*>/i', $option['note']))
                                        <div class="input-group">
                                            {!! $option['note'] !!}
                                        </div>
                                        @else
                                        <div class="mt-1">
                                            {{ $option['note'] }}
                                        </div>
                                        @endif
                                    @endif
                                    @include('backend.components.gallery.singleFileInput',[
                                        'name'=> $option['name'] .'_lang_'. $v->code,
                                        'value' => $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) ])

                                    @break

                                @case('input_video')

                                    <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}"
                                           class="form-control"
                                           placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                           value="{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                           maxlength="200"
                                        {{ (isset($option['required']) && $option['required']) || (isset($option['required']) && $option['required']) ? 'required' : '' }}/>
                                    @break

                                @case('input_note_video')

                                    <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}"
                                           class="form-control"
                                           placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                           value="{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                           maxlength="200"
                                        {{ (isset($option['required']) && $option['required']) || (isset($option['required']) && $option['required']) ? 'required' : '' }}/>
                                    @break

                                @case('input_image_video')
                                    <div class="input-group">
                                        <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}" style="line-height: 0"
                                               class="form-control" id="imageJs-{{ $option['name'] }}_lang_{{ $v->code }}"
                                               placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                               value="{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                               maxlength="200"
                                            {{ (isset($option['required']) && $option['required']) || (isset($option['required']) && $option['required']) ? 'required' : '' }} />
                                        <span class="input-group-btn">
                                                <a id="lfm" data-input="imageJs-{{ $option['name'] }}_lang_{{ $v->code }}" data-preview="holder-{{ $option['name'] }}_lang_{{ $v->code }}" data-modal="holderModal-{{ $option['name'] }}_lang_{{ $v->code }}"
                                                   class="btn btn-primary lfm">
                                                  <i class="fa fa-picture-o"></i> Choose
                                                </a>
                                            </span>
                                    </div>
                                    @include('backend.components.gallery.singleFileInputNoModal',[
                                        'name'=> $option['name'] .'_lang_'. $v->code,
                                        'value' => $option['value'][$v->code] ?? old($option['name'] . '_lang_' . $v->code ) ])

                                    @break

                                @case('textarea')
                                    <textarea rows="{{  isset($option["rows"]) ? $option["rows"] : "" }}" name="{{ $option['name'] }}_lang_{{ $v->code }}" class="form-control {{ $option['class'] ?? '' }}"
                                              placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                              value="{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) }}">{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code )  }}</textarea>
                                    @break

                                @case('input_file')
                                    <div class="input-group">
                                        <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}"
                                               class="form-control" id="fileJs-{{ $option['name'] }}_lang_{{ $v->code }}"
                                               placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                               value="{{ $itemDetail[$v->code][$option["name"]] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                               maxlength="200"
                                            {{ (isset($required) && $required) || (isset($option['required']) && $option['required']) ? 'required' : '' }} />
                                        <span class="input-group-btn">
                                            <a id="lfm" data-input="fileJs-{{ $option['name'] }}_lang_{{ $v->code }}" data-preview="holder-{{ $option['name'] }}_lang_{{ $v->code }}" data-modal="holderModal-{{ $option['name'] }}_lang_{{ $v->code }}"
                                               class="btn btn-primary {{isset($option['path']) ? $option['path'] : 'lfm'}} ">
                                              <i class="fa fa-picture-o"></i> Choose
                                            </a>
                                        </span>
                                    </div>
                                    @break
                                @case('input_multiple_file')
                                    <a data-input="input-container-{{$v->code}}" data-name="{{$option['name']}}" data-lang="{{$v->code}}" data-place-holder="{{ __($option['label'] . ' ' . $v->name) }}" class="btn btn-success addBtn"><i class="bi bi-plus-circle"></i><span> Add</span></a>
                                    <div class ="input-container-{{$v->code}}">
                                        <?php 
                                        $filelist = [""];
                                        if(old($option['name'] . '_lang_' . $v->code) !== null) {
                                            $filelist = old($option['name'] . '_lang_' . $v->code);
                                        }else{
                                            if(isset($itemDetail[$v->code][$option["name"]]) && !empty($itemDetail[$v->code][$option["name"]])) {
                                                $filelist = $itemDetail[$v->code][$option["name"]];
                                            }
                                        } 
                                        ?>
                                        @foreach($filelist as $key => $itemfile)
                                        <div class="input-group mb-2">
                                            <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}[]"
                                                class="form-control" id="fileJs-{{ $option['name'] }}_lang_{{ $v->code }}_{{$key}}"
                                                placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                                value="{{ old($option['name'] . '_lang_' . $v->code . '.' . $key, $itemfile) }}"
                                                maxlength="200"
                                                {{ (isset($required) && $required) || (isset($option['required']) && $option['required']) ? 'required' : '' }} />
                                            <span class="input-group-btn">
                                                <a id="lfm_{{$key}}" data-input="fileJs-{{ $option['name'] }}_lang_{{ $v->code }}_{{$key}}" data-preview="holder-{{ $option['name'] }}_lang_{{ $v->code }}" data-modal="holderModal-{{ $option['name'] }}_lang_{{ $v->code }}"
                                                class="btn btn-primary {{isset($option['path']) ? $option['path'] : 'lfm'}} ">
                                                <i class="fa fa-picture-o"></i> Choose
                                                </a>
                                            </span>
                                            <div class="input-group-append ms-2">
                                                <a data-input="input-container-{{$v->code}}" class="btn btn-danger removeBtn"><i class="bi bi-trash3"></i><span> Delete</span></a>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @break
                            @endswitch
                        </div>
                    @endforeach
                @endif
                @if(isset($layoutForm))
                    <div class="data_layout_form_title d-none divider divider-left">
                        <div class="divider-text font-bold">Data layout</div>
                    </div>
                    <div class="data_layout_form_<?= $v->code ?>"></div>
                @endif
            </div>
        @endforeach
    </div>
</div>

@section('js')
@if($option['type'] == 'input_multiple_file')
<script>
    $(document).ready(function () {
        $(document).on("click", ".addBtn", function () {
            let uniqueId = Date.now();
            let containerId = $(this).attr("data-input");
            let name = $(this).attr("data-name");
            let lang = $(this).attr("data-lang");
            let placeholder = $(this).attr("data-place-holder");
            
            let newInput = `
            <div class="input-group mb-2">
                <input type="text" name="${name}_lang_${lang}[]" class="form-control" id="fileJs-${name}_lang_${lang}_${uniqueId}" placeholder="${placeholder}" value="" maxlength="200">
                <span class="input-group-btn">
                    <a id="lfm_${uniqueId}" data-input="fileJs-${name}_lang_${lang}_${uniqueId}" data-preview="holder-${name}_lang_${lang}" data-modal="holderModal-${name}_lang_${lang}" class="btn btn-primary lfmFileUpload ">
                    <i class="fa fa-picture-o"></i> Choose
                    </a>
                </span>
                <div class="input-group-append ms-2">
                    <a data-input="${containerId}" class="btn btn-danger removeBtn"><i class="bi bi-trash3"></i><span> Delete</span></a>
                </div>
            </div>
                `;
            $(`.${containerId}`).append(newInput);
            $('.lfmFileUpload').filemanager('fileupload')
        });

        $(document).on("click", ".removeBtn", function () {
            let containerId = $(this).attr("data-input");
            if ($(`.${containerId} .input-group`).length > 1) {
                $(this).closest(".input-group").remove();
            }else{
                $(this).closest(".input-group").find("input[type='text']").val("");
            }
            return false;
        });
    });
</script>
@endif
@endsection
