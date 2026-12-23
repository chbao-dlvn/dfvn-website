<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Name',
                'name' => 'name',
                'type' => 'text',
                'required' => 'required',
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Type',
                'required' => 'required',
                'name' => 'type',
                'class' => 'type-js',
                'options' => $typeSetting ?? [],
            ])
        </div>
    </div>

</div>


@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input',
            'label' => 'Value',
            'name' => 'setting-0',
            'classDiv' => 'setting setting-0 d-none',
        ],
        [
            'type' => 'textarea',
            'label' => 'Value',
            'name' => 'setting-1',
            'classDiv' => 'setting setting-1 d-none',
        ],
        [
            'type' => 'textarea',
            'label' => 'Value',
            'name' => 'setting-2',
            'classDiv' => 'setting setting-2 d-none',
            'class' => 'editor',
        ],
        [
            'type' => 'input_image',
            'label' => 'Value',
            'name' => 'setting-3',
            'classDiv' => 'setting setting-3 d-none',
        ],

        [
            'type' => 'input_video',
            'label' => 'Link video youtube',
            'name' => 'setting-5-link',
            'classDiv' => 'setting setting-5 d-none',
        ],
        [
            'type' => 'input_image_video',
            'label' => 'Thumb video',
            'name' => 'setting-5-thumb',
            'classDiv' => 'setting setting-5 d-none',
        ],
        [
            'type' => 'input_note_video',
            'label' => 'Note video',
            'name' => 'setting-5-note',
            'classDiv' => 'setting setting-5 d-none',
        ],
        [
            'type' => 'input_file',
            'label' => 'Value',
            'name' => 'setting-6',
            'classDiv' => 'setting setting-6 d-none',
            'path' => 'lfmFileUpload',
            
        ],
    ]
])
@vite([
'resources/backend/js/pages/settings/edit.js',
])
