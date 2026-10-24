@extends('adminlte::page')

@section('title', 'Edit Message')

@section('content_header')
    <h1>Update Message</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            {{-- Read-only summary: these fields cannot be edited --}}
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Received message (read only)</h3>
                </div>
                <div class="card-body">
                    <h5 class="mb-2">{{ $contact->subject }}</h5>
                    <p class="mb-2 text-muted">
                        <i class="fas fa-user"></i> {{ $contact->name }} ·
                        <i class="fas fa-envelope"></i> {{ $contact->email }} ·
                        <i class="fas fa-phone"></i> {{ $contact->phone }} ·
                        <i class="far fa-clock"></i> {{ $contact->created_at?->format('d M Y, H:i') }}
                    </p>
                    <div class="p-3 bg-light rounded">{!! nl2br(e($contact->message)) !!}</div>
                </div>
            </div>

            <div class="card card-info">
                <div class="card-header"><h3 class="card-title">Status and Response</h3></div>

                <form action="{{ route('admin.contacts.update', $contact) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="hidden" name="status" value="0">
                                <input type="checkbox" class="custom-control-input" id="status" name="status" value="1"
                                    {{ old('status', $contact->status) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="status">Resolved</label>
                            </div>
                            <small class="form-text text-muted">Switch off to keep the message as pending.</small>
                        </div>

                        <div class="form-group">
                            <label for="response">Response / Note</label>
                            <textarea id="response" name="response" rows="7" maxlength="5000"
                                      class="form-control @error('response') is-invalid @enderror"
                                      placeholder="What was done or replied? (max 5000 characters)">{{ old('response', $contact->response) }}</textarea>
                            @error('response')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">
                                Saved for your records. It is not emailed to the sender.
                            </small>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-default">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@stop
