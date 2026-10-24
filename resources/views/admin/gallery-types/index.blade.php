@extends('adminlte::page')

@section('title', 'Gallery Types')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gallery Types</h1>
        <div>
            <a href="{{ route('admin.gallery-types.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.gallery-types.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Gallery Type
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.gallery-types.index') }}" class="form-inline">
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
                    <a href="{{ route('admin.gallery-types.index') }}" class="btn btn-sm btn-default">Reset</a>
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
                    <th style="width: 90px;">Status</th>
                    <th style="width: 160px;">Updated</th>
                    <th style="width: 200px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($galleryTypes as $galleryType)
                    <tr>
                        <td>{{ $galleryTypes->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($galleryType->feature_image_url)
                                <img src="{{ $galleryType->feature_image_url }}" alt="{{ $galleryType->title }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.gallery-types.show', $galleryType) }}">{{ $galleryType->title }}</a>
                        </td>
                        <td><code>{{ $galleryType->slug }}</code></td>
                        <td>
                            @if ($galleryType->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $galleryType->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.gallery-types.show', $galleryType) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.gallery-types.photos', $galleryType) }}"
                               class="btn btn-sm btn-secondary" title="View photos">
                                <i class="fas fa-images"></i>
                                <span class="badge badge-light">{{ $galleryType->photos_count }}</span>
                            </a>
                            <a href="{{ route('admin.gallery-types.edit', $galleryType) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.gallery-types.destroy', $galleryType) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this gallery type to trash?');">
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
                        <td colspan="7" class="text-center text-muted py-4">No gallery types found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($galleryTypes->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $galleryTypes->links() }}</div>
            </div>
        @endif
    </div>
@stop
