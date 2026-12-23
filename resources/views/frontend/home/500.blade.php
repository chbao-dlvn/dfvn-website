@extends('layouts.app')
@section('title',  getSetting('500_title', ['value' => ' Page 500']) )
@section('description', getSetting('500_description', ['value' => ' Page 500']))
@section('keyword',getSetting('500_keyword', ['value' => ' Page 500']))
@section('image', getSetting('500_image', ['value' => env('APP_URL').'/storage/photos/1/place-holder.jpg']))

@section('styles')
    @vite([
        'resources/frontend/sass/page/404.scss',
    ])
@endsection

@section('content')
    <section class="sec-1">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-8 col-lg-5 text-center">
                    @include('frontend.components.lazay.image',[
                        'class' => 'img-fluid',
                        'alt' => 'page 404',
                        'src' => Vite::asset('resources/frontend/images/common/system500.png')
                    ])

                    <p class="title">{!! getSettingEdit('500_sec1_title',['value' => 'Hệ thống đang bị lỗi.']) !!}</p>
                    <p class="desc">{!! getSettingEdit('500_sec1_desc', ['value' => 'Quý khách vui lòng chờ trong giây lát hoặc truy cập lại sau.']) !!}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
