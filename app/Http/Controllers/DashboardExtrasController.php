<?php

namespace App\Http\Controllers;

use App\Models\MemberGalleryImage;
use App\Models\SupportTicket;
use App\Services\MembershipPolicyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardExtrasController extends Controller
{
    public function gallery(Request $request, MembershipPolicyService $policy): View
    {
        $images = $request->user()
            ->galleryImages()
            ->latest()
            ->paginate(15);
        $galleryLimit = $policy->galleryLimit($request->user());
        $remainingGallerySlots = $policy->remainingGallerySlots($request->user());

        return view('partials.dashboard.gallery', compact('images', 'galleryLimit', 'remainingGallerySlots'));
    }

    public function storeGallery(Request $request, MembershipPolicyService $policy): RedirectResponse
    {
        $remaining = $policy->remainingGallerySlots($request->user());
        if (!is_null($remaining) && $remaining <= 0) {
            return back()->withErrors(['image' => 'Gallery upload limit reached for your current plan.']);
        }

        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:200'],
        ]);

        $path = $request->file('image')->store('member-gallery', 'public');
        $request->user()->galleryImages()->create([
            'image_path' => $path,
            'caption' => $validated['caption'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Image uploaded and sent for admin review.');
    }

    public function deleteGallery(Request $request, MemberGalleryImage $image): RedirectResponse
    {
        abort_unless($image->user_id === $request->user()->id, 403);

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        $image->delete();

        return back()->with('success', 'Image removed.');
    }

    public function tickets(Request $request): View
    {
        $tickets = $request->user()
            ->supportTickets()
            ->latest()
            ->paginate(12);

        return view('partials.dashboard.support-tickets', compact('tickets'));
    }

    public function storeTicket(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $request->user()->supportTickets()->create($validated);

        return back()->with('success', 'Support ticket created successfully.');
    }
}
