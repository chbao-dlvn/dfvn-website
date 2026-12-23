<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Hide (show listing bản tin khách hàng)',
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
            @include('backend.components.form.render_form.select_multiple', [
                'label' => 'Category *',
                'name' => 'category',
                'options' => $category ?? [],
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select_multiple', [
                'label' => 'Tag',
                'name' => 'tag',
                'options' => $tag ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Position',
                'name' => 'position',
                'options' => config('global.position_page'),
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Layout *',
                'name' => 'layout',
                'class' => 'layout-jse',
                'options' => $layout ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Published at *',
                'name' => 'published_at',
                'class' => 'datetime-picker'
            ])
        </div>
    </div>

</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input_image',
            'label' => 'Image *',
            'name' => 'image',
        ],
        [
            'type' => 'input',
            'label' => 'Name *',
            'name' => 'name',
        ],
        [
            'type' => 'textarea',
            'label' => 'Description *',
            'name' => 'description',
            'class' => 'editor',
        ],
        [
            'type' => 'textarea',
            'label' => 'Sapo',
            'name' => 'sapo',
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
