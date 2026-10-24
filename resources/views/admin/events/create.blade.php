@extends('adminlte::page')

@section('title', 'Add Event')

@section('content_header')
    <h1>Add Event</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Event Details</h3></div>
                <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.events._form')
                </form>
            </div>
        </div>
    </div>
@stop
