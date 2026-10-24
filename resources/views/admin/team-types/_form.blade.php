@csrf

<div class="card-body">
    <div class="form-group">
        <label for="title">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $teamType->title) }}"
               placeholder="e.g. Academic Team">
        @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="slug">Slug</label>
        <input type="text" id="slug" name="slug"
               class="form-control @error('slug') is-invalid @enderror"
               value="{{ old('slug', $teamType->slug) }}"
               placeholder="Auto-generated from the title if left empty">
        @error('slug')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="image">
            Image @unless ($teamType->exists) <span class="text-danger">*</span> @endunless
        </label>
        <div class="custom-file">
            <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp"
                   class="custom-file-input @error('image') is-invalid @enderror">
            <label class="custom-file-label" for="image" id="imageLabel">Choose image</label>
        </div>
        @error('image')
        <span class="text-danger small d-block mt-1">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">
            JPG, PNG or WebP, up to 2 MB.
            @if ($teamType->exists) Leave empty to keep the current image. @endif
        </small>

        <div class="mt-3" id="previewWrap" style="{{ $teamType->exists && $teamType->image ? '' : 'display:none;' }}">
            <img id="imagePreview"
                 src="{{ $teamType->exists ? $teamType->image_url : '' }}"
                 alt="Image preview" class="img-thumbnail"
                 style="max-height: 180px; max-width: 100%; object-fit: cover;">
            <div class="small text-muted mt-1" id="previewNote">
                {{ $teamType->exists ? 'Current image' : '' }}
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="display_rank">Display Rank</label>
        <input type="number" id="display_rank" name="display_rank" min="0"
               class="form-control @error('display_rank') is-invalid @enderror"
               value="{{ old('display_rank', $teamType->display_rank ?? 0) }}">
        @error('display_rank')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">Lower numbers appear first.</small>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Short description (optional)">{{ old('description', $teamType->description) }}</textarea>
        @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <div class="custom-control custom-switch">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                {{ old('status', $teamType->status) ? 'checked' : '' }}>
            <label class="custom-control-label" for="status">Active</label>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ $teamType->exists ? 'Update' : 'Save' }}
    </button>
    <a href="{{ route('admin.team-types.index') }}" class="btn btn-default">Cancel</a>
</div>

@push('js')
    <script>
        (function () {
            /* ---------- Slug auto-fill ---------- */
            const title  = document.getElementById('title');
            const slug   = document.getElementById('slug');
            const isEdit = {{ $teamType->exists ? 'true' : 'false' }};
            let touched  = isEdit || slug.value.length > 0;

            slug.addEventListener('input', () => touched = slug.value.length > 0);
            title.addEventListener('input', () => {
                if (touched) return;
                slug.value = title.value.toLowerCase().trim()
                    .replace(/[^a-z0-9\s-]/g, '').replace(/[\s-]+/g, '-');
            });

            /* ---------- Instant image preview ---------- */
            const input   = document.getElementById('image');
            const label   = document.getElementById('imageLabel');
            const wrap    = document.getElementById('previewWrap');
            const preview = document.getElementById('imagePreview');
            const note    = document.getElementById('previewNote');
            const originalSrc  = preview.getAttribute('src');
            const originalNote = note.textContent;
            let objectUrl = null;

            input.addEventListener('change', function () {
                const file = this.files[0];

                if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }

                if (!file) { // selection cleared: fall back to the saved image (if any)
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
            });
        })();
    </script>
@endpush
