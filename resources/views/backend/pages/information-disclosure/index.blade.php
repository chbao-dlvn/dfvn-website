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


<section class="section">
    <div class="card">
        <div class="float-start float-lg-end">
        <a class="btn btn-success" href="{{ route('admin.information-disclosure.create') }}">Create informationdisclosure</a>
{{-- 
        <form id="form_lang_option" action="{{ route('admin.information-disclosure.change-lang') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="lang_option" class="form-label">Choose an language</label>
                <select name="lang_option" id="lang_option" class="form-select">
                    <option value="">-- Select an option --</option>

                    <option value="vi"  {{ old('lang_option') == 'vi' ? 'selected' : '' }} >Viet Nam</option>
                    <option value="en"  {{ old('lang_option') == 'en' ? 'selected' : '' }} >English</option>
                    
                </select>
                @error('lang_option')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form> --}}

    </div>
        <div class="card-body">
            
            <div class="row table-responsive">
                {{-- @include('backend.components.datatable.index', ['configJson' => $configJson, 'config' => $config]) --}}
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Node Id</th>
                            <th>{{ __('backend.title') }}</th>
                            {{-- <th>Lang code</th> --}}
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($informationDisclosures as $informationDisclosure)
                            <tr>
                                <td>{{ $informationDisclosure->nid }}</td>
                                <td>{{ $informationDisclosure->title }}</td>
                                {{-- <td>{{ $informationDisclosure->langcode }}</td> --}}
                                <td>
                                    <a href="{{ route('admin.information-disclosure.edit', $informationDisclosure->nid) . '?lang=' .  $informationDisclosure->langcode }}" class="btn btn-warning btn-sm">Edit</a>
                                    {{-- <a href="{{ route('admin.information-disclosure.create') }}" class="btn btn-primary btn-sm">View</a> --}}
                                    <form action="{{ route('admin.information-disclosure.destroy', $informationDisclosure->nid) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination Links -->
                <div class="d-flex justify-content-center">
                    {{ $informationDisclosures->appends(['lang' =>  $lang])->links('pagination::bootstrap-4')  }}
                </div>


            </div>
        </div>
    </div>

</section>

@endsection


@section('js')
<script>
        // jQuery: Submit the form when select box value changes
        $('#lang_option').on('change', function () {
            $('#form_lang_option').submit();
        });
    </script>
@endsection
