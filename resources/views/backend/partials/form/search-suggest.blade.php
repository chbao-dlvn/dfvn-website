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
</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input',
            'label' => 'Keyword',
            'name' => 'name',
        ],
        [
            'type' => 'input',
            'label' => 'Link',
            'name' => 'value',
            'rows' => 10,
        ],
    ]
])
