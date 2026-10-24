@extends('adminlte::page')

@section('title', 'Photo Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Photo Details</h1>
        <div>
            <a href="{{ $photo->trashed() ? route('admin.photos.trash') : route('admin.photos.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($photo->trashed())
                <form action="{{ route('admin.photos.restore', $photo->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this photo?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.photos.edit', $photo) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.photos.destroy', $photo) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this photo to trash?');">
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

    @if ($photo->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This photo is in the trash (deleted {{ $photo->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    @if ($photo->image_url)
                        <a href="{{ $photo->image_url }}" target="_blank" rel="noopener">
                            <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}"
                                 class="img-fluid img-thumbnail w-100"
                                 style="max-height: 420px; object-fit: contain;">
                        </a>
                        <div class="small text-muted mt-1">Click the photo to open it full size.</div>
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No photo
                        </div>
                    @endif
                </div>

                <div class="col-md-6">
                    <h3 class="mb-3">{{ $photo->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 160px;">Gallery Type</th>
                            <td>
                                @if ($photo->galleryType)
                                    {{ $photo->galleryType->title }}
                                    @if ($photo->galleryType->trashed())
                                        <span class="badge badge-warning">in trash</span>
                                    @elseif (! $photo->galleryType->status)
                                        <span class="badge badge-secondary">inactive</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td><code>{{ $photo->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($photo->status)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Thumbnail</th>
                            <td>
                                @if ($photo->thumb_image_url)
                                    <img src="{{ $photo->thumb_image_url }}" alt="{{ $photo->title }} thumbnail"
                                         class="img-thumbnail" style="max-height: 90px;">
                                @else
                                    <span class="text-muted">None (the main photo is used)</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($photo->short_description)
                                    {!! nl2br(e($photo->short_description)) !!}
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
            @if ($photo->description)
                <div>{!! nl2br(e($photo->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $photo->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $photo->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($photo->updater)
                        Last updated by <strong>{{ $photo->updater->name }}</strong>
                        on {{ $photo->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
