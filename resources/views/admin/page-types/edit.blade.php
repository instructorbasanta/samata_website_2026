@extends('adminlte::page')

@section('title', 'Edit Page Type')

@section('content_header')
    <h1>Edit Page Type</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Edit: {{ $pageType->title }}</h3></div>
                <form action="{{ route('admin.page-types.update', $pageType) }}" method="POST">
                    @method('PUT')
                    @include('admin.page-types._form')
                </form>
            </div>
        </div>
    </div>
@stop
