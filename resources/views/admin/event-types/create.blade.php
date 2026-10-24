@extends('adminlte::page')

@section('title', 'Add Event Type')

@section('content_header')
    <h1>Add Event Type</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Event Type Details</h3></div>
                <form action="{{ route('admin.event-types.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.event-types._form')
                </form>
            </div>
        </div>
    </div>
@stop
