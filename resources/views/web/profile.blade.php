@extends('layouts.app')

@section('content')
<section class="section">
<div class="container">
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

    <div class="profile-grid">
        <div class="profile-left">
            <div class="profile-card">
                <img src="{{ $member->profile_image }}" class="profile-main-img">

                <h3 class="gradient-text">MM{{ str_pad((string) $member->id, 4, '0', STR_PAD_LEFT) }}</h3>
                <p>{{ $member->profile?->date_of_birth ? \Carbon\Carbon::parse($member->profile->date_of_birth)->age . ' yrs' : '-' }}, {{ $member->physical?->height ?? '-' }}</p>
                <p>{{ $member->presentAddress?->city ?? '-' }}, {{ $member->presentAddress?->country ?? '-' }}</p>

                <div class="profile-btns">
                    @auth
                        <form method="POST" action="{{ route('dashboard.interests.send', $member->id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn" {{ $canSendInterest ? '' : 'disabled' }}>
                                {{ $canSendInterest ? 'Interest' : 'Upgrade for Interest' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('member-login.form') }}" class="btn">Interest</a>
                    @endauth
                    @auth
                        <form method="POST" action="{{ route('dashboard.shortlist.toggle', $member->id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline">
                                {{ $isShortlisted ? 'Shortlisted' : 'Shortlist' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('dashboard.ignored.toggle', $member->id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline">
                                {{ $isIgnored ? 'Unignore' : 'Ignore' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ route('member-login.form') }}" class="btn btn-outline">Login</a>
                    @endauth
                    @if($canMessage)
                        <a href="{{ route('dashboard.messages.start', $member->id) }}" class="btn btn-outline">Message</a>
                    @else
                        <a href="{{ route('subscribe') }}" class="btn btn-outline">Upgrade to Message</a>
                    @endif
                </div>
            </div>

            <div class="profile-card">
                <h3>Basic Information</h3>
                <ul class="info-list">
                    <li><span>Name:</span> {{ $member->name }}</li>
                    <li><span>Religion:</span> {{ $member->profile?->religion ?? '-' }}</li>
                    <li><span>Marital Status:</span> {{ $member->profile?->marital_status ?? '-' }}</li>
                    <li><span>Height:</span> {{ $member->physical?->height ?? '-' }}</li>
                    <li><span>Weight:</span> {{ $member->physical?->weight ?? '-' }}</li>
                    <li><span>Blood Group:</span> {{ $member->physical?->blood_group ?? '-' }}</li>
                    <li>
                        <span>Mother Tongue:</span>
                        @php
                            $langs = $member->profile?->languages;
                            $langText = is_array($langs) ? implode(', ', $langs) : ($langs ?? '-');
                        @endphp
                        {{ $langText ?: '-' }}
                    </li>
                </ul>
            </div>

            <div class="profile-card">
                <h3>Location</h3>
                <ul class="info-list">
                    <li><span>City:</span> {{ $member->presentAddress?->city ?? '-' }}</li>
                    <li><span>Area:</span> {{ $member->presentAddress?->address ?? '-' }}</li>
                    <li><span>Country:</span> {{ $member->presentAddress?->country ?? '-' }}</li>
                </ul>
            </div>
        </div>

        <div class="profile-right">
            <div class="tabs">
                <button class="tab-btn active" data-tab="about">About</button>
                <button class="tab-btn" data-tab="partner">Partner Preference</button>
            </div>

            <div class="tab-content active" id="about">
                <div class="profile-card">
                    <h3>About Myself</h3>
                    <p>{{ $member->profile?->about_me ?? 'No description available.' }}</p>
                </div>

                <div class="profile-card">
                    <h3>Education</h3>
                    <ul class="info-list">
                        @forelse($member->educations as $edu)
                            <li><span>{{ $edu->degree ?? 'Degree' }}:</span> {{ $edu->institute ?? '-' }} ({{ $edu->ending_year ?? '-' }})</li>
                        @empty
                            <li>No education info available.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="profile-card">
                    <h3>Career</h3>
                    <ul class="info-list">
                        @forelse($member->careers as $career)
                            <li><span>{{ $career->designation ?? 'Role' }}:</span> {{ $career->company ?? '-' }}</li>
                        @empty
                            <li>No career info available.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="profile-card">
                    <h3>Family Information</h3>
                    <ul class="info-list">
                        <li><span>Father:</span> {{ $member->family?->father_name ?? '-' }} ({{ $member->family?->father_profession ?? '-' }})</li>
                        <li><span>Mother:</span> {{ $member->family?->mother_name ?? '-' }} ({{ $member->family?->mother_profession ?? '-' }})</li>
                        <li><span>Siblings:</span> Brothers {{ $member->family?->total_brother ?? 0 }}, Sisters {{ $member->family?->total_sister ?? 0 }}</li>
                    </ul>
                </div>
            </div>

            <div class="tab-content" id="partner">
                <div class="profile-card">
                    <h3>Partner Preference</h3>
                    <ul class="info-list">
                        <li><span>Age:</span> {{ $member->partnerExpectation?->min_age ?? '-' }} - {{ $member->partnerExpectation?->max_age ?? '-' }}</li>
                        <li><span>Height:</span> {{ $member->partnerExpectation?->min_height ?? '-' }} - {{ $member->partnerExpectation?->max_height ?? '-' }}</li>
                        <li><span>Education:</span> {{ $member->partnerExpectation?->min_degree ?? '-' }}</li>
                        <li><span>Profession:</span> {{ $member->partnerExpectation?->profession ?? '-' }}</li>
                        <li><span>Location:</span> {{ $member->partnerExpectation?->country ?? '-' }}</li>
                        <li><span>Religion:</span> {{ $member->partnerExpectation?->religion ?? '-' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection

@push('js')
<script>
document.querySelectorAll(".tab-btn").forEach(btn => {
  btn.addEventListener("click", function() {
    document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
    document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));
    this.classList.add("active");
    document.getElementById(this.dataset.tab).classList.add("active");
  });
});
</script>
@endpush
