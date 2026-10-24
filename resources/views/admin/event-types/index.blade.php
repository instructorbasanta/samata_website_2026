@extends('adminlte::page')

@section('title', 'Event Types')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Event Types</h1>
        <div>
            <a href="{{ route('admin.event-types.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.event-types.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Event Type
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.event-types.index') }}">
                <div class="input-group input-group-sm" style="width: 320px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title or slug">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.event-types.index') }}" class="btn btn-default">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 80px;">Image</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th style="width: 80px;">Rank</th>
                    <th style="width: 160px;">Updated</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($eventTypes as $eventType)
                    <tr>
                        <td>{{ $eventTypes->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($eventType->feature_image_url)
                                <img src="{{ $eventType->feature_image_url }}" alt="{{ $eventType->title }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.event-types.show', $eventType) }}">{{ $eventType->title }}</a>
                        </td>
                        <td><code>{{ $eventType->slug }}</code></td>
                        <td>{{ $eventType->display_rank }}</td>
                        <td>{{ $eventType->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.event-types.show', $eventType) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.event-types.edit', $eventType) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.event-types.destroy', $eventType) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this event type to trash?');">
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
                        <td colspan="7" class="text-center text-muted py-4">No event types found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($eventTypes->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $eventTypes->links() }}</div>
            </div>
        @endif
    </div>
@stop
