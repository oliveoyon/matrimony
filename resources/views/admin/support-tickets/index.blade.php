@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0">Support Tickets</h3>
        <div>
            <a href="{{ route('admin.support-tickets.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
            <a href="{{ route('admin.support-tickets.index', ['status' => 'open']) }}" class="btn btn-sm {{ $status === 'open' ? 'btn-warning' : 'btn-outline-warning' }}">Open</a>
            <a href="{{ route('admin.support-tickets.index', ['status' => 'in_progress']) }}" class="btn btn-sm {{ $status === 'in_progress' ? 'btn-info' : 'btn-outline-info' }}">In Progress</a>
            <a href="{{ route('admin.support-tickets.index', ['status' => 'closed']) }}" class="btn btn-sm {{ $status === 'closed' ? 'btn-success' : 'btn-outline-success' }}">Closed</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->id }}</td>
                            <td>{{ $ticket->user->name }}<br><small>{{ $ticket->user->email }}</small></td>
                            <td>{{ $ticket->subject }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($ticket->message, 120) }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</td>
                            <td style="min-width:340px;">
                                <form method="POST" action="{{ route('admin.support-tickets.reply', $ticket) }}" class="mb-2">
                                    @csrf
                                    <textarea name="admin_reply" rows="2" class="form-control form-control-sm mb-1" placeholder="Write reply...">{{ $ticket->admin_reply }}</textarea>
                                    <div class="input-group input-group-sm">
                                        <select name="status" class="form-control">
                                            <option value="open" @selected($ticket->status === 'open')>Open</option>
                                            <option value="in_progress" @selected($ticket->status === 'in_progress')>In Progress</option>
                                            <option value="closed" @selected($ticket->status === 'closed')>Closed</option>
                                        </select>
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary">Save Reply</button>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No support tickets found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $tickets->links() }}</div>
    </div>
</div>
@endsection
