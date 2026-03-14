@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h3>Gallery</h3>
    <div style="background:#f8fafc;color:#0f172a;padding:10px;border-radius:8px;margin-bottom:12px;border:1px solid #e2e8f0;">
        @if(is_null($galleryLimit))
            <strong>Gallery limit:</strong> Unlimited
        @else
            <strong>Gallery limit:</strong> {{ $galleryLimit }}
            <span style="margin-left:10px;"><strong>Remaining:</strong> {{ $remainingGallerySlots }}</span>
        @endif
    </div>
    @if(session('success'))
        <div style="background:#dcfce7;color:#166534;padding:10px;border-radius:8px;margin-bottom:12px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div style="background:#fee2e2;color:#991b1b;padding:10px;border-radius:8px;margin-bottom:12px;">{{ $errors->first() }}</div>
    @endif

    @if(is_null($remainingGallerySlots) || $remainingGallerySlots > 0)
        <form method="POST" action="{{ route('dashboard.gallery.store') }}" enctype="multipart/form-data" style="margin-bottom:16px;">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr auto;gap:8px;align-items:center;">
                <input type="file" name="image" required>
                <input type="text" name="caption" class="form-input" placeholder="Caption (optional)">
                <button type="submit" class="btn">Upload</button>
            </div>
        </form>
    @else
        <div style="background:#fff7ed;color:#9a3412;padding:10px;border-radius:8px;margin-bottom:16px;border:1px solid #fed7aa;">
            You have reached your gallery limit for the current plan.
        </div>
    @endif

    <div class="gallery-grid">
        @forelse($images as $image)
            <div class="gallery-item" style="background:#fff;border-radius:10px;padding:8px;">
                <img src="{{ $image->image_url }}" alt="gallery image" style="border-radius:8px;height:180px;width:100%;object-fit:cover;">
                <p style="margin-top:8px;font-size:13px;color:#555;">{{ $image->caption ?? '-' }}</p>
                <p style="margin-top:6px;font-size:12px;">
                    @if($image->status === 'approved')
                        <span style="background:#dcfce7;color:#166534;padding:3px 8px;border-radius:999px;">Approved</span>
                    @elseif($image->status === 'rejected')
                        <span style="background:#fee2e2;color:#991b1b;padding:3px 8px;border-radius:999px;">Rejected</span>
                        @if($image->admin_note)
                            <span style="display:block;color:#7f1d1d;margin-top:6px;">Reason: {{ $image->admin_note }}</span>
                        @endif
                    @else
                        <span style="background:#fef3c7;color:#92400e;padding:3px 8px;border-radius:999px;">Pending Review</span>
                    @endif
                </p>
                <form method="POST" action="{{ route('dashboard.gallery.delete', $image) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline" onclick="return confirm('Delete this image?')">Delete</button>
                </form>
            </div>
        @empty
            <p>No gallery images yet.</p>
        @endforelse
    </div>

    <div style="margin-top:12px;">{{ $images->links() }}</div>
</div>
@endsection
