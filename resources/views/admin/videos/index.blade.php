@extends('adminlte::page')

@section('title', 'Videos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Videos</h1>
        <div>
            <a href="{{ route('admin.videos.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Video
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.videos.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1"
                       placeholder="Search title, slug or link"
                       style="width: 260px;">
                <select name="status" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1 mb-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.videos.index') }}" class="btn btn-sm btn-default mb-1">Reset</a>
                @endif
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
                    <th style="width: 100px;">Status</th>
                    <th style="width: 150px;">Updated</th>
                    <th style="width: 150px;">Actions</th>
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
                        <td>
                            <a href="{{ route('admin.videos.show', $video) }}">{{ $video->title }}</a>
                        </td>
                        <td>
                            @if ($video->youtube_id)
                                <span class="badge badge-danger"><i class="fab fa-youtube"></i> YouTube</span>
                            @endif
                            <a href="{{ $video->url }}" target="_blank" rel="noopener noreferrer">
                                {{ \Illuminate\Support\Str::limit($video->url, 40) }}
                            </a>
                        </td>
                        <td>
                            @if ($video->status)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $video->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.videos.show', $video) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.videos.edit', $video) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.videos.destroy', $video) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this video to trash?');">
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
                        <td colspan="7" class="text-center text-muted py-4">No videos found.</td>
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
