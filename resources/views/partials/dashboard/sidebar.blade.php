<div class="dashboard-sidebar">
    <div class="sidebar-card profile-card">
        <img src="{{ auth()->user()->profile_image }}" 
             alt="Profile" class="sidebar-profile-img">
        <h3>{{ auth()->user()->name }}</h3>
        <p>
            Age: {{ auth()->user()->profile && auth()->user()->profile->date_of_birth ? \Carbon\Carbon::parse(auth()->user()->profile->date_of_birth)->age : '-' }} |
            {{ auth()->user()->presentAddress ? auth()->user()->presentAddress->city : 'City' }},
            {{ auth()->user()->presentAddress ? auth()->user()->presentAddress->country : 'Country' }}
        </p>
        @if(auth()->user()->hasActiveMembership())
            <span class="premium-badge">{{ auth()->user()->feature->name ?? 'Premium' }}</span>
        @endif
    </div>

    <div class="sidebar-card">
        <h3>Dashboard Menu</h3>
        <ul class="dashboard-links soft-links">
            <li><a href="{{ route('dash') }}">Dashboard</a></li>
            <li><a href="{{ route('dashboard.subscription') }}">Purchase History</a></li>
            <li><a href="{{ route('subscribe') }}">Submit Payment</a></li>
            <li><a href="{{ route('dashboard.gallery') }}">Gallery</a></li>
            <li><a href="{{ route('dashboard.shortlist') }}">Shortlist</a></li>
            <li><a href="{{ route('dashboard.shortlisted-by') }}">Shortlisted Me</a></li>
            <li><a href="{{ route('dashboard.profile-views') }}">Who Viewed Me</a></li>
            <li><a href="{{ route('dashboard.interests.sent') }}">My Interest</a></li>
            <li><a href="{{ route('dashboard.interests.received') }}">Interest Request</a></li>
            <li><a href="{{ route('dashboard.ignored.index') }}">Ignored Lists</a></li>
            <li>
                <a href="{{ route('dashboard.messages') }}">
                    Messages
                    @if(($unreadMessagesCount ?? 0) > 0)
                        <span style="background:#dc2626;color:#fff;border-radius:999px;padding:1px 7px;font-size:11px;margin-left:6px;display:inline-block;">
                            {{ $unreadMessagesCount }}
                        </span>
                    @endif
                </a>
            </li>
            <li><a href="{{ route('dashboard.tickets') }}">Support Tickets</a></li>
            <li><a href="{{ route('dashboard.settings.edit') }}">Profile Settings</a></li>
            <li><a href="{{ route('dashboard.password.edit') }}">Change Password</a></li>
        </ul>
    </div>
</div>
