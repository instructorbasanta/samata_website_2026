@extends('adminlte::page')

@section('title', 'Add Gallery Type')

@section('content_header')
    <h1>Add Gallery Type</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Gallery Type Details</h3></div>
                <form action="{{ route('admin.gallery-types.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.gallery-types._form')
                </form>
            </div>
        </div>
    </div>
@stop
