<div class="row">
    @can($routePage.'-publisher')
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                @include('backend.components.form.render_form.select', [
                    'required' => true,
                    'label' => 'Status',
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
                'label' => 'Fund Document Category',
                'name' => 'category',
                'options' => $category,
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'required' => true,
                'label' => 'Fund Document Year',
                'name' => 'document_year',
                'options' => config('global.list_publish_year'),
            ])
        </div>
    </div>
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => true,
                'label' => 'Fund Document Date',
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
            'label' => 'Fund Document',
            'name' => 'name',
        ],
        [
            'type' => 'input_file',
            'class' => 'lfmFileUpload',
            'label' => 'Fund Document File' .' ('. __('fund-reports.dashboard.field_fund_reports_file_note') .')',
            'name' => 'document_uri',
            'path' => 'lfmFileUpload',
        ],
    ]
])
