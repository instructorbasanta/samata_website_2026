@extends('adminlte::page')

@section('title', 'Edit Team Member')

@section('content_header')
    <h1>Edit Team Member</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $team->name }}</h3></div>
                <form action="{{ route('admin.teams.update', $team) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.teams._form')
                </form>
            </div>
        </div>
    </div>
@stop
