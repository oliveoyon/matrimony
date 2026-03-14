<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberGalleryImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryModerationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $images = MemberGalleryImage::with(['user', 'reviewer'])
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), function ($builder) use ($status): void {
                $builder->where('status', $status);
            })
            ->latest()
            ->paginate(24)
            ->withQueryString();

        return view('admin.gallery-moderation.index', compact('images', 'status'));
    }

    public function approve(Request $request, MemberGalleryImage $image): RedirectResponse
    {
        $image->update([
            'status' => 'approved',
            'admin_note' => $request->input('admin_note'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Image approved.');
    }

    public function reject(Request $request, MemberGalleryImage $image): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:1000'],
        ]);

        $image->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Image rejected.');
    }
}
