@csrf

<div class="card-body">
    <div class="form-group">
        <label for="title">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $pageType->title) }}"
               placeholder="e.g. Static Page">
        @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="slug">Slug</label>
        <input type="text" id="slug" name="slug"
               class="form-control @error('slug') is-invalid @enderror"
               value="{{ old('slug', $pageType->slug) }}"
               placeholder="Auto-generated from the title if left empty">
        @error('slug')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">Lowercase, hyphen-separated. Leave empty to generate it from the title.</small>
    </div>

    <div class="form-group">
        <div class="custom-control custom-switch">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                {{ old('status', $pageType->status) ? 'checked' : '' }}>
            <label class="custom-control-label" for="status">Active</label>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ $pageType->exists ? 'Update' : 'Save' }}
    </button>
    <a href="{{ route('admin.page-types.index') }}" class="btn btn-default">Cancel</a>
</div>

@push('js')
    <script>
        // Auto-fill the slug while typing the title (only on the create form and while slug is untouched)
        (function () {
            const title = document.getElementById('title');
            const slug  = document.getElementById('slug');
            const isEdit = {{ $pageType->exists ? 'true' : 'false' }};
            let touched = isEdit || slug.value.length > 0;

            slug.addEventListener('input', () => touched = slug.value.length > 0);

            title.addEventListener('input', () => {
                if (touched) return;
                slug.value = title.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/[\s-]+/g, '-');
            });
        })();
    </script>
@endpush
