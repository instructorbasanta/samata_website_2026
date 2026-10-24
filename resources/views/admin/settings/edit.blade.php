@extends('adminlte::page')

@section('title', 'Edit Setting')

@section('content_header')
    <h1>Edit Setting</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $setting->title }}</h3></div>
                <form action="{{ route('admin.settings.update', $setting) }}" method="POST">
                    @method('PUT')
                    @include('admin.settings._form')
                </form>
            </div>
        </div>
    </div>
@stop
