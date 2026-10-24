@extends('adminlte::page')

@section('title', 'Contact Messages')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            Contact Messages
            @if ($pendingCount > 0)
                <span class="badge badge-danger" title="Pending messages">{{ $pendingCount }} pending</span>
            @endif
        </h1>
        <a href="{{ route('admin.contacts.trash') }}" class="btn btn-outline-secondary">
            <i class="fas fa-trash-restore"></i> Trash
            @if ($trashedCount > 0)
                <span class="badge badge-danger">{{ $trashedCount }}</span>
            @endif
        </a>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('admin.contacts.index') }}" class="form-inline">
                <input type="text" name="q" value="{{ request('q') }}"
                       class="form-control form-control-sm mr-2 mb-1"
                       placeholder="Search name, email, phone or subject"
                       style="width: 300px;">
                <select name="status" class="form-control form-control-sm mr-2 mb-1">
                    <option value="">All statuses</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Pending</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Resolved</option>
                </select>
                <button type="submit" class="btn btn-sm btn-default mr-1 mb-1"><i class="fas fa-search"></i> Filter</button>
                @if (request('q') || (request('status') !== null && request('status') !== ''))
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-default mb-1">Reset</a>
                @endif
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>From</th>
                    <th>Subject</th>
                    <th style="width: 160px;">Received</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 190px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($contacts as $contact)
                    <tr class="{{ $contact->status ? '' : 'font-weight-bold' }}">
                        <td>{{ $contacts->firstItem() + $loop->index }}</td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact) }}">{{ $contact->name }}</a><br>
                            <small class="text-muted font-weight-normal">
                                {{ $contact->email }} · {{ $contact->phone }}
                            </small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($contact->subject, 60) }}</td>
                        <td>{{ $contact->created_at?->format('d M Y, H:i') }}</td>
                        <td>
                            @if ($contact->status)
                                <span class="badge badge-success">Resolved</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact) }}"
                               class="btn btn-sm btn-primary" title="View details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.contacts.edit', $contact) }}"
                               class="btn btn-sm btn-info" title="Edit status / response">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.contacts.toggle-status', $contact) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                @if ($contact->status)
                                    <button type="submit" class="btn btn-sm btn-secondary" title="Mark as pending">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-success" title="Mark as resolved">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                            </form>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Move this message to trash?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Move to trash">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            No messages found.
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
