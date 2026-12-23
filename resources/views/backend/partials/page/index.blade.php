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
            <div class="card-body">
                <div class="row table-responsive">
                    @include('backend.components.datatable.index', ['configJson' => $configJson, 'config' => $config])
                </div>
            </div>
        </div>

    </section>

@endsection
