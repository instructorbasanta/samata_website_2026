@extends('adminlte::page')

@section('title', 'Course Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Course Details</h1>
        <div>
            <a href="{{ $course->trashed() ? route('admin.courses.trash') : route('admin.courses.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($course->trashed())
                <form action="{{ route('admin.courses.restore', $course->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this course?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.courses.destroy', $course) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this course to trash?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Move to Trash
                    </button>
                </form>
            @endif
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    @if ($course->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This course is in the trash (deleted {{ $course->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($course->feature_image_url)
                        <img src="{{ $course->feature_image_url }}" alt="{{ $course->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No image
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-3">{{ $course->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 170px;">Course Level</th>
                            <td>
                                @if ($course->courseLevel)
                                    {{ $course->courseLevel->title }}
                                    @if ($course->courseLevel->trashed())
                                        <span class="badge badge-warning">in trash</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td><code>{{ $course->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Display Rank</th>
                            <td>{{ $course->display_rank }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($course->status)
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($course->short_description)
                                    {!! nl2br(e($course->short_description)) !!}
                                @else
                                    <span class="text-muted">No short description.</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>
            <h5>Description</h5>
            @if ($course->description)
                <div>{!! nl2br(e($course->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $course->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $course->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($course->updater)
                        Last updated by <strong>{{ $course->updater->name }}</strong>
                        on {{ $course->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
