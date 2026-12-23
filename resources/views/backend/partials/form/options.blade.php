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
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Type',
                'name' => 'type',
                'options' => $type ?? [],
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
