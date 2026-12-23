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
                'label' => 'Position',
                'name' => 'position',
                'options' => config('global.position_banner'),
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
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Link to',
                'name' => 'link_to'
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Đặt Tiêu đề làm H1',
                'name' => 'is_h1',
                'options' => [
                     0 => 'Không',
                     1 => 'Có'
                ],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Date From',
                'name' => 'date_from',
                'class' => 'datetime-picker'
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Date To',
                'name' => 'date_to',
                'class' => 'datetime-picker'
            ])
        </div>
    </div>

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
            'label' => 'Hình ảnh chính(desktop)',
            'name' => 'image',
        ],
        [
            'type' => 'input_image',
            'label' => 'Hình trên hình chính(desktop)',
            'name' => 'image2',
        ],
        [
            'type' => 'input_image',
            'label' => 'Hình mobile(không có sẽ lấy desktop)',
            'name' => 'image_mobile',
        ],
        [
            'type' => 'input',
            'label' => 'Mô tả(dòng 1 chữ nhạt)',
            'name' => 'description',
        ],
        [
            'type' => 'input',
            'label' => 'Tiêu đề(dòng 2 chữ đậm)',
            'name' => 'title',
        ],
        [
            'type' => 'input',
            'label' => 'Mô tả 2(dòng 3 chữ nhạt)',
            'name' => 'note',
        ],
        [
            'type' => 'input',
            'label' => 'Nút chi tiết',
            'name' => 'text_cta',
        ]
    ]
])
