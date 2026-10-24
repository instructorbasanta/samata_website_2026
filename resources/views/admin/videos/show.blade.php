@extends('adminlte::page')

@section('title', 'Video Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Video Details</h1>
        <div>
            <a href="{{ $video->trashed() ? route('admin.videos.trash') : route('admin.videos.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($video->trashed())
                <form action="{{ route('admin.videos.restore', $video->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this video?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.videos.destroy', $video) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this video to trash?');">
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

    @if ($video->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This video is in the trash (deleted {{ $video->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    @if ($video->embed_url)
                        <div class="embed-responsive embed-responsive-16by9 border rounded">
                            <iframe class="embed-responsive-item"
                                    src="{{ $video->embed_url }}"
                                    title="{{ $video->title }}"
                                    loading="lazy"
                                    allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                        </div>
                    @elseif ($video->display_image_url)
                        <img src="{{ $video->display_image_url }}" alt="{{ $video->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-video fa-3x mb-2 d-block"></i> No preview available
                        </div>
                    @endif

                    <a href="{{ $video->url }}" target="_blank" rel="noopener noreferrer"
                       class="btn btn-sm btn-outline-primary mt-2">
                        <i class="fas fa-external-link-alt"></i> Open video link
                    </a>
                </div>

                <div class="col-md-6">
                    <h3 class="mb-3">{{ $video->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 150px;">Slug</th>
                            <td><code>{{ $video->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Link</th>
                            <td style="word-break: break-all;">{{ $video->url }}</td>
                        </tr>
                        <tr>
                            <th>Source</th>
                            <td>
                                @if ($video->youtube_id)
                                    <span class="badge badge-danger"><i class="fab fa-youtube"></i> YouTube</span>
                                    <code>{{ $video->youtube_id }}</code>
                                @else
                                    <span class="badge badge-secondary">Other link</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($video->status)
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Feature Image</th>
                            <td>
                                @if ($video->feature_image_url)
                                    <img src="{{ $video->feature_image_url }}" alt="{{ $video->title }}"
                                         class="img-thumbnail" style="max-height: 90px;">
                                @else
                                    <span class="text-muted">None (uses the YouTube thumbnail when available)</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($video->short_description)
                                    {!! nl2br(e($video->short_description)) !!}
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
            @if ($video->description)
                <div>{!! nl2br(e($video->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $video->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $video->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($video->updater)
                        Last updated by <strong>{{ $video->updater->name }}</strong>
                        on {{ $video->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
