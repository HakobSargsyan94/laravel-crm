@extends('layouts.admin')

@section('title', 'Ticket #' . $ticket->id)

@section('content')
    <div class="card">
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif

        <h2 class="page-title">Ticket #{{ $ticket->id }}</h2>
        <p class="muted">Created {{ $ticket->created_at->format('Y-m-d H:i') }}</p>

        <div class="ticket-details">
            <div>
                <strong>Customer</strong>
                <div>{{ $ticket->customer->name }}</div>
                <div class="muted">{{ $ticket->customer->email }}</div>
                <div class="muted">{{ $ticket->customer->phone }}</div>
            </div>

            <div>
                <strong>Subject</strong>
                <div>{{ $ticket->subject }}</div>
            </div>

            <div>
                <strong>Message</strong>
                <div>{{ $ticket->body }}</div>
            </div>

            <div>
                <strong>Status</strong>
                <div class="status-row">
                    <span class="status-pill {{ $ticket->status->value }}">{{ $ticket->status->label() }}</span>
                    @if ($ticket->manager_response_at)
                        <span class="muted">Responded: {{ $ticket->manager_response_at->format('Y-m-d H:i') }}</span>
                    @endif
                </div>
            </div>

            <div>
                <strong>Attachments</strong>
                <div>
                    @if ($ticket->attachments->isEmpty())
                        <div class="muted">No attachments.</div>
                    @else
                        <ul class="attachments-list">
                            @foreach ($ticket->attachments as $attachment)
                                <li>
                                    <a href="{{ Storage::disk('public')->url($attachment->path) }}" target="_blank" rel="noopener">
                                        {{ $attachment->original_name }}
                                    </a>
                                    <span class="muted">({{ number_format($attachment->size / 1024, 1) }} KB)</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <form class="status-form" method="post" action="{{ route('admin.tickets.update-status', $ticket) }}">
            @csrf
            @method('PATCH')
            <div class="status-form-actions">
                <select name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected($ticket->status->value === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
                <button class="btn" type="submit">Update status</button>
                <a class="btn btn-secondary" href="{{ route('admin.tickets.index') }}">Back to list</a>
            </div>
        </form>
    </div>
@endsection
