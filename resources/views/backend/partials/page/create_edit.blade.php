@extends('backend.layouts.app')

@section('title', __("$titlePrefix"))

@section('content')

<section id="horizontal-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">{{ $title.' '.$titlePrefix  }}</h4>
                    @if(!isset($btnBack) || $btnBack)
                    <div class="pull-right">
                        <a class="btn btn-primary" href="{{ route("admin.$routePage.index") }}"> Back</a>
                    </div>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row">

                        @include('backend.components.alert.index')

                        @include('backend.components.alert.error')

                        @include("backend.partials.page.form")
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
