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
            @include('backend.components.form.render_form.select_multiple', [
                'label' => 'Danh mục',
                'name' => 'category',
                'options' => $category ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select_multiple', [
                'label' => 'Thẻ',
                'name' => 'tag',
                'options' => $tag ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Vị trí',
                'name' => 'position',
                'options' => config('global.position_page'),
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Bố cục',
                'name' => 'layout',
                'class' => 'layout-js',
                'options' => $layout ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Ngày đăng',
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
            'label' => 'Hình chia sẻ',
            'name' => 'image',
        ],
        [
            'type' => 'input_image',
            'class' => 'lfmFile',
            'label' => 'Đường dẫn file',
            'name' => 'thumbnail_product',
            'path' => 'lfmFile',
        ],
        [
            'type' => 'input',
            'label' => 'Tên Báo cáo',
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
            'label' => 'Seo title',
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
    ],
    'layoutForm' => true
])
