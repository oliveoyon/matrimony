@extends('layouts.app')

@section('content')
    <section class="section" style="background: #f5f7fb;">
        <div class="container">
            <h2 class="gradient-text text-center" style="font-size: 32px; margin-bottom: 40px;">
                Latest From Blog
            </h2>

            <div class="main-layout">
                <div>
                    <div class="blog-grid">
                        @forelse ($posts as $post)
                            <div class="blog">
                                <img src="{{ $post->feature_image_url ?? 'https://images.unsplash.com/photo-1522673607200-164d1b6ce486' }}" alt="{{ $post->title }}">
                                <div class="blog-content">
                                    <h4><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h4>
                                    <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}</p>
                                    <div class="blog-meta">
                                        <span class="category">{{ $post->category?->name ?? 'Uncategorized' }}</span> |
                                        <span class="date">{{ optional($post->published_at)->format('M d, Y') ?? optional($post->created_at)->format('M d, Y') }}</span>
                                    </div>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="btn">Read More</a>
                                </div>
                            </div>
                        @empty
                            <div class="blog" style="grid-column: 1 / -1;">
                                <div class="blog-content">
                                    <h4>No blog posts found.</h4>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    @if ($posts->hasPages())
                        <div class="blog-pagination mt-4">
                            <nav aria-label="Blog pagination">
                                @php
                                    $currentPage = $posts->currentPage();
                                    $lastPage = $posts->lastPage();
                                    $startPage = max(1, $currentPage - 2);
                                    $endPage = min($lastPage, $currentPage + 2);
                                @endphp

                                @if ($posts->onFirstPage())
                                    <span class="page-link is-disabled" aria-disabled="true">&lsaquo;</span>
                                @else
                                    <a class="page-link" href="{{ $posts->previousPageUrl() }}" rel="prev" aria-label="Previous page">&lsaquo;</a>
                                @endif

                                @if ($startPage > 1)
                                    <a class="page-link" href="{{ $posts->url(1) }}">1</a>
                                    @if ($startPage > 2)
                                        <span class="page-link is-ellipsis" aria-hidden="true">...</span>
                                    @endif
                                @endif

                                @foreach ($posts->getUrlRange($startPage, $endPage) as $page => $url)
                                    @if ($page == $posts->currentPage())
                                        <span class="page-link is-active" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    @endif
                                @endforeach

                                @if ($endPage < $lastPage)
                                    @if ($endPage < $lastPage - 1)
                                        <span class="page-link is-ellipsis" aria-hidden="true">...</span>
                                    @endif
                                    <a class="page-link" href="{{ $posts->url($lastPage) }}">{{ $lastPage }}</a>
                                @endif

                                @if ($posts->hasMorePages())
                                    <a class="page-link" href="{{ $posts->nextPageUrl() }}" rel="next" aria-label="Next page">&rsaquo;</a>
                                @else
                                    <span class="page-link is-disabled" aria-disabled="true">&rsaquo;</span>
                                @endif
                            </nav>
                        </div>
                    @endif
                </div>

                <div class="sidebar">
                    <div class="sidebar-card">
                        <h3>Search</h3>
                        <form method="GET" action="{{ route('blogs') }}">
                            <input type="text" name="q" class="search-input" value="{{ request('q') }}" placeholder="Search blog...">
                        </form>
                    </div>

                    <div class="sidebar-card">
                        <h3>Categories</h3>
                        <ul>
                            @foreach ($categories as $category)
                                <li>
                                    <a href="{{ route('blogs', ['category' => $category->slug]) }}">
                                        {{ $category->name }} ({{ $category->posts_count }})
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="sidebar-card">
                        <h3>Tags</h3>
                        <div class="tags">
                            @foreach ($tags as $tag)
                                <a href="{{ route('blogs', ['tag' => $tag->slug]) }}">{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    </div>

                    <div class="sidebar-card">
                        <h3>Recent Posts</h3>
                        <ul class="recent-posts">
                            @foreach ($recentPosts as $recentPost)
                                <li>
                                    <img src="{{ $recentPost->feature_image_url ?? 'https://images.unsplash.com/photo-1494774157365-9e04c6720e47' }}"
                                        alt="{{ $recentPost->title }}">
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
        .main-layout {
            display: grid;
            grid-template-columns: 3fr 1fr;
            gap: 30px;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
        }

        .blog {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            transition: 0.3s;
        }

        .blog:hover {
            transform: translateY(-5px);
        }

        .blog img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .blog-content {
            padding: 16px;
        }

        .blog-content h4 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .blog-content h4 a {
            color: #333;
            text-decoration: none;
        }

        .blog-content h4 a:hover {
            color: #16a34a;
        }

        .blog-content p {
            font-size: 13px;
            color: #555;
            margin-bottom: 10px;
        }

        .blog-meta {
            font-size: 12px;
            color: #888;
            margin-bottom: 10px;
        }

        .blog-meta .category {
            font-weight: 600;
            color: #16a34a;
        }

        .btn {
            background: linear-gradient(45deg, #16a34a, #0f766e);
            border: none;
            color: #fff;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebar-card {
            background: #fff;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }

        .sidebar-card h3 {
            font-size: 18px;
            margin-bottom: 15px;
            color: #333;
            font-weight: 600;
            position: relative;
        }

        .sidebar-card h3::after {
            content: "";
            display: block;
            width: 40px;
            height: 3px;
            background: linear-gradient(45deg, #16a34a, #0f766e);
            margin-top: 6px;
            border-radius: 2px;
        }

        .sidebar-card ul {
            list-style: none;
            padding: 0;
        }

        .sidebar-card ul li {
            margin-bottom: 10px;
        }

        .sidebar-card ul li a {
            text-decoration: none;
            color: #555;
            font-size: 14px;
            padding: 6px 10px;
            display: block;
            border-radius: 6px;
            transition: 0.3s;
        }

        .sidebar-card ul li a:hover {
            background: linear-gradient(45deg, #16a34a, #0f766e);
            color: #fff;
        }

        .search-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .tags a {
            display: inline-block;
            margin: 4px 4px 4px 0;
            padding: 6px 12px;
            background: #f5f0ff;
            color: #0f766e;
            border-radius: 8px;
            font-size: 12px;
            text-decoration: none;
        }

        .tags a:hover {
            background: #16a34a;
            color: #fff;
        }

        .recent-posts li {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .recent-posts li:last-child {
            border-bottom: none;
        }

        .recent-posts li img {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            margin-right: 12px;
        }

        .recent-content a {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            text-decoration: none;
            transition: color 0.3s;
        }

        .recent-content a:hover {
            color: #16a34a;
        }

        .post-meta {
            font-size: 12px;
            color: #888;
            margin-top: 3px;
        }

        .blog-pagination nav {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .blog-pagination .page-link {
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

        .blog-pagination .page-link:hover {
            transform: translateY(-2px);
            border-color: #0f766e;
            box-shadow: 0 12px 28px rgba(15, 118, 110, 0.14);
        }

        .blog-pagination .page-link.is-active {
            background: linear-gradient(45deg, #16a34a, #0f766e);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 14px 28px rgba(15, 118, 110, 0.22);
        }

        .blog-pagination .page-link.is-disabled {
            color: #9aa8a3;
            background: #f5f8f7;
            box-shadow: none;
            cursor: not-allowed;
        }

        .blog-pagination .page-link.is-ellipsis {
            min-width: auto;
            padding: 0 4px;
            border: none;
            background: transparent;
            box-shadow: none;
            color: #7a8b85;
            pointer-events: none;
        }

        @media (max-width: 992px) {
            .main-layout {
                grid-template-columns: 1fr;
            }

            .blog-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .blog-pagination nav {
                gap: 8px;
            }

            .blog-pagination .page-link {
                min-width: 40px;
                height: 40px;
                padding: 0 12px;
            }
        }
    </style>
@endpush
