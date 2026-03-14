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
            <div style="text-align:center; margin-bottom:25px;">
                <h2 class="gradient-text" style="font-size:32px;">Browse Members</h2>
                <p style="color:#777;">Find your perfect life partner from verified profiles</p>
            </div>

            <div class="main-layout">
                <div class="sidebar">
                    <h3>Search Filter</h3>

                    <form method="GET" action="{{ route('members') }}">
                        <select name="looking_for">
                            <option value="">Looking For</option>
                            <option value="bride" @selected(request('looking_for') === 'bride')>Bride</option>
                            <option value="groom" @selected(request('looking_for') === 'groom')>Groom</option>
                        </select>
                        <input type="number" name="age_from" min="18" max="100" value="{{ request('age_from') }}" placeholder="Age from">
                        <input type="number" name="age_to" min="18" max="100" value="{{ request('age_to') }}" placeholder="Age to">
                        <select name="religion">
                            <option value="">Religion</option>
                            @foreach(($religions ?? []) as $religion)
                                <option value="{{ $religion }}" @selected(request('religion') === $religion)>{{ $religion }}</option>
                            @endforeach
                        </select>

                        <button class="btn" style="width:100%; margin-top:5px;">Search</button>
                    </form>
                </div>

                <div>
                    <div class="members">
                        @forelse ($members as $member)
                            <div class="member-card">
                                <div class="member-img">
                                    <img src="{{ $member->profile_image }}" alt="member">
                                    <div class="badge">{{ $member->feature?->name ?? 'Free' }}</div>
                                    <div class="online"></div>

                                    <div class="hover-actions">
                                        @auth
                                            <form method="POST" action="{{ route('dashboard.interests.send', $member->id) }}" style="display:inline;">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="icon icon-btn"
                                                    title="{{ $canSendInterest ? 'Send Interest' : 'Interest limit reached' }}"
                                                    {{ $canSendInterest ? '' : 'disabled' }}>
                                                    <i class="fa fa-heart"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('dashboard.ignored.toggle', $member->id) }}" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="icon icon-btn" title="{{ in_array($member->id, $ignoredUserIds ?? [], true) ? 'Unignore Member' : 'Ignore Member' }}">
                                                    <i class="fa {{ in_array($member->id, $ignoredUserIds ?? [], true) ? 'fa-user-check' : 'fa-user-slash' }}"></i>
                                                </button>
                                            </form>
                                            @if ($canMessage)
                                                <a href="{{ route('dashboard.messages.start', $member->id) }}" class="icon" title="Message">
                                                    <i class="fa fa-envelope"></i>
                                                </a>
                                            @else
                                                <button type="button" class="icon icon-btn" title="Messaging not available in your current plan" disabled>
                                                    <i class="fa fa-envelope"></i>
                                                </button>
                                            @endif
                                        @else
                                            <a href="{{ route('member-login.form') }}" class="icon" title="Login to send interest"><i class="fa fa-heart"></i></a>
                                            <a href="{{ route('member-login.form') }}" class="icon" title="Login to ignore member"><i class="fa fa-user-slash"></i></a>
                                            <a href="{{ route('member-login.form') }}" class="icon" title="Login to message"><i class="fa fa-envelope"></i></a>
                                        @endauth
                                    </div>
                                </div>

                                <div class="member-info">
                                    <h4>ID: MM{{ str_pad((string) $member->id, 4, '0', STR_PAD_LEFT) }}</h4>
                                    <p>
                                        {{ $member->profile?->date_of_birth ? \Carbon\Carbon::parse($member->profile->date_of_birth)->age . ' yrs' : '-' }},
                                        {{ $member->physical?->height ?? '-' }}
                                    </p>
                                    <p>{{ $member->presentAddress?->city ?? '-' }}, {{ $member->presentAddress?->country ?? '-' }}</p>

                                    <div class="member-btns">
                                        <a href="{{ route('profiles.show', $member->id) }}" class="btn">Profile</a>
                                        @auth
                                            <form method="POST" action="{{ route('dashboard.shortlist.toggle', $member->id) }}" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-outline">
                                                    {{ in_array($member->id, $shortlistedUserIds ?? [], true) ? 'Shortlisted' : 'Shortlist' }}
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('member-login.form') }}" class="btn btn-outline">Login</a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p>No members found for your current visibility/filter.</p>
                        @endforelse
                    </div>

                    @if ($members->hasPages())
                        <div class="members-pagination" style="margin-top:40px;">
                            <nav aria-label="Members pagination">
                                @php
                                    $currentPage = $members->currentPage();
                                    $lastPage = $members->lastPage();
                                    $startPage = max(1, $currentPage - 2);
                                    $endPage = min($lastPage, $currentPage + 2);
                                @endphp

                                @if ($members->onFirstPage())
                                    <span class="page-link is-disabled" aria-disabled="true">&lsaquo;</span>
                                @else
                                    <a class="page-link" href="{{ $members->previousPageUrl() }}" rel="prev" aria-label="Previous page">&lsaquo;</a>
                                @endif

                                @if ($startPage > 1)
                                    <a class="page-link" href="{{ $members->url(1) }}">1</a>
                                    @if ($startPage > 2)
                                        <span class="page-link is-ellipsis" aria-hidden="true">...</span>
                                    @endif
                                @endif

                                @foreach ($members->getUrlRange($startPage, $endPage) as $page => $url)
                                    @if ($page == $members->currentPage())
                                        <span class="page-link is-active" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if ($endPage < $lastPage)
                                    @if ($endPage < $lastPage - 1)
                                        <span class="page-link is-ellipsis" aria-hidden="true">...</span>
                                    @endif
                                    <a class="page-link" href="{{ $members->url($lastPage) }}">{{ $lastPage }}</a>
                                @endif

                                @if ($members->hasMorePages())
                                    <a class="page-link" href="{{ $members->nextPageUrl() }}" rel="next" aria-label="Next page">&rsaquo;</a>
                                @else
                                    <span class="page-link is-disabled" aria-disabled="true">&rsaquo;</span>
                                @endif
                            </nav>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@push('css')
<style>
    .hover-actions .icon-btn {
        border: none;
        padding: 0;
    }

    .hover-actions .icon-btn:disabled {
        cursor: not-allowed;
        opacity: 0.55;
    }

    .members-pagination nav {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .members-pagination .page-link {
        align-items: center;
        display: inline-flex;
        justify-content: center;
        min-width: 44px;
        height: 44px;
        padding: 0 14px;
        border-radius: 12px;
        border: 1px solid #d7e4df;
        background: #fff;
        color: #33544d;
        font-size: 14px;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        box-shadow: 0 8px 24px rgba(15, 118, 110, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease, background 0.25s ease;
    }

    .members-pagination .page-link:hover {
        transform: translateY(-2px);
        border-color: #0f766e;
        box-shadow: 0 12px 28px rgba(15, 118, 110, 0.14);
    }

    .members-pagination .page-link.is-active {
        background: linear-gradient(45deg, #16a34a, #0f766e);
        border-color: transparent;
        color: #fff;
        box-shadow: 0 14px 28px rgba(15, 118, 110, 0.22);
    }

    .members-pagination .page-link.is-disabled {
        color: #9aa8a3;
        background: #f5f8f7;
        box-shadow: none;
        cursor: not-allowed;
    }

    .members-pagination .page-link.is-ellipsis {
        min-width: auto;
        padding: 0 4px;
        border: none;
        background: transparent;
        box-shadow: none;
        color: #7a8b85;
        pointer-events: none;
    }

    @media (max-width: 640px) {
        .members-pagination nav {
            gap: 8px;
        }

        .members-pagination .page-link {
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
        }
    }
</style>
@endpush
