@extends('adminlte::page')

@section('title', 'Course Level Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Course Level Details</h1>
        <div>
            <a href="{{ $courseLevel->trashed() ? route('admin.course-levels.trash') : route('admin.course-levels.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($courseLevel->trashed())
                <form action="{{ route('admin.course-levels.restore', $courseLevel->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this course level?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.course-levels.edit', $courseLevel) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.course-levels.destroy', $courseLevel) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this course level to trash?');">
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

    @if ($courseLevel->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This course level is in the trash (deleted {{ $courseLevel->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($courseLevel->feature_image_url)
                        <img src="{{ $courseLevel->feature_image_url }}" alt="{{ $courseLevel->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No image
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-3">{{ $courseLevel->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 160px;">Slug</th>
                            <td><code>{{ $courseLevel->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Display Rank</th>
                            <td>{{ $courseLevel->display_rank }}</td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($courseLevel->short_description)
                                    {!! nl2br(e($courseLevel->short_description)) !!}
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
            @if ($courseLevel->description)
                <div>{!! nl2br(e($courseLevel->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $courseLevel->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $courseLevel->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($courseLevel->updater)
                        Last updated by <strong>{{ $courseLevel->updater->name }}</strong>
                        on {{ $courseLevel->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
