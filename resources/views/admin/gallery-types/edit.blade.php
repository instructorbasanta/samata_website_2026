@extends('adminlte::page')

@section('title', 'Edit Gallery Type')

@section('content_header')
    <h1>Edit Gallery Type</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $galleryType->title }}</h3></div>
                <form action="{{ route('admin.gallery-types.update', $galleryType) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.gallery-types._form')
                </form>
            </div>
        </div>
    </div>
@stop
