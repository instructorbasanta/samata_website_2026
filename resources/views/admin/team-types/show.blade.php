@extends('adminlte::page')

@section('title', 'Team Type Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Team Type Details</h1>
        <div>
            <a href="{{ $teamType->trashed() ? route('admin.team-types.trash') : route('admin.team-types.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($teamType->trashed())
                <form action="{{ route('admin.team-types.restore', $teamType->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this team type?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.team-types.edit', $teamType) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.team-types.destroy', $teamType) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this team type to trash?');">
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

    @if ($teamType->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This team type is in the trash (deleted {{ $teamType->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($teamType->image_url)
                        <img src="{{ $teamType->image_url }}" alt="{{ $teamType->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No image
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-3">{{ $teamType->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 160px;">Slug</th>
                            <td><code>{{ $teamType->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Display Rank</th>
                            <td>{{ $teamType->display_rank }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($teamType->status)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>
                                @if ($teamType->description)
                                    {!! nl2br(e($teamType->description)) !!}
                                @else
                                    <span class="text-muted">No description.</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $teamType->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $teamType->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($teamType->updater)
                        Last updated by <strong>{{ $teamType->updater->name }}</strong>
                        on {{ $teamType->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
