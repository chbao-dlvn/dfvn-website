@extends('backend.layouts.app')
@section('title', __('Media'))

@section('content')
    <iframe src="{{ url('/'.config('app.route-backend').'/media-filemanager') }}" style="width: 100%; height: 700px; overflow: hidden; border: none;"></iframe>
@endsection