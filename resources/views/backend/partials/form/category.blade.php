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
                'label' => 'Danh mục cha',
                'name' => 'parent_id',
                'options' => $cate ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Loại danh mục',
                'name' => 'type',
                'options' => config('global.type_category') ?? [],
            ])
        </div>
    </div>
    <!--
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Bố cục',
                'class' => 'layout-js',
                'name' => 'layout',
                'options' => $layout ?? [],
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Vị trí',
                'name' => 'position',
                'options' => config('global.position_category'),
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Sắp xếp',
                'name' => 'sort'
            ])
        </div>
    </div>
    -->
</div>


@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input_image',
            'label' => 'Hình ảnh',
            'name' => 'image',
        ],
        [
            'type' => 'input',
            'label' => 'Tên',
            'name' => 'name',
        ],
        [
            'type' => 'textarea',
            'label' => 'Mô tả',
            'name' => 'description',
            'class' => 'editor',
        ],
        [
            'type' => 'input',
            'label' => 'Seo Title',
            'name' => 'seo_title',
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
        /*
        [
            'type' => 'input',
            'label' => 'Alias',
            'name' => 'alias',
        ],
        [
            'type' => 'input',
            'label' => 'Mô tả ngắn',
            'name' => 'short_description',
        ],
        */
    ],
    'layoutForm' => true
])
