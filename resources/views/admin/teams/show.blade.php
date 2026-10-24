@extends('adminlte::page')

@section('title', 'Team Member Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Team Member Details</h1>
        <div>
            <a href="{{ $team->trashed() ? route('admin.teams.trash') : route('admin.teams.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($team->trashed())
                <form action="{{ route('admin.teams.restore', $team->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this team member?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.teams.edit', $team) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.teams.destroy', $team) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this team member to trash?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Move to Trash
                    </button>
                </form>
            @endif
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    @if ($team->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This team member is in the trash (deleted {{ $team->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($team->feature_image_url)
                        <img src="{{ $team->feature_image_url }}" alt="{{ $team->name }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-user fa-3x mb-2 d-block"></i> No photo
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-1">{{ $team->name }}</h3>
                    <p class="text-muted mb-3">{{ $team->designation }}</p>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 190px;">Team Type</th>
                            <td>
                                @if ($team->teamType)
                                    {{ $team->teamType->title }}
                                    @if ($team->teamType->trashed())
                                        <span class="badge badge-warning">in trash</span>
                                    @elseif (! $team->teamType->status)
                                        <span class="badge badge-secondary">inactive</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Academic Qualification</th>
                            <td>{{ $team->academic_qualification ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Display Rank</th>
                            <td>{{ $team->display_rank }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($team->status)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($team->short_description)
                                    {!! nl2br(e($team->short_description)) !!}
                                @else
                                    <span class="text-muted">No short description.</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>
            <h5>Description / Profile</h5>
            @if ($team->description)
                <div>{!! nl2br(e($team->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $team->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $team->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($team->updater)
                        Last updated by <strong>{{ $team->updater->name }}</strong>
                        on {{ $team->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
