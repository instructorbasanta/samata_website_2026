@csrf

<div class="card-body">
    <div class="form-group">
        <label for="event_type_id">Event Type <span class="text-danger">*</span></label>
        <select id="event_type_id" name="event_type_id"
                class="form-control @error('event_type_id') is-invalid @enderror">
            <option value="">-- Select event type --</option>
            @foreach ($eventTypes as $type)
                <option value="{{ $type->id }}"
                    {{ (string) old('event_type_id', $event->event_type_id) === (string) $type->id ? 'selected' : '' }}>
                    {{ $type->title }}@if ($type->trashed()) (trashed) @endif
                </option>
            @endforeach
        </select>
        @error('event_type_id')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        @if ($eventTypes->isEmpty())
            <small class="form-text text-danger">
                No event types found. <a href="{{ route('admin.event-types.create') }}">Create one first</a>.
            </small>
        @endif
    </div>

    <div class="form-group">
        <label for="title">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $event->title) }}"
               placeholder="e.g. Annual Sports Week">
        @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="slug">Slug</label>
        <input type="text" id="slug" name="slug"
               class="form-control @error('slug') is-invalid @enderror"
               value="{{ old('slug', $event->slug) }}"
               placeholder="Auto-generated from the title if left empty">
        @error('slug')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="event_start_date">Start Date <span class="text-danger">*</span></label>
                <input type="date" id="event_start_date" name="event_start_date"
                       class="form-control @error('event_start_date') is-invalid @enderror"
                       value="{{ old('event_start_date', $event->event_start_date?->format('Y-m-d')) }}">
                @error('event_start_date')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="event_end_date">End Date <span class="text-danger">*</span></label>
                <input type="date" id="event_end_date" name="event_end_date"
                       class="form-control @error('event_end_date') is-invalid @enderror"
                       value="{{ old('event_end_date', $event->event_end_date?->format('Y-m-d')) }}">
                @error('event_end_date')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="form-group">
                <label for="event_start_time">Start Time <span class="text-danger">*</span></label>
                <input type="time" id="event_start_time" name="event_start_time"
                       class="form-control @error('event_start_time') is-invalid @enderror"
                       value="{{ old('event_start_time', $event->start_time_input) }}">
                @error('event_start_time')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="event_end_time">End Time <span class="text-danger">*</span></label>
                <input type="time" id="event_end_time" name="event_end_time"
                       class="form-control @error('event_end_time') is-invalid @enderror"
                       value="{{ old('event_end_time', $event->end_time_input) }}">
                @error('event_end_time')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <div class="form-group">
        <label for="location">Location <span class="text-danger">*</span></label>
        <input type="text" id="location" name="location"
               class="form-control @error('location') is-invalid @enderror"
               value="{{ old('location', $event->location) }}"
               placeholder="e.g. School Ground">
        @error('location')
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
            @if ($event->feature_image) Leave empty to keep the current image. @endif
        </small>

        <div class="mt-3" id="previewWrap"
             style="{{ $event->exists && $event->feature_image ? '' : 'display:none;' }}">
            <img id="imagePreview"
                 src="{{ $event->exists ? $event->feature_image_url : '' }}"
                 alt="Image preview" class="img-thumbnail"
                 style="max-height: 180px; max-width: 100%; object-fit: cover;">
            <div class="small text-muted mt-1" id="previewNote">
                {{ $event->exists && $event->feature_image ? 'Current image' : '' }}
            </div>
        </div>

        @if ($event->exists && $event->feature_image)
            <div class="custom-control custom-checkbox mt-2">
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
               value="{{ old('display_rank', $event->display_rank ?? 0) }}">
        @error('display_rank')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">Lower numbers appear first.</small>
    </div>

    <div class="form-group">
        <label for="short_description">Short Description</label>
        <textarea id="short_description" name="short_description" rows="3" maxlength="500"
                  class="form-control no-editor @error('short_description') is-invalid @enderror"
                  placeholder="One or two sentences (max 500 characters)">{{ old('short_description', $event->short_description) }}</textarea>
        @error('short_description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="8"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Full event details (optional)">{{ old('description', $event->description) }}</textarea>
        @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ $event->exists ? 'Update' : 'Save' }}
    </button>
    <a href="{{ route('admin.events.index') }}" class="btn btn-default">Cancel</a>
</div>

@push('js')
    <script>
        (function () {
            /* ---------- Slug auto-fill ---------- */
            const title  = document.getElementById('title');
            const slug   = document.getElementById('slug');
            const isEdit = {{ $event->exists ? 'true' : 'false' }};
            let touched  = isEdit || slug.value.length > 0;

            slug.addEventListener('input', () => touched = slug.value.length > 0);
            title.addEventListener('input', () => {
                if (touched) return;
                slug.value = title.value.toLowerCase().trim()
                    .replace(/[^a-z0-9\s-]/g, '').replace(/[\s-]+/g, '-');
            });

            /* ---------- End date follows the start date ---------- */
            const startDate = document.getElementById('event_start_date');
            const endDate   = document.getElementById('event_end_date');

            function syncEndDate() {
                endDate.min = startDate.value || '';
                if (startDate.value && (!endDate.value || endDate.value < startDate.value)) {
                    endDate.value = startDate.value;
                }
            }
            startDate.addEventListener('change', syncEndDate);
            endDate.min = startDate.value || '';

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
                if (removeCb) { removeCb.checked = false; preview.style.opacity = '1'; }
            });

            /* ---------- "Remove current image" dims the preview ---------- */
            if (removeCb) {
                removeCb.addEventListener('change', function () {
                    if (this.checked && input.value) { // cancel a pending new upload
                        input.value = '';
                        input.dispatchEvent(new Event('change'));
                        this.checked = true;
                    }
                    preview.style.opacity = this.checked ? '0.3' : '1';
                });
            }
        })();
    </script>
@endpush
