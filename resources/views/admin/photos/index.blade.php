@extends('adminlte::page')

@section('title', 'Photos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Photos</h1>
        <div>
            <a href="{{ route('admin.photos.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.photos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Photo
            </a>
            <a href="{{ route('admin.photos.bulk-create') }}" class="btn btn-success">
                <i class="fas fa-images"></i> Bulk Upload
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.photos.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1" placeholder="Search title or slug"
                       style="width: 240px;">
                <select name="gallery_category_id" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All gallery types</option>
                    @foreach ($filterTypes as $type)
                        <option value="{{ $type->id }}" {{ (string) request('gallery_category_id') === (string) $type->id ? 'selected' : '' }}>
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
                @if (request('q') || request('gallery_category_id') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.photos.index') }}" class="btn btn-sm btn-default mb-1">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th style="width: 90px;">Thumbnail</th>
                    <th>Title</th>
                    <th>Gallery Type</th>
                    <th>Slug</th>
                    <th style="width: 90px;">Status</th>
                    <th style="width: 150px;">Updated</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($photos as $photo)
                    <tr>
                        <td>{{ $photos->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($photo->display_thumb_url)
                                <img src="{{ $photo->display_thumb_url }}" alt="{{ $photo->title }}"
                                     class="img-thumbnail"
                                     style="width: 72px; height: 54px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.photos.show', $photo) }}">{{ $photo->title }}</a>
                        </td>
                        <td>
                            {{ $photo->galleryType?->title ?? '-' }}
                            @if ($photo->galleryType?->trashed())
                                <span class="badge badge-warning">in trash</span>
                            @endif
                        </td>
                        <td><code>{{ $photo->slug }}</code></td>
                        <td>
                            @if ($photo->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $photo->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.photos.show', $photo) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.photos.edit', $photo) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.photos.destroy', $photo) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this photo to trash?');">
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
                        <td colspan="8" class="text-center text-muted py-4">No photos found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($photos->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $photos->links() }}</div>
            </div>
        @endif
    </div>
@stop
