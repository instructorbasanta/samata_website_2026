@extends('adminlte::page')

@section('title', 'Pages')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Pages</h1>
        <div>
            <a href="{{ route('admin.pages.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Page
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.pages.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1" placeholder="Search title or slug"
                       style="width: 240px;">
                <select name="page_type_id" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All page types</option>
                    @foreach ($filterTypes as $type)
                        <option value="{{ $type->id }}" {{ (string) request('page_type_id') === (string) $type->id ? 'selected' : '' }}>
                            {{ $type->title }}
                        </option>
                    @endforeach
                </select>
                <select name="status" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1 mb-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || request('page_type_id') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-default mb-1">Reset</a>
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
                    <th>Page Type</th>
                    <th>Slug</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 160px;">Updated</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($pages as $page)
                    <tr>
                        <td>{{ $pages->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($page->feature_image_url)
                                <img src="{{ $page->feature_image_url }}" alt="{{ $page->title }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.pages.show', $page) }}">{{ $page->title }}</a>
                        </td>
                        <td>
                            {{ $page->pageType?->title ?? '-' }}
                            @if ($page->pageType?->trashed())
                                <span class="badge badge-warning">in trash</span>
                            @endif
                        </td>
                        <td><code>{{ $page->slug }}</code></td>
                        <td>
                            @if ($page->status)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $page->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.pages.show', $page) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.pages.edit', $page) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.pages.destroy', $page) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this page to trash?');">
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
                        <td colspan="8" class="text-center text-muted py-4">No pages found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($pages->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $pages->links() }}</div>
            </div>
        @endif
    </div>
@stop
