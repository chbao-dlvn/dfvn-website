@extends('backend.layouts.app')
@section('title', __('Log Detail'))

@section('content')
    <iframe src="{{ url('/'.config('app.route-backend').'/log-viewer/logs') }}" style="width: 100%; height: 700px; overflow: hidden; border: none;"></iframe>
@endsection