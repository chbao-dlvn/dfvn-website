<div class="row">
    <div class="col-xs-6 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'required' => true,
                'label' => 'Category',
                'name' => 'category',
                'options' => $category ?? [],
            ])
        </div>
    </div>
    @can($routePage.'-publisher')
        <div class="col-xs-6 col-sm-6 col-md-6">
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
</div>
<div class="row">
    <div class="col-xs-4 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                    'required' => true,
                    'label' =>  __('fund-reports.dashboard.field_fund_reports_category_id') ,
                    'name' => 'report_category_id',
                    'options' => $reportCategoryId ?? [],
            ])
            
        </div>
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                    'required' => true,
                    'label' =>  __('fund-reports.dashboard.field_fund_reports_year') ,
                    'name' => 'year',
                    'options' => $yearsId ?? [],
            ])
        </div>
    </div>
    <div class="col-xs-4 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => true,
                'label' =>  __('fund-reports.dashboard.field_fund_reports_published_date'),
                'name' => 'published_at',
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
            'label' => __('fund-reports.dashboard.field_fund_reports_name'),
            'name' => 'name',
            'value' => old('name',''),
        ],
        [
            'type' => 'input_file',
            'label' => __('fund-reports.dashboard.field_fund_reports_file') .' ('. __('fund-reports.dashboard.field_fund_reports_file_note') .')',
            'name' => 'file',
            'path' => 'lfmFileUpload',
            'value' => old('file',''),
        ],
    ],
    'layoutForm' => false
])
