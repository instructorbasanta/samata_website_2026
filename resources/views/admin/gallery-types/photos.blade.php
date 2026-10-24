@extends('adminlte::page')

@section('title', 'Photos: ' . $galleryType->title)

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>{{ $galleryType->title }} <small class="text-muted">photos</small></h1>
        <div>
            <a href="{{ route('admin.gallery-types.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Gallery Types
            </a>
            <a href="{{ route('admin.gallery-types.show', $galleryType) }}" class="btn btn-outline-primary">
                <i class="fas fa-eye"></i> Type Details
            </a>
            @unless ($galleryType->trashed())
                <a href="{{ route('admin.photos.bulk-create', ['gallery_category_id' => $galleryType->id]) }}"
                   class="btn btn-success">
                    <i class="fas fa-images"></i> Bulk Upload
                </a>
                <a href="{{ route('admin.photos.create', ['gallery_category_id' => $galleryType->id]) }}"
                   class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Photo
                </a>
            @endunless
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    @if ($galleryType->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This gallery type is in the trash, so new photos cannot be added to it.
            Restore it from the Gallery Types trash to upload more.
        </div>
    @elseif (! $galleryType->status)
        <div class="alert alert-secondary">
            <i class="icon fas fa-info-circle"></i>
            This gallery type is inactive, so its photos are hidden on the public site.
        </div>
    @endif

    {{-- Stats --}}
    <div class="row">
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-images"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total photos</span>
                    <span class="info-box-number">{{ $stats['total'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Active</span>
                    <span class="info-box-number">{{ $stats['active'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box">
                <span class="info-box-icon bg-secondary"><i class="fas fa-trash"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">In trash</span>
                    <span class="info-box-number">{{ $stats['trashed'] }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.gallery-types.photos', $galleryType) }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1" placeholder="Search title or slug"
                       style="width: 240px;">
                <select name="status" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All statuses</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1 mb-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.gallery-types.photos', $galleryType) }}"
                       class="btn btn-sm btn-default mb-1">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body">
            <div class="row">
                @forelse ($photos as $photo)
                    <div class="col-sm-6 col-md-4 col-xl-3 mb-4">
                        <div class="card h-100 shadow-sm mb-0">
                            <a href="#" class="photo-open"
                               data-src="{{ $photo->image_url }}"
                               data-title="{{ $photo->title }}"
                               data-url="{{ route('admin.photos.show', $photo) }}"
                               title="Click to enlarge">
                                <img src="{{ $photo->display_thumb_url }}" alt="{{ $photo->title }}"
                                     class="card-img-top"
                                     style="height: 160px; object-fit: cover;">
                            </a>

                            <div class="card-body p-2">
                                <div class="font-weight-bold text-truncate" title="{{ $photo->title }}">
                                    {{ $photo->title }}
                                </div>
                                <div class="small text-muted">{{ $photo->created_at?->format('d M Y') }}</div>
                                @if ($photo->status)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </div>

                            <div class="card-footer p-2 text-center">
                                <a href="{{ route('admin.photos.show', $photo) }}"
                                   class="btn btn-sm btn-primary" title="View details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.photos.edit', $photo) }}"
                                   class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.photos.destroy', $photo) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Move this photo to trash?');">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="return_to" value="{{ request()->fullUrl() }}">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Move to trash">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">
                        <i class="fas fa-images fa-3x mb-3 d-block"></i>
                        @if (request('q') || request('status') !== null && request('status') !== '')
                            No photos match your filters.
                        @else
                            There are no photos in this gallery type yet.
                            @unless ($galleryType->trashed())
                                <div class="mt-3">
                                    <a href="{{ route('admin.photos.bulk-create', ['gallery_category_id' => $galleryType->id]) }}"
                                       class="btn btn-success">
                                        <i class="fas fa-images"></i> Bulk Upload
                                    </a>
                                </div>
                            @endunless
                        @endif
                    </div>
                @endforelse
            </div>
        </div>

        @if ($photos->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $photos->links() }}</div>
            </div>
        @endif
    </div>

    {{-- Enlarge modal --}}
    <div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="photoModalTitle"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img id="photoModalImg" src="" alt="" class="img-fluid" style="max-height: 70vh;">
                </div>
                <div class="modal-footer">
                    <a href="#" id="photoModalLink" class="btn btn-primary">
                        <i class="fas fa-eye"></i> View details
                    </a>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
    <script>
        $(function () {
            $(document).on('click', '.photo-open', function (e) {
                e.preventDefault();
                const $a = $(this);

                $('#photoModalTitle').text($a.data('title'));
                $('#photoModalImg').attr({ src: $a.data('src'), alt: $a.data('title') });
                $('#photoModalLink').attr('href', $a.data('url'));
                $('#photoModal').modal('show');
            });

            // Stop loading the large image once the modal is closed
            $('#photoModal').on('hidden.bs.modal', function () {
                $('#photoModalImg').attr('src', '');
            });
        });
    </script>
@endpush
