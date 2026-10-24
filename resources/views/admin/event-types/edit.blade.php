@extends('adminlte::page')

@section('title', 'Edit Event Type')

@section('content_header')
    <h1>Edit Event Type</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $eventType->title }}</h3></div>
                <form action="{{ route('admin.event-types.update', $eventType) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.event-types._form')
                </form>
            </div>
        </div>
    </div>
@stop
