@extends('adminlte::page')

@section('title', 'Add Setting')

@section('content_header')
    <h1>Add Setting</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Setting Details</h3></div>
                <form action="{{ route('admin.settings.store') }}" method="POST">
                    @include('admin.settings._form')
                </form>
            </div>
        </div>
    </div>
@stop
