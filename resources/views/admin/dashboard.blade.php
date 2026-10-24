@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-info-box title="Logged in as" text="{{ auth()->user()->name }}"
                                 icon="fas fa-user" theme="primary"/>
        </div>
        <div class="col-md-4">
            <x-adminlte-info-box title="Role" text="{{ ucfirst(auth()->user()->role) }}"
                                 icon="fas fa-user-shield" theme="success"/>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            Welcome to the Samata School admin panel.
        </div>
    </div>
@stop
