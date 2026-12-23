
@if(isset($option) && $option['class'] == 'editor')
    @include('backend.layouts.partials.tinymce')
@endif
<div class="form-group row mt-3">
    <ul class="nav nav-pills mb-3 px-3" id="pills-tab" role="tablist">
        @foreach($language as $k => $v)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{$k === 0 ? 'active':''}}" id="pills-{{$k}}-{{$v->code}}-tab"
                        data-bs-toggle="pill" data-bs-target="#pills-{{$k}}-{{$v->code}}"
                        type="button" role="tab" aria-controls="pills-{{$k}}-{{$v->code}}" aria-selected="true">
                    {{ $v->name }}
                </button>
            </li>
        @endforeach
    </ul>
    <div class="tab-content" id="pills-tabContent">
        @foreach($language as $k => $v)
            <?php
                $required = false;
//                if($k == 0)
//                    $required = true;
            ?>
            <div class="tab-pane fade show {{$k === 0 ? 'active':''}}" id="pills-{{$k}}-{{$v->code}}" role="tabpanel"
                 aria-labelledby="pills-{{$k}}-{{$v->code}}-tab">
                @if(isset($options) && count($options) > 0)

                    @foreach($options as $key => $option)

                        <div class="{{ ($key+1 < count($options)) ? 'my-5' : '' }} {{ $option['classDiv'] ?? '' }}">

                            <div class="form-label col-form-label font-weight-bold">
                                <b>{{ $option['label'] }}</b>
                            </div>

                            @php
                                $arr = null;
                                if ($option['id_type'] == \App\Enums\EnumCommon::SETTING_VIDEO){
                                    $arr = json_decode($option['value'][$v->code], true);
                                }
                            @endphp

                            @switch($option['type'])
                                @case('input')
                                    <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}"
                                           class="form-control"
                                           placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                           value="{{ $option['value'][$v->code] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                           maxlength="200"
                                        {{ (isset($option['required']) && $option['required']) ? 'required' : '' }}/>
                                       @break
                                @case('input_file')
                                @case('input_image')
                                   <div class="input-group">
                                       <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}" style="line-height: 0"
                                           class="form-control" id="imageJs-{{ $option['name'] }}_lang_{{ $v->code }}"
                                           placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                           value="{{ $option['value'][$v->code] ?? old($option['name'] . '_lang_' . $v->code ) }}"
                                           maxlength="200"
                                           {{ (isset($option['required']) && $option['required']) ? 'required' : '' }} />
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
                                @case('input_video')

                                    <div class="form-label col-form-label font-weight-bold">
                                        <b>Url video</b>
                                    </div>
                                    <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}_urlVideo"
                                           class="form-control"
                                           placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                           value="{{ $arr['urlVideo'] ?? old($option['name'] . '_lang_' . $v->code.'_urlVideo' ) }}"
                                           maxlength="200"
                                        {{ (isset($option['required']) && $option['required']) ? 'required' : '' }}/>

                                    <div class="form-label col-form-label font-weight-bold">
                                        <b>Note</b>
                                    </div>
                                    <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}_note"
                                           class="form-control"
                                           placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                           value="{{ $arr['note'] ?? old($option['name'] . '_lang_' . $v->code .'_note') }}"
                                        {{ (isset($option['required']) && $option['required']) ? 'required' : '' }}/>
                                    <div class="form-label col-form-label font-weight-bold">
                                        <b>Thumb</b>
                                    </div>
                                    <div class="input-group">
                                        <input type="text" name="{{ $option['name'] }}_lang_{{ $v->code }}_thumb" style="line-height: 0"
                                               class="form-control" id="imageJs-{{ $option['name'] }}_lang_{{ $v->code }}_thumb"
                                               placeholder="{{ __($option['label'] . ' ' . $v->name) }}"
                                               value="{{ $arr['thumb'] ?? old($option['name'] . '_lang_' . $v->code.'_thumb' ) }}"
                                               maxlength="200"
                                            {{ (isset($option['required']) && $option['required']) ? 'required' : '' }} />

                                    </div>
                                    @include('backend.components.gallery.singleFileInputNoModal',[
                                        'name'=> $option['name'] .'_lang_'. $v->code.'_thumb',
                                        'value' => $arr['thumb'] ?? old($option['name'] . '_lang_' . $v->code.'_thumb' ) ])

                                    @break

                                @case('textarea')

                                    <textarea name="{{ $option['name'] }}_lang_{{ $v->code }}" class="form-control {{ $option['class'] ?? '' }}"
                                          rows="5" {{ (isset($option['required']) && $option['required']) ? 'required' : '' }}    placeholder="{{ __($option['label']) }}"   {{ (isset($required) && $required && strpos($option['class']??'', 'editor') === false) ? 'required' : '' }}  >{{ $option['value'][$v->code] ??old($option['name'] . '_lang_' . $v->code )  }}</textarea>
                                    @break

                                @case('switch')

                                @include('backend.components.form.render_form.select', [
                                         'name' => $option['name'] .'_lang_'. $v->code,
                                         'options' => config('global.common_status'),
                                         'value' => $option['value'][$v->code] ?? old($option['name'] . '_lang_' . $v->code )
                                     ])
                                @break

                            @endswitch
                        </div>
                    @endforeach
                @endif
            </div>
        @endforeach
    </div>
</div>
