@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>Who Viewed My Profile</h3>

    <div class="members">
        @forelse($views as $view)
            @php
                $member = $view->viewer;
            @endphp
            <div class="member-card">
                <div class="member-img">
                    <img src="{{ $member->profile_image }}" alt="member">
                    <div class="badge">{{ $member->feature?->name ?? 'Free' }}</div>
                </div>
                <div class="member-info">
                    <h4>{{ $member->name }}</h4>
                    <p>{{ $member->presentAddress?->city ?? '-' }}, {{ $member->presentAddress?->country ?? '-' }}</p>
                    <p style="font-size:12px;color:#777;">Viewed {{ $view->created_at->diffForHumans() }}</p>
                    <div class="member-btns">
                        <a href="{{ route('profiles.show', $member->id) }}" class="btn btn-outline">View</a>
                        <a href="{{ route('dashboard.messages.start', $member->id) }}" class="btn btn-outline">Message</a>
                    </div>
                </div>
            </div>
        @empty
            <p>No profile views yet.</p>
        @endforelse
    </div>

    <div style="margin-top:16px;">
        {{ $views->links() }}
    </div>
</div>
@endsection
