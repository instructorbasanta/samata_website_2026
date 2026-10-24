@extends('adminlte::page')

@section('title', 'Add Team Member')

@section('content_header')
    <h1>Add Team Member</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header"><h3 class="card-title">Team Member Details</h3></div>
                <form action="{{ route('admin.teams.store') }}" method="POST" enctype="multipart/form-data">
                    @include('admin.teams._form')
                </form>
            </div>
        </div>
    </div>
@stop
