@extends('adminlte::page')

@section('title', 'Contact Messages Trash')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Contact Messages Trash</h1>
        <div>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back to Messages
            </a>
            @can('isAdmin')
                @if ($contacts->total() > 0)
                    <form action="{{ route('admin.contacts.empty-trash') }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Permanently delete ALL messages in the trash? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-fire"></i> Empty Trash
                        </button>
                    </form>
                @endif
            @endcan
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.contacts.trash') }}">
                <div class="input-group input-group-sm" style="width: 340px;">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Search name, email or subject">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-default"><i class="fas fa-search"></i></button>
                        @if (request('q'))
                            <a href="{{ route('admin.contacts.trash') }}" class="btn btn-default">Reset</a>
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
                    <th>From</th>
                    <th>Subject</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 160px;">Deleted At</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($contacts as $contact)
                    <tr>
                        <td>{{ $contacts->firstItem() + $loop->index }}</td>
                        <td>
                            {{ $contact->name }}<br>
                            <small class="text-muted">{{ $contact->email }} · {{ $contact->phone }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($contact->subject, 60) }}</td>
                        <td>
                            @if ($contact->status)
                                <span class="badge badge-success">Resolved</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
                            @endif
                        </td>
                        <td>{{ $contact->deleted_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact->id) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>

                            <form action="{{ route('admin.contacts.restore', $contact->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Restore this message?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>

                            @can('isAdmin')
                                <form action="{{ route('admin.contacts.force-delete', $contact->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Permanently delete this message? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete permanently">
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                </form>
                            @endcan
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

        @if ($contacts->hasPages())
            <div class="card-footer clearfix">
                <div class="float-right">{{ $contacts->links() }}</div>
            </div>
        @endif
    </div>
@stop
