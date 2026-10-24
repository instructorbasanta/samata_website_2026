@csrf

<div class="card-body">
    <div class="form-group">
        <label for="title">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $courseLevel->title) }}"
               placeholder="e.g. Secondary Level">
        @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="slug">Slug</label>
        <input type="text" id="slug" name="slug"
               class="form-control @error('slug') is-invalid @enderror"
               value="{{ old('slug', $courseLevel->slug) }}"
               placeholder="Auto-generated from the title if left empty">
        @error('slug')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="feature_image">Feature Image</label>
        <div class="custom-file">
            <input type="file" id="feature_image" name="feature_image"
                   accept="image/png,image/jpeg,image/webp"
                   class="custom-file-input @error('feature_image') is-invalid @enderror">
            <label class="custom-file-label" for="feature_image" id="imageLabel">Choose image</label>
        </div>
        @error('feature_image')
        <span class="text-danger small d-block mt-1">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">
            Optional. JPG, PNG or WebP, up to 2 MB.
            @if ($courseLevel->feature_image) Leave empty to keep the current image. @endif
        </small>

        <div class="mt-3" id="previewWrap"
             style="{{ $courseLevel->exists && $courseLevel->feature_image ? '' : 'display:none;' }}">
            <img id="imagePreview"
                 src="{{ $courseLevel->exists ? $courseLevel->feature_image_url : '' }}"
                 alt="Image preview" class="img-thumbnail"
                 style="max-height: 180px; max-width: 100%; object-fit: cover;">
            <div class="small text-muted mt-1" id="previewNote">
                {{ $courseLevel->exists && $courseLevel->feature_image ? 'Current image' : '' }}
            </div>
        </div>

        @if ($courseLevel->exists && $courseLevel->feature_image)
            <div class="custom-control custom-checkbox mt-2" id="removeWrap">
                <input type="checkbox" class="custom-control-input" id="remove_image"
                       name="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }}>
                <label class="custom-control-label text-danger" for="remove_image">
                    Remove current image
                </label>
            </div>
        @endif
    </div>

    <div class="form-group">
        <label for="display_rank">Display Rank</label>
        <input type="number" id="display_rank" name="display_rank" min="0"
               class="form-control @error('display_rank') is-invalid @enderror"
               value="{{ old('display_rank', $courseLevel->display_rank ?? 0) }}">
        @error('display_rank')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">Lower numbers appear first.</small>
    </div>

    <div class="form-group">
        <label for="short_description">Short Description</label>
        <textarea id="short_description" name="short_description" rows="3" maxlength="500"
                  class="form-control @error('short_description') is-invalid @enderror"
                  placeholder="One or two sentences (max 500 characters)">{{ old('short_description', $courseLevel->short_description) }}</textarea>
        @error('short_description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="8"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Full description (optional)">{{ old('description', $courseLevel->description) }}</textarea>
        @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ $courseLevel->exists ? 'Update' : 'Save' }}
    </button>
    <a href="{{ route('admin.course-levels.index') }}" class="btn btn-default">Cancel</a>
</div>

@push('js')
    <script>
        (function () {
            /* ---------- Slug auto-fill ---------- */
            const title  = document.getElementById('title');
            const slug   = document.getElementById('slug');
            const isEdit = {{ $courseLevel->exists ? 'true' : 'false' }};
            let touched  = isEdit || slug.value.length > 0;

            slug.addEventListener('input', () => touched = slug.value.length > 0);
            title.addEventListener('input', () => {
                if (touched) return;
                slug.value = title.value.toLowerCase().trim()
                    .replace(/[^a-z0-9\s-]/g, '').replace(/[\s-]+/g, '-');
            });

            /* ---------- Instant image preview ---------- */
            const input    = document.getElementById('feature_image');
            const label    = document.getElementById('imageLabel');
            const wrap     = document.getElementById('previewWrap');
            const preview  = document.getElementById('imagePreview');
            const note     = document.getElementById('previewNote');
            const removeCb = document.getElementById('remove_image');
            const originalSrc  = preview.getAttribute('src');
            const originalNote = note.textContent;
            let objectUrl = null;

            input.addEventListener('change', function () {
                const file = this.files[0];

                if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }

                if (!file) { // selection cleared
                    label.textContent = 'Choose image';
                    if (originalSrc) {
                        preview.src = originalSrc;
                        note.textContent = originalNote;
                    } else {
                        wrap.style.display = 'none';
                    }
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('Please choose an image file.');
                    this.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('The image must not be larger than 2 MB.');
                    this.value = '';
                    return;
                }

                objectUrl = URL.createObjectURL(file);
                preview.src = objectUrl;
                note.textContent = 'New image (not saved yet): ' + file.name;
                label.textContent = file.name;
                wrap.style.display = 'block';
                if (removeCb) removeCb.checked = false; // a new image replaces the old one
            });

            /* ---------- "Remove current image" dims the preview ---------- */
            if (removeCb) {
                removeCb.addEventListener('change', function () {
                    preview.style.opacity = this.checked ? '0.3' : '1';
                    if (this.checked && input.value) { // cancel a pending new upload
                        input.value = '';
                        input.dispatchEvent(new Event('change'));
                        preview.style.opacity = '0.3';
                    }
                });
            }
        })();
    </script>
@endpush
