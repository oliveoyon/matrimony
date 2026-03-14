@extends('layouts.app')

@section('content')
<section class="section" style="background:#f5f7fb;">
    <div class="container">
        <div class="main-layout">
            <div class="blog-main">
                <div class="blog-detail-card">
                    <img src="{{ $post->feature_image_url ?? 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486' }}"
                         class="blog-detail-img" alt="{{ $post->title }}">

                    <div class="blog-detail-content">
                        <h1 class="gradient-text">{{ $post->title }}</h1>

                        <div class="blog-meta">
                            <span class="category">{{ $post->category?->name ?? 'Uncategorized' }}</span>
                            <span> | </span>
                            <span>{{ optional($post->published_at)->format('M d, Y') ?? optional($post->created_at)->format('M d, Y') }}</span>
                            <span> | </span>
                            <span>{{ $readTime }} min read</span>
                        </div>

                        <div class="blog-detail-html">
                            {!! $post->content !!}
                        </div>

                        @if ($post->tags->isNotEmpty())
                            <div class="blog-tags">
                                <span>Tags:</span>
                                @foreach ($post->tags as $tag)
                                    <a href="{{ route('blogs', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
                                @endforeach
                            </div>
                        @endif

                        <div class="back-btn-wrap">
                            <a href="{{ route('blogs') }}" class="btn">Back to Blog</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar">
                <div class="sidebar-card">
                    <h3>Search</h3>
                    <form method="GET" action="{{ route('blogs') }}">
                        <input type="text" name="q" placeholder="Search blog..." class="search-input">
                    </form>
                </div>

                <div class="sidebar-card">
                    <h3>Categories</h3>
                    <ul class="cat-list">
                        @foreach ($categories as $category)
                            <li><a href="{{ route('blogs', ['category' => $category->slug]) }}">{{ $category->name }} ({{ $category->posts_count }})</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="sidebar-card">
                    <h3>Popular Tags</h3>
                    <div class="tags">
                        @foreach ($tags as $tag)
                            <a href="{{ route('blogs', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="sidebar-card">
                    <h3>Recent Posts</h3>
                    <ul class="recent-posts">
                        @foreach($recentPosts as $recentPost)
                            <li>
                                <img src="{{ $recentPost->feature_image_url ?? 'https://images.unsplash.com/photo-1494774157365-9e04c6720e47' }}" alt="{{ $recentPost->title }}">
                                <div class="recent-content">
                                    <a href="{{ route('blog.show', $recentPost->slug) }}">{{ $recentPost->title }}</a>
                                    <div class="post-meta">
                                        {{ optional($recentPost->published_at)->format('M d, Y') ?? optional($recentPost->created_at)->format('M d, Y') }}
                                        | {{ $recentPost->category?->name ?? 'Uncategorized' }}
                                    </div>
                                </div>
                            </li>
                        @endforeach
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

.blog-tags{
    margin-top:25px;
}

.blog-tags span{
    font-weight:600;
    margin-right:8px;
}

.blog-tags a{
    display:inline-block;
    background:#f2f3ff;
    color:#0f766e;
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
    margin:4px;
    text-decoration:none;
}

.blog-tags a:hover{
    background:linear-gradient(45deg,#16a34a,#0f766e);
    color:#fff;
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

.search-input{
    width:100%;
    padding:10px;
    border:1px solid #eee;
    border-radius:8px;
    outline:none;
}

.cat-list{
    list-style:none;
    padding:0;
    margin:0;
}

.cat-list li{
    border-bottom:1px solid #eee;
}

.cat-list li:last-child{
    border:none;
}

.cat-list li a{
    display:block;
    padding:10px 0;
    color:#444;
    text-decoration:none;
    font-size:14px;
}

.cat-list li a:hover{
    color:#16a34a;
}

.tags a{
    display:inline-block;
    margin:5px 6px 5px 0;
    padding:6px 12px;
    background:#f3f0ff;
    color:#0f766e;
    border-radius:8px;
    font-size:12px;
    text-decoration:none;
}

.tags a:hover{
    background:linear-gradient(45deg,#16a34a,#0f766e);
    color:#fff;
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
