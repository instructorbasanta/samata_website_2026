@extends('adminlte::page')

@section('title', 'Add Course Level')

@section('content_header')
    <h1>Add Course Level</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Course Level Details</h3></div>
                <form action="{{ route('admin.course-levels.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.course-levels._form')
                </form>
            </div>
        </div>
    </div>
@stop
