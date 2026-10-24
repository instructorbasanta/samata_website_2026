@extends('adminlte::page')

@section('title', 'Edit Team Type')

@section('content_header')
    <h1>Edit Team Type</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $teamType->title }}</h3></div>
                <form action="{{ route('admin.team-types.update', $teamType) }}" method="POST" enctype="multipart/form-data">
                    @method('PUT')
                    @include('admin.team-types._form')
                </form>
            </div>
        </div>
    </div>
@stop
