@extends('backend.layouts.app')

@section('title', __("$titlePrefix"))

@section('content')

<div class="page-title">
    <div class="row">
        <div class="col-12 col-md-6 order-md-1 order-last">
            <h3>{{ $title.' '.$titlePrefix }}</h3>
            <p class="text-subtitle text-muted">{{$descriptionPage}}</p>
        </div>
        <div class="col-12 col-md-6 order-md-2 order-first">
            @if (!isset($btnCreate))
            <div class="float-start float-lg-end">
                @if($routePage != 'setting')
                @if($routePage == 'quy-value')
                <a class="btn btn-success" href="{{ route("admin.$routePage.create") }}"> Tạo mới {{ $titlePrefix }}</a>
                @endif
                @can($routePage.'-create')
                <a class="btn btn-success" href="{{ route("admin.$routePage.create") }}"> Tạo mới {{ $titlePrefix }}</a>
                @endcan
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

@include('backend.components.alert.index')

@if(!empty($cafFundDocumentVn))
<section class="section">
    <div class="card">
        <div class="card-body">
            <div class="row table-responsive">
                <form action="{{ route('admin.caf-fund-document.update', $cafFundDocumentVn->nid) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <ul class="nav nav-pills mb-3 px-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-vi-tab" data-bs-toggle="pill" data-bs-target="#pills-vi" type="button" role="tab" aria-controls="pills-vi" aria-selected="true">
                                Tiếng Việt
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-en-tab" data-bs-toggle="pill" data-bs-target="#pills-en" type="button" role="tab" aria-controls="pills-en" aria-selected="false" tabindex="-1">
                                English
                            </button>
                        </li>
                    </ul>

                    <!-- title & document_name_vi -->
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade active show" id="pills-vi" role="tabpanel" aria-labelledby="pills-vi-tab">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <strong for="title_vi">{{ __('fund-documents-caf.dashboard.title') }}</strong><b class="required-input">*</b>
                                        <input type="text" name="title_vi" id="title_vi" class="form-control @error('title_vi') is-invalid @enderror" value="{{ old('title_vi', $cafFundDocumentVn->title) }}">
                                        @error('title_vi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <strong for="document_name_vi">{{ __('fund-documents-caf.dashboard.caf_fund_document_name') }}</strong><b class="required-input">*</b>
                                        <input type="text" name="document_name_vi" id="document_name_vi" class="form-control @error('document_name_vi') is-invalid @enderror" value="{{ old('document_name_vi', $cafFundDocumentVn->field_caf_fund_document_name) }}">
                                        @error('document_name_vi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-en" role="tabpanel" aria-labelledby="pills-en-tab">
                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <strong for="title_en">{{ __('fund-documents-caf.dashboard.title') }}</strong>
                                        <input type="text" name="title_en" id="title_en" class="form-control" value="{{ old('title_en', $cafFundDocumentEn->title) }}">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-xs-12 col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <strong for="document_name_en">{{ __('fund-documents-caf.dashboard.caf_fund_document_name') }}</strong>
                                        <input type="text" name="document_name_en" id="document_name_en" class="form-control" value="{{ old('document_name_en', $cafFundDocumentEn->field_caf_fund_document_name) }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- created_date & document_type_category -->
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6">
                            @include('backend.components.form.render_form.input', [
                            'required' => false,
                            'label' => __('fund-documents-caf.dashboard.created_date'),
                            'name' => 'created_date',
                            'class' => 'datetime-picker',
                            'value' => old('created_date', $cafFundDocumentVn->field_caf_fund_document_published_date)
                            ])
                            @error('created_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-xs-6 col-sm-6 col-md-6">
                            <div class="form-group">
                                <strong for="document_type_category" class="col-form-label">{{ __('fund-documents-caf.dashboard.caf_fund_document_category')}}</strong><b class="required-input">*</b>
                                <select name="document_type_category" id="document_type_category" class="form-control @error('document_type_category') is-invalid @enderror">
                                    <option value="1" {{ old('document_type_category',$cafFundDocumentVn->field_caf_fund_document_category_id) == '1' ? 'selected' : '' }}>Công bố thông tin</option>
                                    <option value="2" {{ old('document_type_category',$cafFundDocumentVn->field_caf_fund_document_category_id) == '2' ? 'selected' : '' }}>Biểu mẫu</option>
                                    <option value="3" {{ old('document_type_category',$cafFundDocumentVn->field_caf_fund_document_category_id) == '3' ? 'selected' : '' }}>Hướng dẫn giao dịch</option>
                                    <option value="4" {{ old('document_type_category',$cafFundDocumentVn->field_caf_fund_document_category_id) == '4' ? 'selected' : '' }}>Tài liệu Quỹ</option>
                                </select>
                                @error('document_type_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- published_year & document_file -->
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6">
                            <div class="form-group">
                                <strong for="published_year" class="col-form-label">{{ __('fund-documents-caf.dashboard.published_year')}}</strong><b class="required-input">*</b>
                                <select name="published_year" id="published_year" class="form-control @error('published_year') is-invalid @enderror">
                                    @foreach(range(2014, 2031) as $year)
                                    <option value="{{ $year }}" {{ old('published_year',$cafFundDocumentVn->field_caf_fund_document_year) == $year ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                    @error('published_year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </select>
                            </div>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6">
                            <strong for="document_file" class="col-form-label">{{ __('fund-documents-caf.dashboard.document_file')}}</strong><b class="required-input">*</b> </br>
                            <div class="input-group">
                                <input type="text" name="document_file" class="form-control @error('document_file') is-invalid @enderror" id="imageJs-document_file" placeholder="{{ __('fund-documents-caf.dashboard.add_a_new_file')}}" value="{{ json_decode($cafFundDocumentVn->field_image_uri, true)[0] ?? '' }}" maxlength="200">
                                <span class="input-group-btn">
                                    <a id="lfmDis" data-input="imageJs-document_file" data-preview="holder-document_file" data-modal="holderModal-document_file" class="btn btn-primary lfmDis">
                                        <i class="fa fa-picture-o"></i> {{ __('fund-documents-caf.dashboard.choose')}}
                                    </a>
                                </span>
                                @error('document_file')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="modal fade" id="singleFileInput-document_file" tabindex="-1" role="dialog" aria-labelledby="singleFileInputModalTitle" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="singleFileInputModalTitle"></h5>
                                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                                </svg>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="holderModal-document_file" style="margin-top:15px;height:100%;">
                                                <img src="http://dfvn-website.test:8080/" style="width:100%" data-bs-target="#Gallerycarousel" data-bs-slide-to="0">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div style="padding: 10px; border: 1px solid grey;">
                        <!-- info_link_url & link_text -->
                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <strong for="title">{{ __('fund-documents-caf.dashboard.caf_fund_search_link') }}</strong> </br>
                                <div class="form-group">
                                    <strong for="title">{{ __('fund-documents-caf.dashboard.search_link') }}</strong><b class="required-input">*</b> </br>
                                    <input type="text" name="info_link_url" id="info_link_url" class="form-control @error('info_link_url') is-invalid @enderror" value="{{ old('info_link_url',$cafFundDocumentVn->field_caf_fund_document_search_l_uri) }}">
                                    <span>{{ __('fund-documents-caf.dashboard.url_note') }}</span></br>
                                    @error('info_link_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <strong for="link_text">{{ __('fund-documents-caf.dashboard.link_text') }}</strong>
                                    <input type="text" name="link_text" id="link_text" class="form-control" value="{{ old('link_text',$cafFundDocumentVn->field_caf_fund_document_search_l_title) }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr />

                    <!-- published -->
                    <div class="row">
                        <!-- Checkbox để khóa form -->
                        <div class="form-group">
                            <!-- Input hidden để lưu giá trị status -->
                            <input type="hidden" name="status" id="status" value="{{ old('status', $cafFundDocumentVn->status) }}">

                            <!-- Checkbox để hiển thị và chỉnh sửa giá trị -->
                            <input type="checkbox"
                                id="lock-checkbox"
                                class="form-check-input"
                                {{ old('status', $cafFundDocumentVn->status) == 1 ? 'checked' : '' }}
                                onchange="document.getElementById('status').value = this.checked ? 1 : 0;">

                            <label class="form-check-label" for="lock-checkbox">
                                {{ __('fund-documents-caf.dashboard.published') }}
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">{{ __('fund-documents-caf.dashboard.save') }}</button>
                    <a href="{{ route('admin.caf-fund-document.index') }}" class="btn btn-secondary">{{ __('fund-documents-caf.dashboard.cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</section>
@endif
@section('js')
<script>
    $(document).ready(function() {
        $(".lfmDis").filemanager("fileupload");
    });
</script>
@endsection

@endsection
