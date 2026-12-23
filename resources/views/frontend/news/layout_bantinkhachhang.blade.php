@extends('layouts.app')
@section('title',  $page->seo_title ?? $page->name ?? 'Daiichi Việt Nam' )
@section('description', $page->seo_description ?? 'Daiichi Việt Nam')
@section('keyword', $page->seo_keywords ?? 'Daiichi Việt Nam')
@section('image',  (!empty($page->image) and $page->image != 'null') ? env('APP_URL').$page->image : env('APP_URL').'/storage/photos/1/place-holder.jpg')

<style>
    .swap-btkh {
        margin-top: 120px;
    }
    .swap-btkh a {
        color: #D2A143 !important;
    }
    @media screen and (max-width: 991px){
        .swap-btkh {
            margin-top: 0;
        }
        main {
            margin-top: 118px !important;
        }
    }
    @media screen and (max-width: 500px){
        .swap-btkh {
            margin-top: 0;
        }
        main {
            margin-top: 71px !important;
        }
    }
</style>
@section('content')
    <div class="swap-btkh">
        <div class="article-content">
            {!! $page->description??'' !!}
        </div>
    </div>
@endsection
