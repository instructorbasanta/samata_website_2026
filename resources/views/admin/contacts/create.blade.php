@extends('adminlte::page')

@section('title', 'Add Course')

@section('content_header')
    <h1>Add Course</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Course Details</h3></div>
                <form action="{{ route('admin.courses.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.courses._form')
                </form>
            </div>
        </div>
    </div>
@stop
