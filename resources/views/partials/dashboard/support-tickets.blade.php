@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>Support Tickets</h3>
    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:12px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('dashboard.tickets.store') }}" style="margin-bottom:16px;background:#fff;padding:12px;border-radius:10px;">
        @csrf
        <div style="margin-bottom:8px;">
            <input type="text" name="subject" class="form-input" placeholder="Subject" required>
        </div>
        <div style="margin-bottom:8px;">
            <textarea name="message" rows="4" class="form-input" placeholder="Describe your issue..." required></textarea>
        </div>
        <button type="submit" class="btn">Create Ticket</button>
    </form>

    <div style="overflow-x:auto;background:#fff;border-radius:10px;padding:8px;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Subject</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Status</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Created</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Admin Reply</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">
                            <strong>{{ $ticket->subject }}</strong><br>
                            <small>{{ \Illuminate\Support\Str::limit($ticket->message, 120) }}</small>
                        </td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ ucfirst(str_replace('_', ' ', $ticket->status)) }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $ticket->created_at->diffForHumans() }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $ticket->admin_reply ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="padding:10px;text-align:center;">No tickets created yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:12px;">{{ $tickets->links() }}</div>
</div>
@endsection
