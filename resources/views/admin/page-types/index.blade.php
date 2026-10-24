@extends('adminlte::page')

@section('title', 'Page Types')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Page Types</h1>
        <div>
            <a href="{{ route('admin.page-types.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.page-types.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Page Type
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.page-types.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2" placeholder="Search title or slug"
                       style="width: 260px;">
                <select name="status" class="form-control form-control-sm mr-2">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || request('status') !== null && request('status') !== '')
                    <a href="{{ route('admin.page-types.index') }}" class="btn btn-sm btn-default">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <th style="width: 90px;">Status</th>
                    <th style="width: 160px;">Updated</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($pageTypes as $pageType)
                    <tr>
                        <td>{{ $pageTypes->firstItem() + $loop->index }}</td>
                        <td>{{ $pageType->title }}</td>
                        <td><code>{{ $pageType->slug }}</code></td>
                        <td>
                            @if ($pageType->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $pageType->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.page-types.edit', $pageType) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.page-types.destroy', $pageType) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this page type to trash?');">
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
                        <td colspan="6" class="text-center text-muted py-4">No page types found.</td>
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
