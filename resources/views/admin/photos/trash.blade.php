@extends('adminlte::page')

@section('title', 'Photos Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Photos Trash</h1>
        <div>
            <a href="{{ route('admin.photos.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Photos
            </a>
            @can('isAdmin')
                @if ($photos->total() > 0)
                    <form action="{{ route('admin.photos.empty-trash') }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Permanently delete ALL items in the trash, including their image files? This cannot be undone.');">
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
            <form method="GET" action="{{ route('admin.photos.trash') }}">
                <div class="input-group input-group-sm" style="width: 320px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title or slug">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.photos.trash') }}" class="btn btn-default">Reset</a>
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
                    <th style="width: 90px;">Thumbnail</th>
                    <th>Title</th>
                    <th>Gallery Type</th>
                    <th>Slug</th>
                    <th style="width: 160px;">Deleted At</th>
                    <th style="width: 180px;">Actions</th>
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
                        <td>{{ $photo->title }}</td>
                        <td>
                            {{ $photo->galleryType?->title ?? '-' }}
                            @if ($photo->galleryType?->trashed())
                                <span class="badge badge-warning">in trash</span>
                            @endif
                        </td>
                        <td><code>{{ $photo->slug }}</code></td>
                        <td>{{ $photo->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.photos.show', $photo->id) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>

                            <form action="{{ route('admin.photos.restore', $photo->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this photo?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            @can('isAdmin')
                                <form action="{{ route('admin.photos.force-delete', $photo->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Permanently delete this photo and its image files? This cannot be undone.');">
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

        @if ($photos->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $photos->links() }}</div>
            </div>
        @endif
    </div>
@stop
