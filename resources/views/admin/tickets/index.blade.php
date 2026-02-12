@extends('layouts.admin')

@section('title', 'Tickets')

@section('content')
    <div class="card">
        <h2 class="page-title">Tickets</h2>
        <p class="muted">Filter and review incoming requests.</p>

        <form method="get" class="filters">
            <div>
                <label class="muted" for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="muted" for="email">Email</label>
                <input id="email" name="email" type="text" value="{{ $filters['email'] ?? '' }}">
            </div>
            <div>
                <label class="muted" for="phone">Phone</label>
                <input id="phone" name="phone" type="text" value="{{ $filters['phone'] ?? '' }}">
            </div>
            <div>
                <label class="muted" for="date_from">From</label>
                <input id="date_from" name="date_from" type="date" value="{{ $filters['date_from'] ?? '' }}">
            </div>
            <div>
                <label class="muted" for="date_to">To</label>
                <input id="date_to" name="date_to" type="date" value="{{ $filters['date_to'] ?? '' }}">
            </div>
            <div class="filters-actions">
                <button class="btn" type="submit">Apply</button>
            </div>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Subject</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td>#{{ $ticket->id }}</td>
                        <td>{{ $ticket->subject }}</td>
                        <td>
                            {{ $ticket->customer->name }}<br>
                            <span class="muted">{{ $ticket->customer->email }}</span>
                        </td>
                        <td>
                            <span class="status-pill {{ $ticket->status->value }}">
                                {{ $ticket->status->label() }}
                            </span>
                        </td>
                        <td>{{ $ticket->created_at->format('Y-m-d H:i') }}</td>
                        <td><a class="btn btn-secondary" href="{{ route('admin.tickets.show', $ticket->id) }}">View</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="muted">No tickets found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="table-footer">
            {{ $tickets->links() }}
        </div>
    </div>
@endsection
