@extends('backend.layouts.app')
@section('title', __('Logs'))

@section('content')
    <iframe src="{{ url('/'.config('app.route-backend').'/log-viewer') }}" style="width: 100%; height: 700px; overflow: hidden; border: none;"></iframe>
@endsection