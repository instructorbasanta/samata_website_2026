@extends('adminlte::page')

@section('title', 'Settings Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Settings Trash</h1>
        <div>
            <a href="{{ route('admin.settings.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Settings
            </a>
            @if ($settings->total() > 0)
                <form action="{{ route('admin.settings.empty-trash') }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Permanently delete ALL items in the trash? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-fire"></i> Empty Trash
                    </button>
                </form>
            @endif
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.settings.trash') }}">
                <div class="input-group input-group-sm" style="width: 300px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search title or key">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.settings.trash') }}" class="btn btn-default">Reset</a>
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
                    <th style="width: 160px;">Deleted At</th>
                    <th style="width: 150px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($settings as $setting)
                    <tr>
                        <td>{{ $settings->firstItem() + $loop->index }}</td>
                        <td>{{ $setting->title }}</td>
                        <td><code>{{ $setting->key }}</code></td>
                        <td>{{ \Illuminate\Support\Str::limit($setting->value, 60) }}</td>
                        <td>{{ $setting->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.settings.restore', $setting->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this setting?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            <form action="{{ route('admin.settings.force-delete', $setting->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Permanently delete this setting? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete permanently">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-trash-alt fa-2x mb-2 d-block"></i>
                            The trash is empty.
                        </td>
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
