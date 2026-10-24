@extends('adminlte::page')

@section('title', 'Bulk Upload Photos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Bulk Upload Photos</h1>
        <a href="{{ route('admin.photos.index') }}" class="btn btn-default">
            <i class="fas fa-arrow-left"></i> Back to Photos
        </a>
    </div>
@stop

@push('css')
    <style>
        #dropzone {
            border: 2px dashed #adb5bd;
            border-radius: .5rem;
            padding: 2rem 1rem;
            text-align: center;
            cursor: pointer;
            background: #f8f9fa;
            transition: background .15s, border-color .15s;
        }
        #dropzone.dragover { background: #e7f1ff; border-color: #007bff; }
        #dropzone:focus { outline: 2px solid #007bff; outline-offset: 2px; }
    </style>
@endpush

@section('content')
    @include('admin.partials.alerts')

    @if ($errors->any())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            Please fix the problems below. For security reasons the browser cannot keep your selected files,
            so choose the photos again before saving.
        </div>
    @endif

    <form action="{{ route('admin.photos.bulk-store') }}" method="POST" enctype="multipart/form-data" id="bulkForm">
        @csrf

        <div class="card card-primary">
            <div class="card-header"><h3 class="card-title">Upload Settings</h3></div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="gallery_category_id">Gallery Type <span class="text-danger">*</span></label>
                            <select id="gallery_category_id" name="gallery_category_id"
                                    class="form-control @error('gallery_category_id') is-invalid @enderror">
                                <option value="">-- Select gallery type --</option>
                                @foreach ($galleryTypes as $type)
                                    <option value="{{ $type->id }}"
                                        {{ (string) old('gallery_category_id') === (string) $type->id ? 'selected' : '' }}>
                                        {{ $type->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('gallery_category_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            @if ($galleryTypes->isEmpty())
                                <small class="form-text text-danger">
                                    No active gallery types found.
                                    <a href="{{ route('admin.gallery-types.create') }}">Create one first</a> and keep it Active.
                                </small>
                            @endif
                            <small class="form-text text-muted">All photos in this batch go into this gallery type.</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="d-block">Status</label>
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="status" value="0">
                                <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                                    {{ old('status', true) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="status">Active</label>
                            </div>
                            <small class="form-text text-muted">Applies to every photo in this batch.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-info">
            <div class="card-header"><h3 class="card-title">Photos</h3></div>

            <div class="card-body">
                @error('images')
                <div class="alert alert-danger py-2">{{ $message }}</div>
                @enderror
                @foreach (collect($errors->get('images.*'))->flatten()->unique() as $message)
                    <div class="alert alert-danger py-2">{{ $message }}</div>
                @endforeach

                {{-- Client-side messages (invalid type, too big, too many) --}}
                <div id="clientMessages"></div>

                <input type="file" id="images" name="images[]" multiple class="d-none"
                       accept="image/png,image/jpeg,image/webp">

                <div id="dropzone" tabindex="0" role="button"
                     aria-label="Choose photos or drop them here">
                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-2"></i>
                    <div><strong>Click to choose photos</strong> or drag and drop them here</div>
                    <div class="small text-muted mt-1">
                        JPG, PNG or WebP · up to 5 MB each · up to 20 photos per upload
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div id="summary" class="text-muted">No photos selected.</div>
                    <button type="button" id="clearAll" class="btn btn-sm btn-outline-danger" style="display:none;">
                        <i class="fas fa-times"></i> Clear all
                    </button>
                </div>

                <div class="row mt-3" id="previewList"></div>

                <small class="form-text text-muted">
                    Titles are filled in from the file names. Edit them here if you like.
                    The main photo is also used as the thumbnail. You can add a separate thumbnail,
                    descriptions and so on later by editing each photo.
                </small>
            </div>

            <div class="card-footer">
                <button type="submit" id="submitBtn" class="btn btn-primary" disabled>
                    <i class="fas fa-upload"></i> <span id="submitLabel">Upload Photos</span>
                </button>
                <a href="{{ route('admin.photos.index') }}" class="btn btn-default">Cancel</a>
            </div>
        </div>
    </form>
@stop

@push('js')
    <script>
        (function () {
            /* Keep these limits in sync with PhotoBulkRequest */
            const MAX_FILES    = 20;
            const MAX_FILE_MB  = 5;
            const MAX_TOTAL_MB = 90; // stay below post_max_size
            const ALLOWED      = ['image/jpeg', 'image/png', 'image/webp'];

            const form       = document.getElementById('bulkForm');
            const input      = document.getElementById('images');
            const dropzone   = document.getElementById('dropzone');
            const list       = document.getElementById('previewList');
            const summary    = document.getElementById('summary');
            const clearAll   = document.getElementById('clearAll');
            const submitBtn  = document.getElementById('submitBtn');
            const submitLbl  = document.getElementById('submitLabel');
            const messages   = document.getElementById('clientMessages');

            /** Selected photos: { file, url, title } */
            let items = [];

            const fmtSize = bytes => bytes >= 1048576
                ? (bytes / 1048576).toFixed(1) + ' MB'
                : Math.max(1, Math.round(bytes / 1024)) + ' KB';

            const titleFromName = name => name
                .replace(/\.[^.]+$/, '')
                .replace(/[-_]+/g, ' ')
                .replace(/\s+/g, ' ')
                .trim()
                .replace(/\b\w/g, c => c.toUpperCase());

            /* Push the selected files back into the real <input> so the form submits them */
            function syncInput() {
                const dt = new DataTransfer();
                items.forEach(item => dt.items.add(item.file));
                input.files = dt.files;
            }

            function showMessages(list) {
                messages.innerHTML = '';
                list.forEach(text => {
                    const div = document.createElement('div');
                    div.className = 'alert alert-warning alert-dismissible py-2';
                    div.textContent = text;
                    const close = document.createElement('button');
                    close.type = 'button';
                    close.className = 'close py-1';
                    close.innerHTML = '&times;';
                    close.addEventListener('click', () => div.remove());
                    div.appendChild(close);
                    messages.appendChild(div);
                });
            }

            function totalBytes() {
                return items.reduce((sum, item) => sum + item.file.size, 0);
            }

            function addFiles(fileList) {
                const problems = [];

                Array.from(fileList).forEach(file => {
                    if (!ALLOWED.includes(file.type)) {
                        problems.push('"' + file.name + '" skipped: only JPG, PNG and WebP images are allowed.');
                        return;
                    }
                    if (file.size > MAX_FILE_MB * 1048576) {
                        problems.push('"' + file.name + '" skipped: larger than ' + MAX_FILE_MB + ' MB.');
                        return;
                    }
                    const duplicate = items.some(i =>
                        i.file.name === file.name && i.file.size === file.size && i.file.lastModified === file.lastModified);
                    if (duplicate) {
                        problems.push('"' + file.name + '" skipped: already selected.');
                        return;
                    }
                    if (items.length >= MAX_FILES) {
                        problems.push('"' + file.name + '" skipped: you can upload at most ' + MAX_FILES + ' photos at a time.');
                        return;
                    }
                    if (totalBytes() + file.size > MAX_TOTAL_MB * 1048576) {
                        problems.push('"' + file.name + '" skipped: the total size would exceed ' + MAX_TOTAL_MB + ' MB.');
                        return;
                    }

                    items.push({
                        file: file,
                        url: URL.createObjectURL(file),
                        title: titleFromName(file.name)
                    });
                });

                showMessages(problems);
                syncInput();
                render();
            }

            function removeItem(index) {
                URL.revokeObjectURL(items[index].url);
                items.splice(index, 1);
                showMessages([]);
                syncInput();
                render();
            }

            function render() {
                list.innerHTML = '';

                items.forEach((item, index) => {
                    const col  = document.createElement('div');
                    col.className = 'col-sm-6 col-md-4 col-xl-3 mb-3';

                    const card = document.createElement('div');
                    card.className = 'card h-100 shadow-sm mb-0';

                    const media = document.createElement('div');
                    media.style.position = 'relative';

                    const img = document.createElement('img');
                    img.src = item.url;
                    img.alt = item.file.name;
                    img.className = 'card-img-top';
                    img.style.cssText = 'height:140px;object-fit:cover;';

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.className = 'btn btn-sm btn-danger';
                    remove.style.cssText = 'position:absolute;top:6px;right:6px;';
                    remove.title = 'Remove this photo';
                    remove.innerHTML = '<i class="fas fa-times"></i>';
                    remove.addEventListener('click', () => removeItem(index));

                    media.appendChild(img);
                    media.appendChild(remove);

                    const body = document.createElement('div');
                    body.className = 'card-body p-2';

                    // Same order as the files, so titles[i] matches images[i] on the server
                    const title = document.createElement('input');
                    title.type = 'text';
                    title.name = 'titles[]';
                    title.maxLength = 255;
                    title.className = 'form-control form-control-sm';
                    title.placeholder = 'Title';
                    title.value = item.title;
                    title.setAttribute('aria-label', 'Title for ' + item.file.name);
                    title.addEventListener('input', () => { item.title = title.value; });

                    const meta = document.createElement('div');
                    meta.className = 'small text-muted mt-1 text-truncate';
                    meta.textContent = item.file.name + ' · ' + fmtSize(item.file.size);
                    meta.title = item.file.name;

                    body.appendChild(title);
                    body.appendChild(meta);

                    card.appendChild(media);
                    card.appendChild(body);
                    col.appendChild(card);
                    list.appendChild(col);
                });

                const count = items.length;
                summary.textContent = count === 0
                    ? 'No photos selected.'
                    : count + (count === 1 ? ' photo' : ' photos') + ' selected (' + fmtSize(totalBytes()) + ')';

                clearAll.style.display = count ? '' : 'none';
                submitBtn.disabled = count === 0;
                submitLbl.textContent = count > 1 ? 'Upload ' + count + ' Photos' : 'Upload Photo';
            }

            /* ----- Choosing files ----- */
            dropzone.addEventListener('click', () => input.click());
            dropzone.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); }
            });

            input.addEventListener('change', function () {
                const chosen = Array.from(this.files); // read first, because syncInput() replaces input.files
                addFiles(chosen);
            });

            /* ----- Drag and drop ----- */
            ['dragenter', 'dragover'].forEach(type => dropzone.addEventListener(type, e => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            }));
            ['dragleave', 'drop'].forEach(type => dropzone.addEventListener(type, e => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            }));
            dropzone.addEventListener('drop', e => addFiles(e.dataTransfer.files));

            /* ----- Clear all ----- */
            clearAll.addEventListener('click', () => {
                items.forEach(item => URL.revokeObjectURL(item.url));
                items = [];
                showMessages([]);
                syncInput();
                render();
            });

            /* ----- Submit: block empty submits and double clicks ----- */
            form.addEventListener('submit', function (e) {
                if (items.length === 0) {
                    e.preventDefault();
                    showMessages(['Please choose at least one photo.']);
                    return;
                }
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading, please wait...';
            });

            render();
        })();
    </script>
@endpush
