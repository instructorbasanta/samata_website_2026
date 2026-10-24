@extends('adminlte::page')

@section('title', 'Team Members')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Team Members</h1>
        <div>
            <a href="{{ route('admin.teams.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.teams.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Team Member
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.teams.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1"
                       placeholder="Search name, designation or qualification"
                       style="width: 300px;">
                <select name="team_type_id" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All team types</option>
                    @foreach ($filterTypes as $type)
                        <option value="{{ $type->id }}" {{ (string) request('team_type_id') === (string) $type->id ? 'selected' : '' }}>
                            {{ $type->title }}
                        </option>
                    @endforeach
                </select>
                <select name="status" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1 mb-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || request('team_type_id') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.teams.index') }}" class="btn btn-sm btn-default mb-1">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 80px;">Photo</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Team Type</th>
                    <th style="width: 70px;">Rank</th>
                    <th style="width: 90px;">Status</th>
                    <th style="width: 150px;">Updated</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($teams as $team)
                    <tr>
                        <td>{{ $teams->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($team->feature_image_url)
                                <img src="{{ $team->feature_image_url }}" alt="{{ $team->name }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.teams.show', $team) }}">{{ $team->name }}</a>
                        </td>
                        <td>{{ $team->designation }}</td>
                        <td>
                            {{ $team->teamType?->title ?? '-' }}
                            @if ($team->teamType?->trashed())
                                <span class="badge badge-warning">in trash</span>
                            @endif
                        </td>
                        <td>{{ $team->display_rank }}</td>
                        <td>
                            @if ($team->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $team->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.teams.show', $team) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.teams.edit', $team) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.teams.destroy', $team) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this team member to trash?');">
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
                        <td colspan="9" class="text-center text-muted py-4">No team members found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($teams->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $teams->links() }}</div>
            </div>
        @endif
    </div>
@stop
