@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container">
            <div style="text-align:center; margin-bottom:35px;">
                <h2 class="gradient-text" style="font-size:34px;">Success Stories</h2>
                <p style="color:#777;">Real stories from couples who found each other through our platform.</p>
            </div>

            <div class="success-grid">
                @forelse ($stories as $story)
                    <div class="success-item">
                        <img src="{{ $story->feature_image_url ?? asset('img/1.jpg') }}" alt="{{ $story->title }}">
                        <div class="success-overlay">
                            <h4>{{ $story->title }}</h4>
                            <p style="font-size:13px;margin-bottom:10px;">
                                @if ($story->married_at)
                                    Married: {{ $story->married_at->format('M Y') }}
                                @endif
                                @if ($story->location)
                                    {{ $story->married_at ? ' | ' : '' }}{{ $story->location }}
                                @endif
                            </p>
                            <a href="{{ route('success.show', $story->slug) }}" class="success-btn">View Story</a>
                        </div>
                    </div>
                @empty
                    <p style="grid-column:1 / -1;text-align:center;color:#555;">No success stories found.</p>
                @endforelse
            </div>

            <div style="margin-top:40px;">
                {{ $stories->links() }}
            </div>
        </div>
    </section>
@endsection

