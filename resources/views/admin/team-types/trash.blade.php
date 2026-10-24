@extends('adminlte::page')

@section('title', 'Team Types Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Team Types Trash</h1>
        <div>
            <a href="{{ route('admin.team-types.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Team Types
            </a>
            @can('isAdmin')
                @if ($teamTypes->total() > 0)
                    <form action="{{ route('admin.team-types.empty-trash') }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Permanently delete ALL items in the trash, including their images? This cannot be undone.');">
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
            <form method="GET" action="{{ route('admin.team-types.trash') }}">
                <div class="input-group input-group-sm" style="width: 300px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title or slug">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.team-types.trash') }}" class="btn btn-default">Reset</a>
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
                    <th style="width: 160px;">Deleted At</th>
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
                        <td>{{ $teamType->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.team-types.show', $teamType->id) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.team-types.restore', $teamType->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this team type?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            @can('isAdmin')
                                <form action="{{ route('admin.team-types.force-delete', $teamType->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Permanently delete this team type and its image? This cannot be undone.');">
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
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-trash-alt fa-2x mb-2 d-block"></i>
                            The trash is empty.
                        </td>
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
