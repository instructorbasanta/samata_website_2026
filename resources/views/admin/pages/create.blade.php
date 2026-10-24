@extends('adminlte::page')

@section('title', 'Add Page')

@section('content_header')
    <h1>Add Page</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Page Details</h3></div>
                <form action="{{ route('admin.pages.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.pages._form')
                </form>
            </div>
        </div>
    </div>
@stop
