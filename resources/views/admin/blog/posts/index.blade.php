@extends('layouts.admin')

@php
    $title = 'Blog Posts';
    $header = 'Blog Posts';
@endphp

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Post List</h3>
            <a href="{{ route('admin.blog-posts.create') }}" class="btn btn-primary btn-sm">Add Post</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Tags</th>
                            <th>Status</th>
                            <th>Publish Date</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($posts as $post)
                            <tr>
                                <td>{{ $post->title }}</td>
                                <td>{{ $post->category?->name }}</td>
                                <td>
                                    @forelse ($post->tags as $tag)
                                        <span class="badge badge-info">{{ $tag->name }}</span>
                                    @empty
                                        <span class="text-muted">No tags</span>
                                    @endforelse
                                </td>
                                <td>
                                    @if ($post->is_published)
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $post->published_at?->format('d M Y, h:i A') ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.blog-posts.edit', $post) }}" class="btn btn-info btn-sm">Edit</a>
                                    <form action="{{ route('admin.blog-posts.destroy', $post) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No posts found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $posts->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection
