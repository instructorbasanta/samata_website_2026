@extends('adminlte::page')

@section('title', 'Gallery Type Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Gallery Type Details</h1>
        <div>
            <a href="{{ route('admin.gallery-types.photos', $galleryType) }}" class="btn btn-secondary">
                <i class="fas fa-images"></i> View Photos ({{ $galleryType->photos()->count() }})
            </a>
            <a href="{{ $galleryType->trashed() ? route('admin.gallery-types.trash') : route('admin.gallery-types.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($galleryType->trashed())
                <form action="{{ route('admin.gallery-types.restore', $galleryType->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this gallery type?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.gallery-types.edit', $galleryType) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.gallery-types.destroy', $galleryType) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this gallery type to trash?');">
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

    @if ($galleryType->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This gallery type is in the trash (deleted {{ $galleryType->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($galleryType->feature_image_url)
                        <img src="{{ $galleryType->feature_image_url }}" alt="{{ $galleryType->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No image
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-3">{{ $galleryType->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 160px;">Slug</th>
                            <td><code>{{ $galleryType->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($galleryType->status)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($galleryType->short_description)
                                    {!! nl2br(e($galleryType->short_description)) !!}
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
            @if ($galleryType->description)
                <div>{!! nl2br(e($galleryType->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $galleryType->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $galleryType->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($galleryType->updater)
                        Last updated by <strong>{{ $galleryType->updater->name }}</strong>
                        on {{ $galleryType->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
