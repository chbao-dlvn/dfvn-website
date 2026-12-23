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
                'label' => 'Province',
                'name' => 'province_id',
                'options' => $province ?? [],
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Sắp xếp',
                'name' => 'sort',
                'type' => 'number',
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Phone',
                'name' => 'phone',
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Fax',
                'name' => 'fax',
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Lat',
                'name' => 'lat',
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Lng',
                'name' => 'lng',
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
        ],
        [
            'type' => 'input',
            'label' => 'Name',
            'name' => 'name',
        ],
        [
            'type' => 'input',
            'label' => 'Address',
            'name' => 'address',
        ],
        [
            'type' => 'input',
            'label' => 'Iframe',
            'name' => 'iframe',
        ]
    ]
])
