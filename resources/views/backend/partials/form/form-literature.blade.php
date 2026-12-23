<div class="row">
    @can($routePage.'-publisher')
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.select', [
                    'required' => true,
                    'label' => 'Published',
                    'name' => 'status',
                    'options' => config('global.common_status')
                ])
            </div>
        </div>
    @endcan

    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'required' => true,
                'label' => 'Forms Literature Category',
                'name' => 'category',
                'options' => config('global.list_category_form_literature'),
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'required' => true,
                'label' => 'Forms Literature Sub Category',
                'name' => 'sub_category',
                'options' => config('global.list_sub_category_form_literature'),
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => true,
                'label' => 'Forms Literature Doc Date',
                'name' => 'document_date',
                'class' => 'datetime-picker',
                'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div>
</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input',
            'label' => 'Forms & Literature',
            'name' => 'name',
        ],
        [
            'type' => 'input',
            'label' => 'Forms & Literature Document name',
            'name' => 'field_forms_literature_document',
        ],
        [
            'type' => 'input_file',
            'class' => 'lfmFileUpload',
            'label' => 'Forms Literature Doc File' .' ('. __('fund-reports.dashboard.field_fund_reports_file_note') .')',
            'name' => 'document_uri',
            'path' => 'lfmFileUpload',
        ],
    ]
])
