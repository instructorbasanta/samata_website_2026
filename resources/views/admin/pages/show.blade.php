@extends('adminlte::page')

@section('title', 'Page Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Page Details</h1>
        <div>
            <a href="{{ $page->trashed() ? route('admin.pages.trash') : route('admin.pages.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($page->trashed())
                <form action="{{ route('admin.pages.restore', $page->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this page?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('admin.pages.destroy', $page) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this page to trash?');">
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

    @if ($page->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This page is in the trash (deleted {{ $page->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    @if ($page->feature_image_url)
                        <img src="{{ $page->feature_image_url }}" alt="{{ $page->title }}"
                             class="img-fluid img-thumbnail w-100"
                             style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="text-center text-muted border rounded p-5">
                            <i class="fas fa-image fa-3x mb-2 d-block"></i> No image
                        </div>
                    @endif
                </div>

                <div class="col-md-8">
                    <h3 class="mb-3">{{ $page->title }}</h3>

                    <table class="table table-sm table-borderless">
                        <tr>
                            <th style="width: 160px;">Page Type</th>
                            <td>
                                @if ($page->pageType)
                                    {{ $page->pageType->title }}
                                    @if ($page->pageType->trashed())
                                        <span class="badge badge-warning">in trash</span>
                                    @elseif (! $page->pageType->status)
                                        <span class="badge badge-secondary">inactive</span>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Slug</th>
                            <td><code>{{ $page->slug }}</code></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($page->status)
                                    <span class="badge badge-success">Published</span>
                                @else
                                    <span class="badge badge-secondary">Draft</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Short Description</th>
                            <td>
                                @if ($page->short_description)
                                    {!! nl2br(e($page->short_description)) !!}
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
            @if ($page->description)
                <div>{!! nl2br(e($page->description)) !!}</div>
            @else
                <p class="text-muted">No description.</p>
            @endif
        </div>

        <div class="card-footer text-muted small">
            <div class="row">
                <div class="col-md-6">
                    <i class="fas fa-user-plus"></i>
                    Created by <strong>{{ $page->creator?->name ?? 'Unknown' }}</strong>
                    on {{ $page->created_at?->format('d M Y, H:i') }}
                </div>
                <div class="col-md-6">
                    <i class="fas fa-user-edit"></i>
                    @if ($page->updater)
                        Last updated by <strong>{{ $page->updater->name }}</strong>
                        on {{ $page->updated_at?->format('d M Y, H:i') }}
                    @else
                        Not updated yet
                    @endif
                </div>
            </div>
        </div>
    </div>
@stop
