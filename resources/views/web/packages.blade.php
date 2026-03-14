@extends('layouts.app')

@section('content')
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h1 class="gradient-text" style="font-size: 36px;">Premium Membership Plans</h1>
            <p style="color:#555; font-size:16px;">Unlock exclusive features and connect with more members faster.</p>
        </div>

        <div class="packages-grid">
            @forelse ($features as $feature)
                <div class="package-card">
                    <h3>{{ $feature->name }}</h3>
                    <p class="price">BDT {{ number_format((float) $feature->price, 2) }}</p>
                    <ul>
                        <li>{{ $feature->duration_days ? $feature->duration_days . ' Days Validity' : 'Flexible Validity' }}</li>
                        <li>{{ is_null($feature->interest_limit) ? 'Unlimited Interests' : $feature->interest_limit . ' Interests' }}</li>
                        <li>{{ is_null($feature->message_limit) ? 'Unlimited Messages' : $feature->message_limit . ' Messages' }}</li>
                        <li>{{ $feature->contact_view ? 'Contact View: Yes' : 'Contact View: No' }}</li>
                        <li>{{ $feature->priority_listing ? 'Priority Listing: Yes' : 'Priority Listing: No' }}</li>
                    </ul>
                    <a href="{{ route('subscribe', ['feature_id' => $feature->id]) }}" class="btn">Subscribe Now</a>
                </div>
            @empty
                <div class="package-card">
                    <h3>No Plans Available</h3>
                    <p class="price">-</p>
                    <ul>
                        <li>Membership plans will be available soon.</li>
                    </ul>
                    <a href="{{ route('contact') }}" class="btn">Contact Us</a>
                </div>
            @endforelse
        </div>

        <div class="cta-section">
            <h2 class="gradient-text">Need Help Choosing A Plan?</h2>
            <p style="color:#fff; font-size:16px;">Contact us and we will help you choose the best plan for your profile goals.</p>
            <a href="{{ route('contact') }}" class="btn" style="margin-top:15px;">Contact Support</a>
        </div>

    </div>
</section>
@endsection
