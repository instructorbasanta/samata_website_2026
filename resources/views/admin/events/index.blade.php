@extends('adminlte::page')

@section('title', 'Events')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Events</h1>
        <div>
            <a href="{{ route('admin.events.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Event
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.events.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1"
                       placeholder="Search title, slug or location"
                       style="width: 260px;">
                <select name="event_type_id" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All event types</option>
                    @foreach ($filterTypes as $type)
                        <option value="{{ $type->id }}" {{ (string) request('event_type_id') === (string) $type->id ? 'selected' : '' }}>
                            {{ $type->title }}
                        </option>
                    @endforeach
                </select>
                <select name="period" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All dates</option>
                    <option value="upcoming" {{ request('period') === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    <option value="ongoing"  {{ request('period') === 'ongoing'  ? 'selected' : '' }}>Ongoing</option>
                    <option value="past"     {{ request('period') === 'past'     ? 'selected' : '' }}>Past</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1 mb-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || request('event_type_id') || request('period'))
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-default mb-1">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 80px;">Image</th>
                    <th>Title</th>
                    <th>Event Type</th>
                    <th>When</th>
                    <th>Location</th>
                    <th style="width: 70px;">Rank</th>
                    <th style="width: 100px;">Schedule</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>{{ $events->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($event->feature_image_url)
                                <img src="{{ $event->feature_image_url }}" alt="{{ $event->title }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.events.show', $event) }}">{{ $event->title }}</a>
                        </td>
                        <td>
                            {{ $event->eventType?->title ?? '-' }}
                            @if ($event->eventType?->trashed())
                                <span class="badge badge-warning">in trash</span>
                            @endif
                        </td>
                        <td>
                            {{ $event->date_range }}<br>
                            <small class="text-muted">{{ $event->time_range }}</small>
                        </td>
                        <td>{{ $event->location }}</td>
                        <td>{{ $event->display_rank }}</td>
                        <td>
                            @if ($event->period === 'upcoming')
                                <span class="badge badge-info">Upcoming</span>
                            @elseif ($event->period === 'ongoing')
                                <span class="badge badge-success">Ongoing</span>
                            @else
                                <span class="badge badge-secondary">Past</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.events.show', $event) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.events.edit', $event) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.events.destroy', $event) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this event to trash?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Move to trash">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No events found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($events->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $events->links() }}</div>
            </div>
        @endif
    </div>
@stop
