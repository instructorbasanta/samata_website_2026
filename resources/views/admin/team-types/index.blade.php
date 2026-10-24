@extends('adminlte::page')

@section('title', 'Team Types')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Team Types</h1>
        <div>
            <a href="{{ route('admin.team-types.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.team-types.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Team Type
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.team-types.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2" placeholder="Search title or slug"
                       style="width: 260px;">
                <select name="status" class="form-control form-control-sm mr-2">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.team-types.index') }}" class="btn btn-sm btn-default">Reset</a>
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
                    <th>Slug</th>
                    <th style="width: 80px;">Rank</th>
                    <th style="width: 90px;">Status</th>
                    <th style="width: 160px;">Updated</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($teamTypes as $teamType)
                    <tr>
                        <td>{{ $teamTypes->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($teamType->image_url)
                                <img src="{{ $teamType->image_url }}" alt="{{ $teamType->title }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $teamType->title }}</td>
                        <td><code>{{ $teamType->slug }}</code></td>
                        <td>{{ $teamType->display_rank }}</td>
                        <td>
                            @if ($teamType->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $teamType->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.team-types.show', $teamType) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.team-types.edit', $teamType) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.team-types.destroy', $teamType) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this team type to trash?');">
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
                        <td colspan="8" class="text-center text-muted py-4">No team types found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($teamTypes->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $teamTypes->links() }}</div>
            </div>
        @endif
    </div>
@stop
