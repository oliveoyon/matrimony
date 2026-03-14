@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>My Shortlist</h3>

    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:12px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="members">
        @forelse($shortlists as $item)
            @php
                $member = $item->target;
            @endphp
            <div class="member-card">
                <div class="member-img">
                    <img src="{{ $member->profile_image }}" alt="member">
                    <div class="badge">{{ $member->feature?->name ?? 'Free' }}</div>
                </div>
                <div class="member-info">
                    <h4>{{ $member->name }}</h4>
                    <p>{{ $member->presentAddress?->city ?? '-' }}, {{ $member->presentAddress?->country ?? '-' }}</p>
                    <div class="member-btns">
                        <a href="{{ route('profiles.show', $member->id) }}" class="btn btn-outline">View</a>
                        <form method="POST" action="{{ route('dashboard.shortlist.toggle', $member->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline">Remove</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No shortlisted members yet.</p>
        @endforelse
    </div>

    <div style="margin-top:16px;">
        {{ $shortlists->links() }}
    </div>
</div>
@endsection
