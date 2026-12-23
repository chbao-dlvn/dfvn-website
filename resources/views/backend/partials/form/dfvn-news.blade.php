<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'required' => true,
                'label' => 'Category',
                'name' => 'category',
                'options' => $category ?? [],
            ])
        </div>
    </div>

</div>
<div class="row">
    @can($routePage.'-publisher')
        <div class="col-xs-12 col-sm-6 col-md-6">
            <div class="form-group">
                @include('backend.components.form.render_form.select', [
                    'required' => true,
                    'label' => 'Status',
                    'name' => 'status',
                    'options' => config('global.common_status')
                ])
            </div>
        </div>
    @endcan
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => true,
                'label' => 'Post Date',
                'name' => 'published_at',
                'class' => 'datetime-picker',
                'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <input type="checkbox"  {{ $item->sticky ?? old('sticky') == 1 ? 'checked' : '' }} class="form-check-input" id="sticky-checkbox" name="sticky" value ="1">
            <label class="form-check-label" for="lock-checkbox">Sticky</label>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <input type="checkbox" {{  $item->highlights ?? old('highlights') == 1 ? 'checked' : '' }} class="form-check-input" id="highlights-checkbox" name="highlights" value ="1">
            <label class="form-check-label" for="lock-checkbox">Highlights</label>
        </div>
    </div>
</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input_image',
            'label' => 'Image',
            'name' => 'image',
            'path' => 'lfmFileUpload',
            'value' => old('image',''),
        ],
        [
            'type' => 'input',
            'label' => 'Title',
            'name' => 'name',
        ],
        [
            'type' => 'textarea',
            'label' => 'Summary',
            'name' => 'summary',
            'class' => 'editor',
        ],
        [
            'type' => 'textarea',
            'label' => 'Body',
            'name' => 'description',
            'class' => 'editor',
        ],
    ],
    'layoutForm' => false
])
