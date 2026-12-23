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
    <div class="col-xs-12 col-sm-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Province Parent',
                'name' => 'parent_id',
                'options' => $prov ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-6">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'label' => 'Sắp xếp',
                'name' => 'sort'
            ])
        </div>
    </div>

</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input',
            'label' => 'Name',
            'name' => 'name',
        ]
    ]
])
