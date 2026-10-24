@extends('adminlte::page')

@section('title', 'Team Members Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Team Members Trash</h1>
        <div>
            <a href="{{ route('admin.teams.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Team Members
            </a>
            @can('isAdmin')
                @if ($teams->total() > 0)
                    <form action="{{ route('admin.teams.empty-trash') }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Permanently delete ALL items in the trash, including their photos? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-fire"></i> Empty Trash
                        </button>
                    </form>
                @endif
            @endcan
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.teams.trash') }}">
                <div class="input-group input-group-sm" style="width: 320px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search name or designation">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.teams.trash') }}" class="btn btn-default">Reset</a>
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
                    <th style="width: 80px;">Photo</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Team Type</th>
                    <th style="width: 160px;">Deleted At</th>
                    <th style="width: 180px;">Actions</th>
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
                        <td>{{ $team->name }}</td>
                        <td>{{ $team->designation }}</td>
                        <td>
                            {{ $team->teamType?->title ?? '-' }}
                            @if ($team->teamType?->trashed())
                                <span class="badge badge-warning">in trash</span>
                            @endif
                        </td>
                        <td>{{ $team->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.teams.show', $team->id) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>

                            <form action="{{ route('admin.teams.restore', $team->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this team member?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            @can('isAdmin')
                                <form action="{{ route('admin.teams.force-delete', $team->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Permanently delete this team member and their photo? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete permanently">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            <i class="fas fa-trash-alt fa-2x mb-2 d-block"></i>
                            The trash is empty.
                        </td>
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
