
<div class="row">
    <div class="col-xs-6 col-sm-6 col-md-6">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Fund Category',
                'name' => 'category_infomation_disclo',
                'options' => config('global.list_information_disclosure_fund_category'),
                'required' => true,
            ])
        </div>
    </div>

    @can($routePage.'-publisher')
        <div class="col-xs-6 col-sm-6 col-md-6">
            <div class="form-group">
                @include('backend.components.form.render_form.select', [
                    'label' => 'Published',
                    'name' => 'status',
                    'options' => config('global.common_status'),
                    'required' => true,
                ])
            </div>
        </div>
    @endcan

    {{--
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Link / URL',
                'name' => 'disclosure_link_uri',
                // 'class' => 'datetime-picker',
                // 'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div>
    --}}
    {{--
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Link / Văn bản dùng làm liên kết',
                'name' => 'disclosure_link_title',
                // 'class' => 'datetime-picker',
                // 'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div>
    --}}
    {{-- <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Created Date',
                'name' => 'disclosure_date',
                'class' => 'datetime-picker',
                'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div> --}}


    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Document Type Category ',
                'name' => 'disclosure_categor_value',
                'options' => config('global.list_information_disclosure_category'),
                'required' => true,
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Published Year',
                'name' => 'disclosure_year',
                'options' => config('global.list_publish_year'),
                'required' => true,
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => true,
                'label' => 'Created Date',
                'name' => 'document_date',
                'class' => 'datetime-picker',
                'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div>
    
   <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'E-Mail',
                'name' => 'social_media_email',
            ])
        </div>
    </div>
    
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'LinkedIn',
                'name' => 'social_media_linkedin',
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Twitter',
                'name' => 'social_media_twitter',
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Facebook',
                'name' => 'social_media_facebook',
            ])
        </div>
    </div>
    

    {{--
     <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Information disclosure search link / URL',
                'name' => 'information_disclosure_sea_uri',
                // 'class' => 'datetime-picker',
                // 'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div>

    
    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.input', [
                'required' => false,
                'label' => 'Information disclosure search link / Văn bản dùng làm liên kết',
                'name' => 'information_disclosure_sea_title',
                // 'class' => 'datetime-picker',
                // 'value' => date('Y-m-d H:i:s'),
            ])
        </div>
    </div>
    --}}
    
    {{-- <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Category',
                'name' => 'Forms Literature Category',
                'options' => config('global.list_category_form_literature'),
            ])
        </div>
    </div>

    <div class="col-xs-12 col-sm-4 col-md-4">
        <div class="form-group">
            @include('backend.components.form.render_form.select', [
                'label' => 'Forms Literature Sub Category',
                'name' => 'sub_category',
                'options' => config('global.list_sub_category_form_literature'),
            ])
        </div>
    </div> --}}

  
</div>

@include('backend.components.form.multiple_lang_form', [
    'options' => [
        [
            'type' => 'input',
            'label' => 'Information disclosure',
            'name' => 'name',
        ],
        [
            'type' => 'textarea',
            'label' => 'Body Info Disclosure',
            'name' => 'body_info_disclosure_value',
            'class' => 'editor',
        ],
        [
            'type' => 'input_multiple_file',
            'class' => 'lfmFileUpload',
            'label' => 'Document File (Loại tệp được phép: .xls, .xlsx, .pdf, .doc, docx)',
            'name' => 'document_uri',
            'path' => 'lfmFileUpload'
        ],
    ]
])

