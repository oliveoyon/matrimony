@extends('layouts.app')

@section('content')
    <!-- HERO -->
    <section class="hero">
        <div class="hero-slides" aria-hidden="true">
            <div class="hero-slide hero-slide-1"></div>
            <div class="hero-slide hero-slide-2"></div>
            <div class="hero-slide hero-slide-3"></div>
        </div>
        <div class="container">
            <h1>Find Your Perfect Life Partner</h1>
            <p>Trusted Matrimony Platform of Bangladesh</p>

            <div class="search-box">
                <form method="GET" action="{{ route('members') }}">
                    <select name="looking_for">
                        <option value="">Looking For</option>
                        <option value="bride" @selected(request('looking_for') === 'bride')>Bride</option>
                        <option value="groom" @selected(request('looking_for') === 'groom')>Groom</option>
                    </select>
                    <input type="number" name="age_from" min="18" max="100" value="{{ request('age_from') }}" placeholder="Age from" />
                    <input type="number" name="age_to" min="18" max="100" value="{{ request('age_to') }}" placeholder="Age to" />
                    <select name="religion">
                        <option value="">Religion</option>
                        @foreach(($religions ?? []) as $religion)
                            <option value="{{ $religion }}" @selected(request('religion') === $religion)>{{ $religion }}</option>
                        @endforeach
                    </select>
                    <button class="btn">Search</button>
                </form>
            </div>
        </div>
    </section>

    <!-- ABOUT MOON MATRIMONY -->
    <section class="section about-section">
        <div class="container">
            <div class="about-grid">
                <!-- TEXT -->
                <div class="about-text">
                    <h2 class="gradient-text about-title">About Gulshan Marriage Media</h2>

                    <p class="about-desc">
                        Moon Matrimony is a trusted and modern matrimony platform designed
                        to connect hearts and families across Bangladesh and worldwide.
                        Our mission is to help individuals find a compatible life partner
                        through a secure, smart, and respectful matchmaking experience.
                    </p>

                    <p class="about-desc">
                        With verified profiles, advanced search, privacy protection, and
                        dedicated support, Moon Matrimony ensures a safe and meaningful
                        journey towards marriage. Thousands of happy couples have already
                        started their new life through our platform.
                    </p>

                    <div class="about-buttons">
                        <a href="{{ route('register.step1') }}" class="btn">Create Profile</a>
                        <a href="{{ route('members') }}" class="btn btn-outline">Browse Members</a>
                    </div>
                </div>

                <!-- IMAGE -->
                <div class="about-image">
                    <img src="{{ asset('img/5.jpg') }}" alt="image">
                </div>
            </div>
        </div>
    </section>
    <!-- MEMBERS -->
    <section class="section">
        <div class="container">
            <h2 class="gradient-text" style="text-align: center; font-size: 32px">
                Featured Members
            </h2>

            <div class="main-layout">
                <div class="sidebar">
                    <h3>Filter Search</h3>
                    <form method="GET" action="{{ route('members') }}">
                        <input type="number" name="age_from" min="18" max="100" value="{{ request('age_from') }}" placeholder="Age from" />
                        <input type="number" name="age_to" min="18" max="100" value="{{ request('age_to') }}" placeholder="Age to" />
                        <select name="religion">
                            <option value="">Religion</option>
                            @foreach(($religions ?? []) as $religion)
                                <option value="{{ $religion }}" @selected(request('religion') === $religion)>{{ $religion }}</option>
                            @endforeach
                        </select>
                        <button class="btn" style="width: 100%">Search</button>
                    </form>
                </div>

                <div class="members">
                    @forelse($featuredMembers as $member)
                        <div class="member-card">
                            <div class="member-img">
                                <img src="{{ $member->profile_image }}" alt="member" />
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
                                <h4>ID MM{{ str_pad((string) $member->id, 4, '0', STR_PAD_LEFT) }}</h4>
                                <p>
                                    {{ $member->profile?->profession ?? 'Member' }} |
                                    {{ $member->profile?->date_of_birth ? \Carbon\Carbon::parse($member->profile->date_of_birth)->age . ' yrs' : '-' }} |
                                    {{ $member->presentAddress?->state ?? '-' }}
                                </p>
                                <div class="member-btns">
                                    <a href="{{ route('profiles.show', $member->id) }}" class="btn">View</a>
                                    <a href="{{ route('members') }}" class="btn btn-outline">Browse</a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>No featured members available right now.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
    <!-- SUCCESS STORIES -->
    <section class="success-section">
        <div class="container">
            <h2 class="success-title">Success Stories</h2>

            <div class="success-grid">
                @forelse($latestSuccessStories as $story)
                    <div class="success-item">
                        <img src="{{ $story->feature_image_url ?? asset('img/1.jpg') }}" alt="{{ $story->title }}" />
                        <div class="success-overlay">
                            <h4>{{ $story->title }}</h4>
                            @if($story->married_at)
                                <p style="font-size:13px;margin-bottom:10px;">Married: {{ $story->married_at->format('M Y') }}</p>
                            @endif
                            <a href="{{ route('success.show', $story->slug) }}" class="success-btn">View Story</a>
                        </div>
                    </div>
                @empty
                    <p style="grid-column:1 / -1;text-align:center;color:#fff;">No success stories available right now.</p>
                @endforelse
            </div>

            <div style="text-align:center; margin-top:28px;">
                <a href="{{ route('success') }}" class="btn btn-outline" style="background:#fff;color:#0f766e;border-color:#fff;">View More Stories</a>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2>Create Your Profile & Find Match Today</h2>
            <p>Join thousands of happy marriages</p> <br>
            <a href="{{ route('register.step1') }}" class="btn" style="background: #fff; color: #0f766e; margin-top: 15px;">
                Create Free Account
            </a>
        </div>
    </section>
    <!-- PACKAGES -->
    <section class="section">
        <div class="container">
            <h2 class="gradient-text" style="text-align: center; font-size: 32px">
                Membership Plans
            </h2>

            <div class="packages">
                @forelse ($features as $feature)
                    <div class="package">
                        <h3>{{ $feature->name }}</h3>
                        <div class="price gradient-text">BDT {{ number_format((float) $feature->price, 2) }}</div>
                        <ul>
                            <li>{{ $feature->duration_days ? $feature->duration_days . ' Days' : 'Flexible Duration' }}</li>
                            <li>{{ is_null($feature->interest_limit) ? 'Unlimited Interests' : $feature->interest_limit . ' Interests' }}</li>
                            <li>{{ is_null($feature->message_limit) ? 'Unlimited Messages' : $feature->message_limit . ' Messages' }}</li>
                            <li>{{ $feature->contact_view ? 'Contact View Included' : 'Contact View Not Included' }}</li>
                            <li>{{ $feature->priority_listing ? 'Priority Listing' : 'Standard Listing' }}</li>
                        </ul>
                        <a href="{{ route('packages') }}" class="btn">View Details</a>
                    </div>
                @empty
                    <div class="package">
                        <h3>No Plans Found</h3>
                        <div class="price gradient-text">-</div>
                        <ul>
                            <li>Membership plans will be available soon.</li>
                        </ul>
                        <a href="{{ route('contact') }}" class="btn">Contact Us</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- BLOG -->
    <section class="section" style="background: #fafafa">
        <div class="container">
            <h2 class="gradient-text" style="text-align: center; font-size: 32px">
                Latest From Blog
            </h2>

            <div class="blog-grid">
                @forelse($latestPosts as $post)
                    <div class="blog">
                        <img src="{{ $post->feature_image_url ?? 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486' }}" alt="{{ $post->title }}">
                        <div class="blog-content">
                            <h4>{{ $post->title }}</h4>
                            <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}</p>
                            <a href="{{ route('blog.show', $post->slug) }}" class="btn">Read More</a>
                        </div>
                    </div>
                @empty
                    <div class="blog">
                        <div class="blog-content">
                            <h4>No blog posts yet.</h4>
                            <p>We will publish blog posts soon.</p>
                            <a href="{{ route('blogs') }}" class="btn">View Blogs</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>    <!-- TESTIMONIALS -->
    <section class="section testimonials-modern" style="background:#ffffff;">
        <div class="container">
            <div class="section-head">
                <h2 class="gradient-text text-center" style="font-size:32px;">Happy Couples Testimonials</h2>
                <p class="section-subtitle">What members say about their journey with us.</p>
            </div>

            <div class="testimonials-modern-grid">
                @forelse($testimonials as $testimonial)
                    <article class="testimonial-modern-card">
                        <div class="testimonial-top-row">
                            <img src="{{ $testimonial->photo_url ?? asset('img/female.png') }}" alt="{{ $testimonial->name }}" class="testimonial-avatar">
                            <div>
                                <h4>{{ $testimonial->name }}</h4>
                                <span>{{ $testimonial->subtitle ?: 'Verified Member' }}</span>
                            </div>
                        </div>
                        <p class="testimonial-text">{{ $testimonial->message }}</p>
                    </article>
                @empty
                    <div class="testimonial-modern-card" style="grid-column:1 / -1; text-align:center;">
                        <p class="testimonial-text" style="margin-bottom:0;">Testimonials will appear here soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="section faq-modern" style="background:#f7faf9;">
        <div class="container">
            <div class="section-head">
                <h2 class="gradient-text text-center" style="font-size:32px;">Frequently Asked Questions</h2>
                <p class="section-subtitle">Everything you need to know before you start.</p>
            </div>

            <div class="faq-modern-wrap">
                @forelse($faqs as $faq)
                    <div class="faq-modern-item">
                        <button type="button" class="faq-modern-question">
                            <span>{{ $faq->question }}</span>
                            <i class="fas fa-plus faq-icon"></i>
                        </button>
                        <div class="faq-modern-answer">
                            <p>{{ $faq->answer }}</p>
                        </div>
                    </div>
                @empty
                    <div class="faq-modern-item">
                        <button type="button" class="faq-modern-question" disabled>
                            <span>FAQs will be added soon.</span>
                        </button>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection

@push('css')
<style>
    .hero {
        position: relative;
        overflow: hidden;
        background: #0f172a;
    }

    .hero .container {
        position: relative;
        z-index: 2;
    }

    .hero-slides {
        position: absolute;
        inset: 0;
        z-index: 0;
    }

    .hero-slide {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        transform: scale(1.08);
        opacity: 0;
        animation: heroFade 18s infinite;
    }

    .hero-slide::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(rgba(0, 0, 0, 0.62), rgba(0, 0, 0, 0.68));
    }

    .hero-slide-1 {
        background-image: url("{{ asset('Sonali/b1.jpeg') }}");
        animation-delay: 0s;
    }

    .hero-slide-2 {
        background-image: url("{{ asset('Sonali/b2.jpeg') }}");
        animation-delay: 6s;
    }

    .hero-slide-3 {
        background-image: url("{{ asset('Sonali/b3.jpeg') }}");
        animation-delay: 12s;
    }

    @keyframes heroFade {
        0% {
            opacity: 0;
            transform: scale(1.08);
        }
        8% {
            opacity: 1;
        }
        28% {
            opacity: 1;
            transform: scale(1.02);
        }
        36% {
            opacity: 0;
            transform: scale(1);
        }
        100% {
            opacity: 0;
            transform: scale(1);
        }
    }

    .hover-actions .icon-btn {
        border: none;
        padding: 0;
    }

    .hover-actions .icon-btn:disabled {
        cursor: not-allowed;
        opacity: 0.55;
    }

    .section-head {
        text-align: center;
        margin-bottom: 26px;
    }

    .section-subtitle {
        color: #64748b;
        font-size: 15px;
        margin-top: 8px;
    }

    .testimonials-modern-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .testimonial-modern-card {
        background: linear-gradient(180deg, #ffffff 0%, #f7faf9 100%);
        border: 1px solid #dbe7e3;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 10px 24px rgba(15, 118, 110, 0.08);
    }

    .testimonial-top-row {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-bottom: 12px;
    }

    .testimonial-avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #bbf7d0;
    }

    .testimonial-top-row h4 {
        margin: 0 0 2px;
        font-size: 16px;
        color: #0f172a;
    }

    .testimonial-top-row span {
        font-size: 12px;
        color: #0f766e;
        font-weight: 600;
    }

    .testimonial-text {
        margin: 0;
        color: #334155;
        line-height: 1.7;
        font-size: 14px;
    }

    .faq-modern-wrap {
        max-width: 950px;
        margin: 0 auto;
        display: grid;
        gap: 10px;
    }

    .faq-modern-item {
        border: 1px solid #d9ece5;
        border-radius: 12px;
        background: #ffffff;
        overflow: hidden;
    }

    .faq-modern-question {
        width: 100%;
        border: 0;
        background: #ffffff;
        color: #0f172a;
        padding: 15px 16px;
        text-align: left;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
    }

    .faq-modern-question:hover {
        background: #f8fffc;
    }

    .faq-modern-item.is-open .faq-modern-question {
        color: #0f766e;
    }

    .faq-modern-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.25s ease;
    }

    .faq-modern-answer p {
        margin: 0;
        padding: 0 16px 16px;
        color: #334155;
        line-height: 1.8;
        font-size: 14px;
    }

    .faq-modern-item.is-open .faq-icon {
        transform: rotate(45deg);
    }

    .faq-icon {
        transition: transform 0.2s ease;
    }

    @media (max-width: 1200px) {
        .testimonials-modern-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .testimonials-modern-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const faqItems = document.querySelectorAll('.faq-modern-item');
        faqItems.forEach(function(item) {
            const btn = item.querySelector('.faq-modern-question');
            const panel = item.querySelector('.faq-modern-answer');
            if (!btn || !panel || btn.disabled) return;

            btn.addEventListener('click', function() {
                const open = item.classList.contains('is-open');
                faqItems.forEach(function(other) {
                    other.classList.remove('is-open');
                    const otherPanel = other.querySelector('.faq-modern-answer');
                    if (otherPanel) {
                        otherPanel.style.maxHeight = null;
                    }
                });

                if (!open) {
                    item.classList.add('is-open');
                    panel.style.maxHeight = panel.scrollHeight + 'px';
                }
            });
        });
    });
</script>
@endpush
