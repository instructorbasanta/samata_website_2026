@extends('adminlte::page')

@section('title', 'Add Video')

@section('content_header')
    <h1>Add Video</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Video Details</h3></div>
                <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.videos._form')
                </form>
            </div>
        </div>
    </div>
@stop
