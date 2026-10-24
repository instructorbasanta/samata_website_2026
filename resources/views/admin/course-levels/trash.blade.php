@extends('adminlte::page')

@section('title', 'Course Levels Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Course Levels Trash</h1>
        <div>
            <a href="{{ route('admin.course-levels.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Course Levels
            </a>
            @can('isAdmin')
                @if ($courseLevels->total() > 0)
                    <form action="{{ route('admin.course-levels.empty-trash') }}" method="POST" class="d-inline"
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
            <form method="GET" action="{{ route('admin.course-levels.trash') }}">
                <div class="input-group input-group-sm" style="width: 320px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title or slug">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.course-levels.trash') }}" class="btn btn-default">Reset</a>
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
                    <th style="width: 180px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($courseLevels as $courseLevel)
                    <tr>
                        <td>{{ $courseLevels->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($courseLevel->feature_image_url)
                                <img src="{{ $courseLevel->feature_image_url }}" alt="{{ $courseLevel->title }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $courseLevel->title }}</td>
                        <td><code>{{ $courseLevel->slug }}</code></td>
                        <td>{{ $courseLevel->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.course-levels.show', $courseLevel->id) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>

                            <form action="{{ route('admin.course-levels.restore', $courseLevel->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this course level?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            @can('isAdmin')
                                <form action="{{ route('admin.course-levels.force-delete', $courseLevel->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Permanently delete this course level and its image? This cannot be undone.');">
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

        @if ($courseLevels->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $courseLevels->links() }}</div>
            </div>
        @endif
    </div>
@stop
