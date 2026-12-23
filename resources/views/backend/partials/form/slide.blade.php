<div class="row">
    @can($routePage.'-publisher')
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.select', [
                    'label' => 'Status',
                    'name' => 'status',
                    'options' => config('global.common_status')
                ])
            </div>
        </div>
    @endcan

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Loại',
                'name' => 'type',
                'options' => config('global.list_type_slide'),
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Sort',
                'name' => 'sort',
                'type' => 'number',
            ])
        </div>
    </div>
    <!--
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Năm (dùng cho thành tựu)',
                'name' => 'year'
            ])
        </div>
    </div>
    -->
</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input',
            'label' => 'Tên',
            'name' => 'name',
        ],
        [
            'type' => 'input_image',
            'label' => 'Hình ảnh',
            'name' => 'image',
        ],
        [
            'type' => 'textarea',
            'label' => 'Tiêu đề',
            'name' => 'title',
            'class' => 'editor',
        ],
        [
            'type' => 'textarea',
            'label' => 'Mô tả',
            'name' => 'description',
            'class' => 'editor',
        ],
        [
            'type' => 'textarea',
            'label' => 'Link to',
            'name' => 'linkto',
            'class' => 'editor',
        ]          
    ]
])
