@extends('layouts.app')
@section('title', 'Promotion || Daiichi')
@section('description', 'Daiichi')
@section('content')
    @vite([
    'resources/frontend/sass/page/home.scss'
    ])
    @if($errors->any())
        @include('layouts/common/modal-error', ['error' => $errors->first()])
    @endif
    <div class="container-fluid page-home">
        <div class="row justify-content-center">
            <div class="col-md-12 p-0">
                <p>Promotion</p>
            </div>
        </div>
    </div>
@endsection
