@extends('adminlte::page')

@section('title', 'Message Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1>Message Details</h1>
        <div>
            <a href="{{ $contact->trashed() ? route('admin.contacts.trash') : route('admin.contacts.index') }}"
               class="btn btn-default">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            @if ($contact->trashed())
                <form action="{{ route('admin.contacts.restore', $contact->id) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Restore this message?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-undo"></i> Restore
                    </button>
                </form>
            @else
                <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: ' . $contact->subject) }}"
                   class="btn btn-outline-primary">
                    <i class="fas fa-reply"></i> Reply by email
                </a>

                <form action="{{ route('admin.contacts.toggle-status', $contact) }}"
                      method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    @if ($contact->status)
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-undo"></i> Mark as Pending
                        </button>
                    @else
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check"></i> Mark as Resolved
                        </button>
                    @endif
                </form>

                <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Edit
                </a>

                <form action="{{ route('admin.contacts.destroy', $contact) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Move this message to trash?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Move to Trash
                    </button>
                </form>
            @endif
        </div>
    </div>
@stop

@section('content')
    @include('admin.partials.alerts')

    @if ($contact->trashed())
        <div class="alert alert-warning">
            <i class="icon fas fa-exclamation-triangle"></i>
            This message is in the trash (deleted {{ $contact->deleted_at->format('d M Y, H:i') }}).
        </div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <h3 class="mb-3">{{ $contact->subject }}</h3>

            <table class="table table-sm table-borderless">
                <tr>
                    <th style="width: 160px;">Name</th>
                    <td>{{ $contact->name }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td><a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a></td>
                </tr>
                <tr>
                    <th>Received</th>
                    <td>{{ $contact->created_at?->format('d M Y, H:i') }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($contact->status)
                            <span class="badge badge-success">Resolved</span>
                        @else
                            <span class="badge badge-warning">Pending</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Last updated</th>
                    <td>{{ $contact->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                </tr>
            </table>

            <hr>
            <h5>Message</h5>
            <div class="p-3 bg-light rounded">{!! nl2br(e($contact->message)) !!}</div>

            <hr>
            <h5>Response / Note</h5>
            @if ($contact->response)
                <div class="p-3 border rounded">{!! nl2br(e($contact->response)) !!}</div>
            @else
                <p class="text-muted mb-0">No response recorded yet.</p>
            @endif
        </div>
    </div>
@stop
