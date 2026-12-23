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
            @if (!isset($btnCreat))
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

@if(!empty($informationDisclosureVn))
<section class="section">
    <div class="card">
        <div class="card-body">
            <div class="row table-responsive">
                <form action="{{ route('admin.information-disclosure.update', $informationDisclosureVn->nid) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $informationDisclosureVn->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="langcode">Lang code</label>
                        <textarea name="langcode" id="langcode" class="form-control @error('langcode') is-invalid @enderror" required>{{ old('langcode', $informationDisclosureVn->langcode) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div> --}}

                    
                       
                    {{-- <div class="row">
                        <div class="col-xs-3 col-sm-3 col-md-3">
                            <div class="form-group">
                                <strong for="language">Language</strong>
                                <select name="language" id="language" class="form-control">
                                    <option value="vi"  {{ old('language', $informationDisclosureVn->language) == 'vi' ? 'selected' : '' }}>Tiếng việt</option>
                                    <option value="en"  {{ old('language', $informationDisclosureVn->language) == 'vi' ? 'selected' : '' }} >English</option>
                                </select>
                            </div>
                        </div>
                    </div> --}}

                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12">
                            <div class="form-group">
                                <strong for="Link"  class="col-form-label">Link</strong> </br>
                                <strong for="URL"  class="col-form-label">URL</strong>
                                <input type="text" name="link_url" id="link_url" class="form-control @error('link_url') is-invalid @enderror" value="{{ old('link_url',$informationDisclosureVn->field_disclosure_link_uri) }}" required>
                                <span>{{ __('backend.url_note') }}</span></br>
                                <strong for="link_text">Link text</strong> 
                                <input type="text" name="link_text" id="link_text" class="form-control @error('link_text') is-invalid @enderror" value="{{ old('link_text',$informationDisclosureVn->field_disclosure_link_title) }}" required>
                                @error('link_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @error('link_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                        

                    <div class="row">
                        <div class="col-xs-3 col-sm-3 col-md-3">
                                @include('backend.components.form.render_form.input', [
                                    'required' => false,
                                    'label' =>  __('backend.created_date'),
                                    'name' => 'created_date',
                                    'class' => 'datetime-picker'
                                ])
                        </div>

                            <div class="col-xs-3 col-sm-3 col-md-3">
                                <div class="form-group">
                                    <strong for="document_type_category" class="col-form-label">{{ __('backend.document_type_category')}}</strong>
                                    <select name="document_type_category" id="document_type_category" class="form-control">
                                        <option value="1"  {{ old('document_type_category',$informationDisclosureVn->field_disclosure_categor_value) == '1' ? 'selected' : '' }}>Ad-hoc</option>
                                        <option value="2"  {{ old('document_type_category',$informationDisclosureVn->field_disclosure_categor_value) == '2' ? 'selected' : '' }} >Regular</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xs-3 col-sm-3 col-md-3">
                                <div class="form-group">
                                    <strong for="published_year"  class="col-form-label">{{ __('backend.published_year')}}</strong>
                                    <select name="published_year" id="published_year" class="form-control">
                                        @foreach(range(2014, 2031) as $year)
                                            <option value="{{ $year }}" {{ old('published_year',$informationDisclosureVn->field_disclosure_year) == $year ? 'selected' : '' }}>{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                    </div>

                       <div class="row">
                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <strong for="document_file"  class="col-form-label" >{{ __('backend.document_file')}}</strong> </br>
                                <strong for="add_a_new_file">{{ __('backend.add_a_new_file')}}</strong>
                                <div class="input-group">
                                    <input type="text" name="document_file" class="form-control" id="imageJs-document_file" placeholder="Image Tiếng Việt" value="" maxlength="200">
                                    <span class="input-group-btn">
                                    <a id="lfmDis" data-input="imageJs-document_file" data-preview="holder-document_file" data-modal="holderModal-document_file" class="btn btn-primary lfmDis ">
                                    <i class="fa fa-picture-o"></i> Choose
                                    </a>
                                    </span>
                                </div>
                                <div class="row gallery" data-bs-toggle="modal" data-bs-target="#singleFileInput-document_file">
                                    <div class="col-6 col-sm-6 col-lg-3 mt-2 mt-md-0 mb-md-0 mb-2">
                                        <a href="javascript:void(0)">
                                            <div id="holder-document_file" style="margin-top:15px;height:100%;">
                                            </div>
                                        </a>
                                    </div>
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
                        
                        <div class="row">
                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <strong for="email">Email</strong>
                                    <input type="text" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email',$informationDisclosureVn->field_social_media_email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <strong for="linkedin">LinkedIn</strong>
                                    <input type="text" name="linkedin" id="linkedin" class="form-control @error('linkedin') is-invalid @enderror" value="{{ old('linkedin',$informationDisclosureVn->field_social_media_linkedin) }}" required>
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <strong for="twitter">Twitter</strong>
                                    <input type="text" name="twitter" id="twitter" class="form-control @error('twitter') is-invalid @enderror" value="{{ old('twitter',$informationDisclosureVn->field_social_media_twitter) }}" required>
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-xs-6 col-sm-6 col-md-6">
                                <div class="form-group">
                                    <strong for="facebook">Facebook</strong>
                                    <input type="text" name="facebook" id="facebook" class="form-control @error('facebook') is-invalid @enderror" value="{{ old('facebook',$informationDisclosureVn->field_social_media_facebook) }}" required>
                                    @error('linkedin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                     

                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <strong for="fund_category" class="col-form-label">{{ __('backend.fund_category')}}</strong>
                                    <select name="fund_category" id="fund_category" class="form-control">
                                        <option value="DFVN"  {{ old('fund_category', $informationDisclosureVn->field_category_infomation_disclo) == 'DFVN' ? 'selected' : '' }}>DFVN</option>
                                        <option value="DFVN-CAF"  {{ old('fund_category', $informationDisclosureVn->field_category_infomation_disclo) == 'DFVN-CAF' ? 'selected' : '' }} >DFVN-CAF</option>
                                        <option value="DFVN-EMF"  {{ old('fund_category', $informationDisclosureVn->field_category_infomation_disclo) == 'DFVN-EMF' ? 'selected' : '' }} >DFVN-EMF</option>
                                        <option value="DFVN-FIX"  {{ old('fund_category', $informationDisclosureVn->field_category_infomation_disclo) == 'DFVN-FIX' ? 'selected' : '' }} >DFVN-FIX</option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <strong for="title">{{ __('backend.information_disclosure_search_link') }}</strong> </br>
                                    <strong for="URL"  class="col-form-label">URL</strong>
                                    <input type="text" name="info_link_url" id="info_link_url" class="form-control @error('info_link_url') is-invalid @enderror" value="{{ old('info_link_url', $informationDisclosureVn->field_information_disclosure_sea_uri) }}" required>
                                    <span>{{ __('backend.url_note') }}</span></br>
                                    <strong for="info_link_text">Link text</strong>
                                    <input type="text" name="info_link_text" id="info_link_text" class="form-control @error('info_link_text') is-invalid @enderror" value="{{ old('info_link_text', $informationDisclosureVn->field_information_disclosure_sea_title) }}" required>
                                    @error('info_link_url')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    @error('info_link_text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                                <!-- Checkbox để khóa form -->
                                <div class="form-group">
                                    <input type="checkbox" class="form-check-input" id="status-checkbox" name="status" value="1"  {{ old('status', $informationDisclosureVn->status) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="lock-checkbox">{{ __('backend.published') }}</label>
                                </div>
                        </div>

                        <div class="row">
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <strong>{{ __('backend.last_saved') }}</strong>
                                </div>
                            </div>
                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <strong>{{ __('backend.author') }} vt.luat</strong>
                                </div>
                            </div>

                            <div class="col-xs-12 col-sm-12 col-md-12">
                                <div class="form-group">
                                    <strong>{{ __('backend.revision_log_message') }}</strong> <br>
                                    <textarea  id="revision_log_message" name="revision_log_message" rows="4" cols="60" placeholder=""></textarea>
                                </div>
                            </div>
                        </div>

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

                        <div class="tab-content" id="pills-tabContent">

                            <div class="tab-pane fade active show" id="pills-vi" role="tabpanel" aria-labelledby="pills-vi-tab">

                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <strong for="title_vi">{{ __('backend.title') }}</strong>
                                            <input type="text" name="title_vi" id="title_vi" placeholder="Title Vn" class="form-control @error('title_vi') is-invalid @enderror" value="{{ old('title_vi', $informationDisclosureVn->title) }}" required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <strong class="col-form-label font-weight-bold">
                                        {{ __('backend.body_info_disclosure')}}
                                    </strong>
                                    <textarea class="editor-career" name="body_info_disclosure_vi">{{ old('body_info_disclosure',$informationDisclosureVn->field_body_info_disclosure_summary) }}</textarea>
                                </div>

                            </div>

                         
                            <div class="tab-pane fade" id="pills-en" role="tabpanel" aria-labelledby="pills-en-tab">
                               <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                        <div class="form-group">
                                            <strong for="title_en">{{ __('backend.title') }}</strong>
                                            <input type="text" name="title_en" id="title_en" placeholder="Title Ennglish" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en', $informationDisclosureEn->title) }}" required>
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <strong class="col-form-label font-weight-bold">
                                        {{ __('backend.body_info_disclosure')}}
                                    </strong>
                                    <textarea class="editor-career" name="body_info_disclosure_en">{{ old('body_info_disclosure',$informationDisclosureEn->field_body_info_disclosure_summary) }}</textarea>
                                </div>

                            </div>
                    
                        </div>

                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('admin.information-disclosure.index') }}" class="btn btn-secondary">Cancel</a>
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