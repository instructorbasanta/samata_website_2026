@extends('adminlte::page')

@section('title', 'Add Photo')

@section('content_header')
    <h1>Add Photo</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Photo Details</h3></div>
                <form action="{{ route('admin.photos.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.photos._form')
                </form>
            </div>
        </div>
    </div>
@stop
