@extends('layouts.app')

@section('content')
<section class="section" style="background:#f5f7fb;">
    <div class="container">
        <div class="main-layout">
            <div class="blog-main">
                <div class="blog-detail-card">
                    <img src="{{ $story->feature_image_url ?? asset('img/1.jpg') }}"
                         class="blog-detail-img" alt="{{ $story->title }}">

                    <div class="blog-detail-content">
                        <h1 class="gradient-text">{{ $story->title }}</h1>

                        <div class="blog-meta">
                            @if ($story->location)
                                <span class="category">{{ $story->location }}</span>
                            @else
                                <span class="category">Success Story</span>
                            @endif
                            <span> | </span>
                            <span>{{ $story->married_at?->format('M d, Y') ?? optional($story->published_at)->format('M d, Y') }}</span>
                            <span> | </span>
                            <span>{{ $readTime }} min read</span>
                        </div>

                        @if ($story->excerpt)
                            <p style="font-size:16px;color:#475569;line-height:1.8;">{{ $story->excerpt }}</p>
                        @endif

                        <div class="blog-detail-html">
                            {!! $story->content !!}
                        </div>

                        <div class="back-btn-wrap">
                            <a href="{{ route('success') }}" class="btn">Back to Success Stories</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar">
                <div class="sidebar-card">
                    <h3>Recent Stories</h3>
                    <ul class="recent-posts">
                        @forelse($recentStories as $recentStory)
                            <li>
                                <img src="{{ $recentStory->feature_image_url ?? asset('img/1.jpg') }}" alt="{{ $recentStory->title }}">
                                <div class="recent-content">
                                    <a href="{{ route('success.show', $recentStory->slug) }}">{{ $recentStory->title }}</a>
                                    <div class="post-meta">
                                        {{ $recentStory->married_at?->format('M Y') ?? optional($recentStory->published_at)->format('M d, Y') }}
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="text-muted">No recent stories found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('css')
<style>
.main-layout{
    display:grid;
    grid-template-columns: 3fr 1.1fr;
    gap:35px;
    align-items:start;
}

.blog-main,
.sidebar{
    display:flex;
    flex-direction:column;
    gap:25px;
}

.blog-detail-card{
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,0.06);
}

.blog-detail-img{
    width:100%;
    height:360px;
    object-fit:cover;
}

.blog-detail-content{
    padding:30px;
}

.blog-detail-content h1{
    font-size:28px;
    margin-bottom:10px;
}

.blog-meta{
    color:#888;
    font-size:14px;
    margin-bottom:20px;
}

.blog-meta .category{
    color:#16a34a;
    font-weight:600;
}

.blog-detail-html p,
.blog-detail-html li{
    color:#444;
    line-height:1.9;
    margin-bottom:18px;
    font-size:15px;
}

.blog-detail-html h2,
.blog-detail-html h3,
.blog-detail-html h4{
    margin-top:25px;
    margin-bottom:10px;
    color:#222;
}

.blog-detail-html img{
    max-width:100%;
    height:auto;
    border-radius:8px;
}

.back-btn-wrap{
    margin-top:25px;
}

.btn{
    background:linear-gradient(45deg,#16a34a,#0f766e);
    color:#fff;
    border:none;
    padding:10px 18px;
    border-radius:10px;
    font-weight:600;
    text-decoration:none;
    display:inline-block;
}

.sidebar{
    position:sticky;
    top:90px;
}

.sidebar-card{
    background:#fff;
    border-radius:14px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

.sidebar-card h3{
    margin-bottom:15px;
    font-size:18px;
    position:relative;
}

.sidebar-card h3::after{
    content:'';
    width:45px;
    height:3px;
    display:block;
    margin-top:6px;
    background:linear-gradient(45deg,#16a34a,#0f766e);
    border-radius:5px;
}

.recent-posts{
    list-style:none;
    padding:0;
    margin:0;
}

.recent-posts li{
    display:flex;
    gap:10px;
    padding:12px 0;
    border-bottom:1px solid #eee;
}

.recent-posts li:last-child{
    border:none;
}

.recent-posts img{
    width:55px;
    height:55px;
    border-radius:8px;
    object-fit:cover;
}

.recent-content a{
    font-size:14px;
    font-weight:600;
    color:#333;
    text-decoration:none;
}

.recent-content a:hover{
    color:#16a34a;
}

.post-meta{
    font-size:12px;
    color:#888;
}

@media(max-width:992px){
    .main-layout{
        grid-template-columns:1fr;
    }

    .sidebar{
        position:relative;
        top:0;
    }
}
</style>
@endpush

