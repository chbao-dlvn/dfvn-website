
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
                'label' => 'Tag Type',
                'name' => 'type',
                'options' => config('global.type_tag') ?? [],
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
        ],
        [
            'type' => 'textarea',
            'label' => 'Description',
            'name' => 'description',
            'class' => 'editor',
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
    ]
])
