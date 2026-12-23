<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Landing Page',
                'name' => 'featured',
                'options' => config('global.common_status')
            ])
        </div>
    </div>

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

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Category*',
                'name' => 'type',
                'options' => config('global.type_career_category')
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select_multiple', [
                'label' => 'Thuộc tính *',
                'name' => 'option',
                'options' => $option ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Ngày xuất bản *',
                'name' => 'published_at',
                'class' => 'datetime-picker'
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Ngày hết hạn *',
                'name' => 'expired_at',
                'class' => 'datetime-picker'
            ])
        </div>
    </div>
</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
                [
            'type' => 'input_image',
            'label' => 'Image',
            'name' => 'image',
            'path' => 'lfmCareer',
        ],
        [
            'type' => 'input',
            'label' => 'Name *',
            'name' => 'name',
        ],
        [
            'type' => 'textarea',
            'label' => 'Description',
            'name' => 'description',
            'class' => 'editor-career',
        ],
        [
            'type' => 'textarea',
            'label' => 'Seo Description',
            'name' => 'seo_description',
        ],
        [
            'type' => 'textarea',
            'label' => 'Seo Keywords',
            'name' => 'seo_keywords',
        ],
        [
            'type' => 'input',
            'label' => 'Alias',
            'name' => 'alias',
        ],
        [
            'type' => 'input',
            'label' => 'Short Description',
            'name' => 'short_description',
        ],
    ],
    'layoutForm' => false
])
