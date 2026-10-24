@extends('adminlte::page')

@section('title', 'Settings')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Settings</h1>
        <div>
            <a href="{{ route('admin.settings.trash') }}" class="btn btn-outline-secondary">
                <i class="fas fa-trash-restore"></i> Trash
                @if ($trashedCount > 0)
                    <span class="badge badge-danger">{{ $trashedCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.settings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Setting
            </a>
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.settings.index') }}" class="form-inline">
                <div class="input-group input-group-sm" style="width: 300px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title, key or value">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.settings.index') }}" class="btn btn-default">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Title</th>
                    <th>Key</th>
                    <th>Value</th>
                    <th style="width: 90px;">Status</th>
                    <th style="width: 150px;">Updated</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($settings as $setting)
                    <tr>
                        <td>{{ $settings->firstItem() + $loop->index }}</td>
                        <td>{{ $setting->title }}</td>
                        <td><code>{{ $setting->key }}</code></td>
                        <td>{{ \Illuminate\Support\Str::limit($setting->value, 60) }}</td>
                        <td>
                            @if ($setting->status)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>{{ $setting->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.settings.edit', $setting) }}"
                               class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.settings.destroy', $setting) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this setting?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No settings found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if ($settings->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $settings->links() }}</div>
            </div>
        @endif
    </div>
@stop
