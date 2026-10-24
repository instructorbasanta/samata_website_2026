@extends('adminlte::page')

@section('title', 'Event Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Event Details</h1>
        <div>
            <a href="{{ $event->trashed() ? route('admin.events.trash') : route('admin.events.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($event->trashed())
                <form action="{{ route('admin.events.restore', $event->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this event?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.events.destroy', $event) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this event to trash?');">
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

    @if ($event->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This event is in the trash (deleted {{ $event->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($event->feature_image_url)
                        <img src="{{ $event->feature_image_url }}" alt="{{ $event->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No image
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-3">{{ $event->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 170px;">Event Type</th>
                            <td>
                                @if ($event->eventType)
                                    {{ $event->eventType->title }}
                                    @if ($event->eventType->trashed())
                                        <span class="badge badge-warning">in trash</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td><i class="far fa-calendar-alt text-muted"></i> {{ $event->date_range }}</td>
                        </tr>
                        <tr>
                            <th>Time</th>
                            <td><i class="far fa-clock text-muted"></i> {{ $event->time_range }}</td>
                        </tr>
                        <tr>
                            <th>Location</th>
                            <td><i class="fas fa-map-marker-alt text-muted"></i> {{ $event->location }}</td>
                        </tr>
                        <tr>
                            <th>Schedule</th>
                            <td>
                                @if ($event->period === 'upcoming')
                                    <span class="badge badge-info">Upcoming</span>
                                @elseif ($event->period === 'ongoing')
                                    <span class="badge badge-success">Ongoing</span>
                                @else
                                    <span class="badge badge-secondary">Past</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td><code>{{ $event->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Display Rank</th>
                            <td>{{ $event->display_rank }}</td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($event->short_description)
                                    {!! nl2br(e($event->short_description)) !!}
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
            @if ($event->description)
                <div>{!! nl2br(e($event->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $event->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $event->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($event->updater)
                        Last updated by <strong>{{ $event->updater->name }}</strong>
                        on {{ $event->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
