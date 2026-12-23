<div class="row">
    @can('quy-publisher')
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
                'label' => 'Danh mục',
                'name' => 'category_id',
                'options' => $category ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Published at',
                'name' => 'published_at',
                'class' => 'datetime-picker'
            ])
        </div>
    </div>
</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input',
            'label' => 'Tên hiển thị',
            'name' => 'name',
        ],
        [
            'type' => 'textarea',
            'label' => 'Mô tả',
            'name' => 'description',
            'class' => 'editor',
        ]
    ]
])
