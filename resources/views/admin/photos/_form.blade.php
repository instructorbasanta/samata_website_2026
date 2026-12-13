@csrf

<div class="card-body">
    <div class="form-group">
        <label for="gallery_category_id">Gallery Type <span class="text-danger">*</span></label>
        <select id="gallery_category_id" name="gallery_category_id"
                class="form-control @error('gallery_category_id') is-invalid @enderror">
            <option value="">-- Select gallery type --</option>
            @foreach ($galleryTypes as $type)
                <option value="{{ $type->id }}"
                    {{ (string) old('gallery_category_id', $photo->gallery_category_id) === (string) $type->id ? 'selected' : '' }}>
                    {{ $type->title }}
                    @if ($type->trashed()) (trashed) @elseif (! $type->status) (inactive) @endif
                </option>
            @endforeach
        </select>
        @error('gallery_category_id')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        @if ($galleryTypes->isEmpty())
            <small class="form-text text-danger">
                No active gallery types found. <a href="{{ route('admin.gallery-types.create') }}">Create one first</a>
                and keep it Active.
            </small>
        @endif
    </div>

    <div class="form-group">
        <label for="title">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $photo->title) }}"
               placeholder="e.g. Sports Day Finals">
        @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="slug">Slug</label>
        <input type="text" id="slug" name="slug"
               class="form-control @error('slug') is-invalid @enderror"
               value="{{ old('slug', $photo->slug) }}"
               placeholder="Auto-generated from the title if left empty">
        @error('slug')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    {{-- Main image --}}
    <div class="form-group">
        <label for="image">
            Photo @unless ($photo->exists) <span class="text-danger">*</span> @endunless
        </label>
        <div class="custom-file">
            <input type="file" id="image" name="image"
                   accept="image/png,image/jpeg,image/webp"
                   class="custom-file-input @error('image') is-invalid @enderror">
            <label class="custom-file-label" for="image" id="imageLabel">Choose photo</label>
        </div>
        @error('image')
        <span class="text-danger small d-block mt-1">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">
            JPG, PNG or WebP, up to 5 MB.
            @if ($photo->exists) Leave empty to keep the current photo. @endif
        </small>

        <div class="mt-3" id="previewWrap"
             style="{{ $photo->exists && $photo->image ? '' : 'display:none;' }}">
            <img id="imagePreview"
                 src="{{ $photo->exists ? $photo->image_url : '' }}"
                 alt="Photo preview" class="img-thumbnail"
                 style="max-height: 220px; max-width: 100%; object-fit: cover;">
            <div class="small text-muted mt-1" id="previewNote">
                {{ $photo->exists && $photo->image ? 'Current photo' : '' }}
            </div>
        </div>
    </div>

    {{-- Thumbnail --}}
    <div class="form-group">
        <label for="thumb_image">Thumbnail</label>
        <div class="custom-file">
            <input type="file" id="thumb_image" name="thumb_image"
                   accept="image/png,image/jpeg,image/webp"
                   class="custom-file-input @error('thumb_image') is-invalid @enderror">
            <label class="custom-file-label" for="thumb_image" id="thumbLabel">Choose thumbnail</label>
        </div>
        @error('thumb_image')
        <span class="text-danger small d-block mt-1">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">
            Optional. Up to 2 MB. If left empty, the main photo is used as the thumbnail.
            @if ($photo->thumb_image) Leave empty to keep the current thumbnail. @endif
        </small>

        <div class="mt-3" id="thumbWrap"
             style="{{ $photo->exists && $photo->thumb_image ? '' : 'display:none;' }}">
            <img id="thumbPreview"
                 src="{{ $photo->exists ? $photo->thumb_image_url : '' }}"
                 alt="Thumbnail preview" class="img-thumbnail"
                 style="max-height: 120px; max-width: 100%; object-fit: cover;">
            <div class="small text-muted mt-1" id="thumbNote">
                {{ $photo->exists && $photo->thumb_image ? 'Current thumbnail' : '' }}
            </div>
        </div>

        @if ($photo->exists && $photo->thumb_image)
            <div class="custom-control custom-checkbox mt-2">
                <input type="checkbox" class="custom-control-input" id="remove_thumb"
                       name="remove_thumb" value="1" {{ old('remove_thumb') ? 'checked' : '' }}>
                <label class="custom-control-label text-danger" for="remove_thumb">
                    Remove current thumbnail
                </label>
            </div>
        @endif
    </div>

    <div class="form-group">
        <label for="short_description">Short Description</label>
        <textarea id="short_description" name="short_description" rows="3" maxlength="500"
                  class="form-control no-editor @error('short_description') is-invalid @enderror"
                  placeholder="One or two sentences (max 500 characters)">{{ old('short_description', $photo->short_description) }}</textarea>
        @error('short_description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Full description (optional)">{{ old('description', $photo->description) }}</textarea>
        @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <div class="custom-control custom-switch">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                {{ old('status', $photo->status) ? 'checked' : '' }}>
            <label class="custom-control-label" for="status">Active</label>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ $photo->exists ? 'Update' : 'Save' }}
    </button>
    <a href="{{ route('admin.photos.index') }}" class="btn btn-default">Cancel</a>
</div>

@push('js')
    <script>
        (function () {
            /* ---------- Slug auto-fill ---------- */
            const title  = document.getElementById('title');
            const slug   = document.getElementById('slug');
            const isEdit = {{ $photo->exists ? 'true' : 'false' }};
            let touched  = isEdit || slug.value.length > 0;

            slug.addEventListener('input', () => touched = slug.value.length > 0);
            title.addEventListener('input', () => {
                if (touched) return;
                slug.value = title.value.toLowerCase().trim()
                    .replace(/[^a-z0-9\s-]/g, '').replace(/[\s-]+/g, '-');
            });

            /* ---------- Reusable instant image preview ---------- */
            function setupPicker(o) {
                const input    = document.getElementById(o.input);
                const label    = document.getElementById(o.label);
                const wrap     = document.getElementById(o.wrap);
                const img      = document.getElementById(o.img);
                const note     = document.getElementById(o.note);
                const removeCb = o.remove ? document.getElementById(o.remove) : null;
                const originalSrc  = img.getAttribute('src');
                const originalNote = note.textContent;
                let objectUrl = null;

                input.addEventListener('change', function () {
                    const file = this.files[0];

                    if (objectUrl) { URL.revokeObjectURL(objectUrl); objectUrl = null; }

                    if (!file) { // selection cleared: fall back to the saved image (if any)
                        label.textContent = o.placeholder;
                        if (originalSrc) {
                            img.src = originalSrc;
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

                    if (file.size > o.maxMb * 1024 * 1024) {
                        alert('The image must not be larger than ' + o.maxMb + ' MB.');
                        this.value = '';
                        return;
                    }

                    objectUrl = URL.createObjectURL(file);
                    img.src = objectUrl;
                    note.textContent = 'New image (not saved yet): ' + file.name;
                    label.textContent = file.name;
                    wrap.style.display = 'block';
                    if (removeCb) { removeCb.checked = false; img.style.opacity = '1'; }
                });

                if (removeCb) {
                    removeCb.addEventListener('change', function () {
                        if (this.checked && input.value) { // cancel a pending new upload
                            input.value = '';
                            input.dispatchEvent(new Event('change'));
                            this.checked = true;
                        }
                        img.style.opacity = this.checked ? '0.3' : '1';
                    });
                }
            }

            setupPicker({
                input: 'image', label: 'imageLabel', wrap: 'previewWrap',
                img: 'imagePreview', note: 'previewNote',
                maxMb: 5, placeholder: 'Choose photo'
            });

            setupPicker({
                input: 'thumb_image', label: 'thumbLabel', wrap: 'thumbWrap',
                img: 'thumbPreview', note: 'thumbNote', remove: 'remove_thumb',
                maxMb: 2, placeholder: 'Choose thumbnail'
            });
        })();
    </script>
@endpush
