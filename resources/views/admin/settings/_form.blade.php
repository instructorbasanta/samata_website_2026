@csrf

<div class="card-body">
    <div class="form-group">
        <label for="title">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $setting->title) }}"
               placeholder="e.g. School Phone">
        @error('title')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="key">Key <span class="text-danger">*</span></label>
        <input type="text" id="key" name="key"
               class="form-control @error('key') is-invalid @enderror"
               value="{{ old('key', $setting->key) }}"
               placeholder="e.g. school_phone"
            {{ $setting->exists ? 'readonly' : '' }}>
        @error('key')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
        <small class="form-text text-muted">
            @if ($setting->exists)
                The key cannot be changed because it is used in code.
            @else
                Lowercase letters, numbers and underscores only. Used in code, e.g. <code>Setting::getValue('school_phone')</code>.
            @endif
        </small>
    </div>

    <div class="form-group">
        <label for="value">Value</label>
        <textarea id="value" name="value" rows="4"
                  class="form-control  @error('value') is-invalid @enderror"
                  placeholder="Setting value">{{ old('value', $setting->value) }}</textarea>
        @error('value')
        <span class="invalid-feedback">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <div class="custom-control custom-switch">
            <input type="hidden" name="status" value="0">
            <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                {{ old('status', $setting->status) ? 'checked' : '' }}>
            <label class="custom-control-label" for="status">Active</label>
        </div>
    </div>
</div>

<div class="card-footer">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> {{ $setting->exists ? 'Update' : 'Save' }}
    </button>
    <a href="{{ route('admin.settings.index') }}" class="btn btn-default">Cancel</a>
</div>
