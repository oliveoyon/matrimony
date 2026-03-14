@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>Interest Requests</h3>
    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:12px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;">{{ $errors->first() }}</div>
    @endif

    <div style="overflow-x:auto;background:#fff;border-radius:10px;padding:8px;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Member</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Location</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Status</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Received</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($interests as $interest)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $interest->sender->name }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $interest->sender->presentAddress?->city ?? '-' }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ ucfirst($interest->status) }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $interest->created_at->diffForHumans() }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">
                            <a href="{{ route('profiles.show', $interest->sender_id) }}" class="btn btn-outline">View</a>
                            @if($interest->status === 'pending')
                                <form method="POST" action="{{ route('dashboard.interests.respond', $interest) }}" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="decision" value="accepted">
                                    <button type="submit" class="btn btn-outline">Accept</button>
                                </form>
                                <form method="POST" action="{{ route('dashboard.interests.respond', $interest) }}" style="display:inline;">
                                    @csrf
                                    <input type="hidden" name="decision" value="rejected">
                                    <button type="submit" class="btn btn-outline">Reject</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:10px;text-align:center;">No interest requests yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:12px;">{{ $interests->links() }}</div>
</div>
@endsection
