@extends('adminlte::page')

@section('title', 'Edit Course Level')

@section('content_header')
    <h1>Edit Course Level</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $courseLevel->title }}</h3></div>
                <form action="{{ route('admin.course-levels.update', $courseLevel) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.course-levels._form')
                </form>
            </div>
        </div>
    </div>
@stop
