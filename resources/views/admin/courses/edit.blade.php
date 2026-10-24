@extends('adminlte::page')

@section('title', 'Edit Course')

@section('content_header')
    <h1>Edit Course</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $course->title }}</h3></div>
                <form action="{{ route('admin.courses.update', $course) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.courses._form')
                </form>
            </div>
        </div>
    </div>
@stop
