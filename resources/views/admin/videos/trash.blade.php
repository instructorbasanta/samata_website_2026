@extends('adminlte::page')

@section('title', 'Videos Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Videos Trash</h1>
        <div>
            <a href="{{ route('admin.videos.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Videos
            </a>
            @can('isAdmin')
                @if ($videos->total() > 0)
                    <form action="{{ route('admin.videos.empty-trash') }}" method="POST" class="d-inline"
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
            <form method="GET" action="{{ route('admin.videos.trash') }}">
                <div class="input-group input-group-sm" style="width: 340px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title, slug or link">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.videos.trash') }}" class="btn btn-default">Reset</a>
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
                    <th style="width: 110px;">Thumbnail</th>
                    <th>Title</th>
                    <th>Link</th>
                    <th style="width: 160px;">Deleted At</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($videos as $video)
                    <tr>
                        <td>{{ $videos->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($video->display_image_url)
                                <img src="{{ $video->display_image_url }}" alt="{{ $video->title }}"
                                     class="img-thumbnail"
                                     style="width: 96px; height: 54px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $video->title }}</td>
                        <td>
                            @if ($video->youtube_id)
                                <span class="badge badge-danger"><i class="fab fa-youtube"></i> YouTube</span>
                            @endif
                            {{ \Illuminate\Support\Str::limit($video->url, 40) }}
                        </td>
                        <td>{{ $video->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.videos.show', $video->id) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>

                            <form action="{{ route('admin.videos.restore', $video->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this video?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            @can('isAdmin')
                                <form action="{{ route('admin.videos.force-delete', $video->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Permanently delete this video and its image? This cannot be undone.');">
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

        @if ($videos->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $videos->links() }}</div>
            </div>
        @endif
    </div>
@stop
