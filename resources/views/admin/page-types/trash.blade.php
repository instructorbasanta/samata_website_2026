@extends('adminlte::page')

@section('title', 'Page Types Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Page Types Trash</h1>
        <div>
            <a href="{{ route('admin.page-types.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Page Types
            </a>
            @can('isAdmin')
                @if ($pageTypes->total() > 0)
                    <form action="{{ route('admin.page-types.empty-trash') }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Permanently delete ALL items in the trash? This cannot be undone.');">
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
            <form method="GET" action="{{ route('admin.page-types.trash') }}">
                <div class="input-group input-group-sm" style="width: 300px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title or slug">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.page-types.trash') }}" class="btn btn-default">Reset</a>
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
                    <th>Title</th>
                    <th>Slug</th>
                    <th style="width: 160px;">Deleted At</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($pageTypes as $pageType)
                    <tr>
                        <td>{{ $pageTypes->firstItem() + $loop->index }}</td>
                        <td>{{ $pageType->title }}</td>
                        <td><code>{{ $pageType->slug }}</code></td>
                        <td>{{ $pageType->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.page-types.restore', $pageType->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this page type?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            @can('isAdmin')
                                <form action="{{ route('admin.page-types.force-delete', $pageType->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Permanently delete this page type? This cannot be undone.');">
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
                        <td colspan="5" class="text-center text-muted py-4">
                            <i class="fas fa-trash-alt fa-2x mb-2 d-block"></i>
                            The trash is empty.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($pageTypes->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $pageTypes->links() }}</div>
            </div>
        @endif
    </div>
@stop
