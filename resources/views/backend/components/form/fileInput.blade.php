<div class="input-group">
    <input
      type="text"
      name="{{ $name }}"
      value="{{ $value }}"
      class="form-control"
      id="imageJs-{{ $name }}"
      @foreach($attributes as $key => $val)
          {{ $key }}="{{ $val }}"
      @endforeach
    >
    <span class="input-group-btn">
    <a id="lfm" data-input="imageJs-{{$name}}" data-preview="holder-{{$name}}" data-modal="holderModal-{{$name}}"  class="btn btn-primary lfm">
      <i class="fa fa-picture-o"></i> Choose
    </a>
  </span>
</div>
@include('backend.components.gallery.singleFileInput')
