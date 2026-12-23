@extends('backend.layouts.app')

@section('title', __("$titlePrefix"))

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2> Show {{$descriptionPage}}</h2>
            </div>
            <div class="pull-right">
                <a class="btn btn-primary" href="{{ route("admin.$routePage.index") }}"> Back</a>
            </div>
        </div>
    </div>

    @include('backend.components.list.index',['data' => ${camelcase($routePage)}])

@endsection
