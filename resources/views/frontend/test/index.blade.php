@extends('layouts.app')
@section('title', 'Newss || Daiichi')
@section('description', 'Daiichi')
@section('content')
    @vite([
    'resources/frontend/sass/page/home.scss'
    ])
    @if($errors->any())
        @include('layouts/common/modal-error', ['error' => $errors->first()])
    @endif
    <div class="container page-home" style="margin-top: 200px">
        <div class="row justify-content-center">
            <div class="col-md-12 p-0 mt-5">

{{--                <h1>Counter</h1>--}}
{{--                @livewireStyles--}}
{{--                <livewire:counter-test />--}}
{{--                @livewireScripts--}}

{{--                <p>{{ session('status') }} </p>--}}
{{--                <p>set key {{ setCached('db_query', '123', 10) }} </p>--}}
{{--                <p>get key {{ getCached('db_query') }} </p>--}}
{{--                @if(isset($data))--}}

{{--                    @foreach ($data as $article)--}}

{{--                    <h3>{!! highlight($article->description, $search) !!}</h3>--}}

{{--                    @endforeach--}}
{{--                @endif--}}

{{--                <script>--}}
{{--                    {!! getSetting('global_title') !!}--}}
{{--                </script>--}}
{{--                {{$string}}--}}
{{--                auto ===>  {!! getSettingEdit('random') !!}  <==== <br>--}}
{{--                <br>--}}
{{--                global_script {!! getSettingEdit('global_script') !!} <br>--}}
{{--                {!! getSetting('global_title') !!}--}}
{{--                {!! getSettingEdit('global_title') !!}--}}
{{--                {!! getSettingEdit('global_favicon', ['class' => 'custom']) !!}--}}
{{--                {!! getSettingEdit('global_keywork') !!}--}}
{{--                {!! getSettingEdit('global_description') !!}--}}


            </div>
        </div>
    </div>
    <style>
        .custom{
            width: 100px;
        }
    </style>
@endsection
