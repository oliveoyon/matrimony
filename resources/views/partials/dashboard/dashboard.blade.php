@extends('layouts.dashboard')

@section('dashboard-content')

<!-- DASHBOARD HERO -->
<div class="dashboard-hero">
    <h1 class="gradient-text">Welcome, {{ auth()->user()->name }}</h1>
    <p>Member ID: #M{{ auth()->user()->id }} | Joined: {{ auth()->user()->created_at->format('M Y') }}</p>
</div>

<!-- QUICK STATS -->
<div class="dashboard-cards">
    <div class="card stat-card soft-card">
        <h3>New Matches</h3>
        <p>{{ $newMatches ?? 0 }}</p>
    </div>
    <div class="card stat-card soft-card">
        <h3>Messages</h3>
        <p>{{ $messagesCount ?? 0 }}</p>
    </div>
    <div class="card stat-card soft-card">
        <h3>Profile Views</h3>
        <p>{{ $profileViews ?? 0 }}</p>
    </div>
    <div class="card stat-card soft-card">
        <h3>Favorites</h3>
        <p>{{ $favorites ?? 0 }}</p>
    </div>
</div>

<!-- MEMBERSHIP STATUS -->
<div class="dashboard-section">
    <h3>Membership Status</h3>
    @if(auth()->user()->hasActiveMembership())
        <p>Your current plan: <strong>{{ auth()->user()->feature->name ?? 'Premium' }}</strong></p>
        <p>Expires on: <strong>{{ optional(auth()->user()->membership_expired_at)->format('d M Y') ?? 'N/A' }}</strong></p>
    @else
        <p>Your premium membership is not active yet.</p>
        @if(!empty($latestPayment))
            <p>Latest payment request status:
                <strong>{{ ucfirst($latestPayment->status) }}</strong>
                (Plan: {{ $latestPayment->feature->name }}, Txn: {{ $latestPayment->transaction_id }})
            </p>
        @endif
        <a href="{{ route('subscribe') }}" class="btn btn-outline">Submit / Upgrade Plan</a>
    @endif
</div>

<!-- RECENT ACTIVITY -->
<div class="dashboard-section">
    <h3>Recent Activity</h3>
    <ul class="activity-list">
        @forelse($recentActivity as $activity)
            <li>
                <a href="#">{{ $activity['text'] }}</a>
                <span>{{ $activity['time'] }}</span>
            </li>
        @empty
            <li>No recent activity</li>
        @endforelse
    </ul>
</div>

<!-- SUGGESTED MATCHES -->
<div class="dashboard-section">
    <h3>Suggested Matches</h3>
    <div class="members">
        @forelse($suggestedMatches as $member)
            <div class="member-card">
                <div class="member-img">
                    <img src="{{ $member->profile_image }}" alt="Member">
                    <div class="online"></div>
                </div>
                <div class="member-info">
                    <h4>{{ $member->name }}</h4>
                    <p>
                        Age: {{ $member->profile && $member->profile->date_of_birth ? \Carbon\Carbon::parse($member->profile->date_of_birth)->age : '-' }} |
                        {{ $member->presentAddress ? $member->presentAddress->city : '-' }}
                    </p>
                    <div class="member-btns">
                        <a href="{{ route('profiles.show', $member->id) }}" class="btn btn-outline">View</a>
                        <form method="POST" action="{{ route('dashboard.shortlist.toggle', $member->id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline">
                                {{ in_array($member->id, $shortlistedUserIds ?? [], true) ? 'Shortlisted' : 'Shortlist' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p>No suggested matches yet.</p>
        @endforelse
    </div>
</div>

@endsection

@push('css')
<style>
/* DASHBOARD HERO */
.dashboard-hero {
    background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('img/5.jpg') }}') center/cover no-repeat;
    padding: 80px 20px;
    text-align: center;
    color: #fff;
    border-radius: 16px;
    margin-bottom: 40px;
}

.gradient-text {
    background: linear-gradient(90deg, #f97316, #fb923c);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* QUICK STATS CARDS */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.card.stat-card {
    padding: 20px 25px;
    border-radius: 12px;
    color: #fff;
    font-weight: 600;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

/* Soft Gradient Backgrounds */
.card.stat-card:nth-child(1) { background: linear-gradient(135deg, #fcb69f, #ffecd2); } /* Peach */
.card.stat-card:nth-child(2) { background: linear-gradient(135deg, #a1c4fd, #c2e9fb); } /* Soft Blue */
.card.stat-card:nth-child(3) { background: linear-gradient(135deg, #d4fc79, #96e6a1); } /* Soft Green */
.card.stat-card:nth-child(4) { background: linear-gradient(135deg, #fbc2eb, #a6c1ee); } /* Lavender */

.card.stat-card h3 {
    font-size: 16px;
    margin-bottom: 10px;
}

.card.stat-card p {
    font-size: 22px;
    font-weight: 700;
}

/* RECENT ACTIVITY */
.dashboard-section h3 {
    font-size: 20px;
    margin-bottom: 20px;
}

.activity-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.activity-list li {
    display: flex;
    justify-content: space-between;
    padding: 12px 15px;
    background: #f9f9f9;
    border-radius: 10px;
    margin-bottom: 10px;
    font-size: 14px;
}

/* SUGGESTED MATCHES */
.members {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
}

.member-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s, box-shadow 0.3s;
}

.member-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}

.member-img {
    position: relative;
    width: 100%;
    height: 160px;
    overflow: hidden;
}

.member-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.online {
    position: absolute;
    bottom: 8px;
    right: 8px;
    width: 12px;
    height: 12px;
    background: #34d399;
    border-radius: 50%;
    border: 2px solid #fff;
}

.member-info {
    padding: 12px 15px;
    text-align: center;
}

.member-info h4 {
    font-size: 16px;
    margin-bottom: 5px;
}

.member-info p {
    font-size: 14px;
    color: #666;
    margin-bottom: 10px;
}

.member-btns a {
    display: inline-block;
    margin: 0 4px;
    padding: 6px 12px;
    border-radius: 8px;
    border: 1px solid #f97316;
    color: #f97316;
    text-decoration: none;
    font-size: 13px;
    transition: 0.3s;
}

.member-btns a:hover {
    background: #f97316;
    color: #fff;
}
</style>
@endpush
