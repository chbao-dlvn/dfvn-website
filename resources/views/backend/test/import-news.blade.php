
@extends('backend.layouts.app')

@section('title', __('Product'))

@section('content')
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tool import content old</h3>
                <p class="text-subtitle text-muted">Tool import</p>
            </div>
        </div>
    </div>

    @include('backend.components.alert.index')

    <form action="{{ route('admin.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" class="form-control">
        <br>
        <button class="btn btn-success">Import Data</button>
    </form>



@endsection
