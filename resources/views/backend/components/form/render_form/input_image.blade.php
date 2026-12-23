<?php $value =  (isset($value)) ? $value :  $item->image ?>

<strong class="col-form-label" style="color: #607080">{{ $label }}:</strong>
<div class="input-group">
    <input class="form-control" id="imageJs-{{ $name }}"
           placeholder="{{ $label }}" name="{{ $name }}" type="text" value="{{ $value ?? old('sort') }}" >
    <span class="input-group-btn">
                <a id="lfm" data-input="imageJs-{{ $name }}" data-preview="holder-{{ $name }}" data-modal="holderModal-{{ $name }}"
                   class="btn btn-primary lfm">
                  <i class="fa fa-picture-o"></i> Choose
                </a>
          </span>
</div>
@include('backend.components.gallery.singleFileInput',['name'=> $name, 'value' => $value ?? old('sort') ])

<script>
    $('.lfm').filemanager('image');
</script>
