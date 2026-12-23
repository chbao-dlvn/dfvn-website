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
                <div class="float-start float-lg-end">
                    <a class="btn btn-success" href="{{ route('admin.caf-fund-document.create') }}">Tạo mới Tài liệu quỹ CAF</a>
                </div>
            </div>
        </div>
    </div>

    @include('backend.components.alert.index')

    <section class="section">
        <div class="card">
            <div class="card-body">
                <div class="row table-responsive">
                    {{-- @include('backend.components.datatable.index', ['configJson' => $configJson, 'config' => $config]) --}}
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Node Id</th>
                                <th>{{ __('backend.title') }}</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cafFundDocuments as $cafFundDocument)
                            <tr>
                                <td>{{ $cafFundDocument->nid }}</td>
                                <td>{{ $cafFundDocument->title }}</td>
                                <td>
                                    <a href="{{ route('admin.caf-fund-document.show', $cafFundDocument->nid) . '?lang=' .  $cafFundDocument->langcode }}" class="btn btn-primary btn-sm">View</a>
                                    <a href="{{ route('admin.caf-fund-document.history', $cafFundDocument->nid) . '?lang=' .  $cafFundDocument->langcode }}" class="btn btn-light-danger btn-sm">History</a>
                                    <a href="{{ route('admin.caf-fund-document.edit', $cafFundDocument->nid) . '?lang=' .  $cafFundDocument->langcode }}" class="btn btn-info btn-sm">Edit</a>
                                    <!--
                                    <form action="{{ route('admin.caf-fund-document.destroy', $cafFundDocument->nid) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                                    </form>
                                    -->
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Pagination Links -->
                    <div class="d-flex justify-content-center">
                        {{ $cafFundDocuments->appends(['lang' =>  $lang])->links('pagination::bootstrap-4')  }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        // jQuery: Submit the form when select box value changes
        $('#lang_option').on('change', function() {
            $('#form_lang_option').submit();
        });
    </script>
@endsection
