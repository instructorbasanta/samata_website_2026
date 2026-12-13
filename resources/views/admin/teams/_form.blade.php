@csrf

<div class="card-body">
    <div class="form-group">
        <label for="team_type_id">Team Type <span class="text-danger">*</span></label>
        <select id="team_type_id" name="team_type_id"
                class="form-control @error('team_type_id') is-invalid @enderror">
            <option value="">-- Select team type --</option>
            @foreach ($teamTypes as $type)
                <option value="{{ $type->id }}"
                    {{ (string) old('team_type_id', $team->team_type_id) === (string) $type->id ? 'selected' : '' }}>
                    {{ $type->title }}
                    @if ($type->trashed()) (trashed) @elseif (! $type->status) (inactive) @endif
                </option>
            @endforeach
        </select>
        @error('team_type_id')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        @if ($teamTypes->isEmpty())
            <small class="form-text text-danger">
                No active team types found. <a href="{{ route('admin.team-types.create') }}">Create one first</a>
                and switch it to Active.
            </small>
        @endif
    </div>

    <div class="form-group">
        <label for="name">Name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $team->name) }}"
               placeholder="e.g. Ganesh Sharma">
        @error('name')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="designation">Designation <span class="text-danger">*</span></label>
        <input type="text" id="designation" name="designation"
               class="form-control @error('designation') is-invalid @enderror"
               value="{{ old('designation', $team->designation) }}"
               placeholder="e.g. Senior Teacher">
        @error('designation')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="academic_qualification">Academic Qualification</label>
        <input type="text" id="academic_qualification" name="academic_qualification"
               class="form-control @error('academic_qualification') is-invalid @enderror"
               value="{{ old('academic_qualification', $team->academic_qualification) }}"
               placeholder="e.g. M.Ed. Mathematics">
        @error('academic_qualification')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="feature_image">Photo</label>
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
            @if ($team->feature_image) Leave empty to keep the current image. @endif
        </small>

        <div class="mt-3" id="previewWrap"
             style="{{ $team->exists && $team->feature_image ? '' : 'display:none;' }}">
            <img id="imagePreview"
                 src="{{ $team->exists ? $team->feature_image_url : '' }}"
                 alt="Image preview" class="img-thumbnail"
                 style="max-height: 180px; max-width: 100%; object-fit: cover;">
            <div class="small text-muted mt-1" id="previewNote">
                {{ $team->exists && $team->feature_image ? 'Current image' : '' }}
            </div>
        </div>

        @if ($team->exists && $team->feature_image)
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
               value="{{ old('display_rank', $team->display_rank ?? 0) }}">
        @error('display_rank')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">Lower numbers appear first.</small>
    </div>

    <div class="form-group">
        <label for="short_description">Short Description</label>
        <textarea id="short_description" name="short_description" rows="3" maxlength="500"
                  class="form-control no-editor @error('short_description') is-invalid @enderror"
                  placeholder="One or two sentences (max 500 characters)">{{ old('short_description', $team->short_description) }}</textarea>
        @error('short_description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Description / Profile</label>
        <textarea id="description" name="description" rows="8"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Full profile (optional)">{{ old('description', $team->description) }}</textarea>
        @error('description')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <div class="custom-control custom-switch">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                {{ old('status', $team->status) ? 'checked' : '' }}>
            <label class="custom-control-label" for="status">Active</label>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ $team->exists ? 'Update' : 'Save' }}
    </button>
    <a href="{{ route('admin.teams.index') }}" class="btn btn-default">Cancel</a>
</div>

@push('js')
    <script>
        (function () {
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
