@extends('layouts.admin')

@php
    $title = 'Success Stories';
    $header = 'Success Stories';
@endphp

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">Story List</h3>
            <a href="{{ route('admin.success-stories.create') }}" class="btn btn-primary btn-sm">Add Story</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="110">Image</th>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Married Date</th>
                            <th>Status</th>
                            <th>Publish Date</th>
                            <th width="140">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stories as $story)
                            <tr>
                                <td>
                                    @if ($story->feature_image_url)
                                        <img src="{{ $story->feature_image_url }}" alt="{{ $story->title }}" style="height:55px;width:85px;object-fit:cover;border-radius:6px;">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td>{{ $story->title }}</td>
                                <td>{{ $story->location ?: '-' }}</td>
                                <td>{{ $story->married_at?->format('d M Y') ?: '-' }}</td>
                                <td>
                                    @if ($story->is_published)
                                        <span class="badge badge-success">Published</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $story->published_at?->format('d M Y, h:i A') ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.success-stories.edit', $story) }}" class="btn btn-info btn-sm">Edit</a>
                                    <form action="{{ route('admin.success-stories.destroy', $story) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this story?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No success stories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $stories->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection

