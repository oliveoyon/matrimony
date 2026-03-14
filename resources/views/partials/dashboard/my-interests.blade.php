@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>My Interests</h3>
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
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Sent</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($interests as $interest)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $interest->receiver->name }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $interest->receiver->presentAddress?->city ?? '-' }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ ucfirst($interest->status) }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $interest->created_at->diffForHumans() }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">
                            <a href="{{ route('profiles.show', $interest->receiver_id) }}" class="btn btn-outline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="padding:10px;text-align:center;">No interests sent yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:12px;">{{ $interests->links() }}</div>
</div>
@endsection
