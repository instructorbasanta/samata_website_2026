@extends('adminlte::page')

@section('title', 'Add Page Type')

@section('content_header')
    <h1>Add Page Type</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Page Type Details</h3></div>
                <form action="{{ route('admin.page-types.store') }}" method="POST">
                    @include('admin.page-types._form')
                </form>
            </div>
        </div>
    </div>
@stop
