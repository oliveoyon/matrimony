@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title mb-0">Gallery Moderation</h3>
        <div>
            <a href="{{ route('admin.gallery-moderation.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
            <a href="{{ route('admin.gallery-moderation.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">Pending</a>
            <a href="{{ route('admin.gallery-moderation.index', ['status' => 'approved']) }}" class="btn btn-sm {{ $status === 'approved' ? 'btn-success' : 'btn-outline-success' }}">Approved</a>
            <a href="{{ route('admin.gallery-moderation.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">Rejected</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="row">
            @forelse($images as $image)
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        <img src="{{ $image->image_url }}" class="card-img-top" style="height:220px;object-fit:cover;" alt="gallery">
                        <div class="card-body">
                            <p class="mb-1"><strong>Member:</strong> {{ $image->user->name }}</p>
                            <p class="mb-1"><strong>Status:</strong> {{ ucfirst($image->status) }}</p>
                            <p class="mb-1"><strong>Caption:</strong> {{ $image->caption ?? '-' }}</p>
                            <p class="mb-2"><strong>Note:</strong> {{ $image->admin_note ?? '-' }}</p>

                            @if($image->status === 'pending')
                                <form method="POST" action="{{ route('admin.gallery-moderation.approve', $image) }}" class="mb-2">
                                    @csrf
                                    <input type="text" name="admin_note" class="form-control form-control-sm mb-1" placeholder="Optional note">
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.gallery-moderation.reject', $image) }}">
                                    @csrf
                                    <input type="text" name="admin_note" class="form-control form-control-sm mb-1" placeholder="Rejection reason" required>
                                    <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                </form>
                            @else
                                <small class="text-muted">
                                    Reviewed by: {{ $image->reviewer->name ?? '-' }}<br>
                                    {{ $image->reviewed_at?->format('d M Y h:i A') ?? '-' }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><p class="text-muted">No gallery images found.</p></div>
            @endforelse
        </div>

        <div class="mt-3">{{ $images->links() }}</div>
    </div>
</div>
@endsection
