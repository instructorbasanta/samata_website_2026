@extends('adminlte::page')

@section('title', 'Courses')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Courses</h1>
        <div>
            <a href="{{ route('admin.courses.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Course
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.courses.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1" placeholder="Search title or slug"
                       style="width: 240px;">
                <select name="course_level_id" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All course levels</option>
                    @foreach ($filterLevels as $level)
                        <option value="{{ $level->id }}" {{ (string) request('course_level_id') === (string) $level->id ? 'selected' : '' }}>
                            {{ $level->title }}
                        </option>
                    @endforeach
                </select>
                <select name="status" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1 mb-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || request('course_level_id') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-sm btn-default mb-1">Reset</a>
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
                    <th>Course Level</th>
                    <th>Slug</th>
                    <th style="width: 70px;">Rank</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 150px;">Updated</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($courses as $course)
                    <tr>
                        <td>{{ $courses->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($course->feature_image_url)
                                <img src="{{ $course->feature_image_url }}" alt="{{ $course->title }}"
                                     class="img-thumbnail"
                                     style="width: 56px; height: 56px; object-fit: cover;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.courses.show', $course) }}">{{ $course->title }}</a>
                        </td>
                        <td>
                            {{ $course->courseLevel?->title ?? '-' }}
                            @if ($course->courseLevel?->trashed())
                                <span class="badge badge-warning">in trash</span>
                            @endif
                        </td>
                        <td><code>{{ $course->slug }}</code></td>
                        <td>{{ $course->display_rank }}</td>
                        <td>
                            @if ($course->status)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $course->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.courses.show', $course) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.courses.edit', $course) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.courses.destroy', $course) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this course to trash?');">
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
                        <td colspan="9" class="text-center text-muted py-4">No courses found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($courses->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $courses->links() }}</div>
            </div>
        @endif
    </div>
@stop
