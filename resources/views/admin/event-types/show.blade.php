@extends('adminlte::page')

@section('title', 'Event Type Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Event Type Details</h1>
        <div>
            <a href="{{ $eventType->trashed() ? route('admin.event-types.trash') : route('admin.event-types.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($eventType->trashed())
                <form action="{{ route('admin.event-types.restore', $eventType->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this event type?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.event-types.edit', $eventType) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.event-types.destroy', $eventType) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this event type to trash?');">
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

    @if ($eventType->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This event type is in the trash (deleted {{ $eventType->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($eventType->feature_image_url)
                        <img src="{{ $eventType->feature_image_url }}" alt="{{ $eventType->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No image
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-3">{{ $eventType->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 160px;">Slug</th>
                            <td><code>{{ $eventType->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Display Rank</th>
                            <td>{{ $eventType->display_rank }}</td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($eventType->short_description)
                                    {!! nl2br(e($eventType->short_description)) !!}
                                @else
                                    <span class="text-muted">No short description.</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>
            <h5>Description</h5>
            @if ($eventType->description)
                <div>{!! nl2br(e($eventType->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $eventType->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $eventType->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($eventType->updater)
                        Last updated by <strong>{{ $eventType->updater->name }}</strong>
                        on {{ $eventType->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
