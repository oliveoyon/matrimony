<?php

namespace App\Http\Controllers;

use App\Models\IgnoredMember;
use App\Models\Interest;
use App\Models\User;
use App\Services\MembershipPolicyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class DashboardMemberToolsController extends Controller
{
    public function myInterests(Request $request): View
    {
        $interests = $request->user()
            ->interestsSent()
            ->with(['receiver.profile', 'receiver.presentAddress', 'receiver.feature'])
            ->latest()
            ->paginate(12);

        return view('partials.dashboard.my-interests', compact('interests'));
    }

    public function interestRequests(Request $request): View
    {
        $interests = $request->user()
            ->interestsReceived()
            ->with(['sender.profile', 'sender.presentAddress', 'sender.feature'])
            ->latest()
            ->paginate(12);

        return view('partials.dashboard.interest-requests', compact('interests'));
    }

    public function sendInterest(Request $request, User $user, MembershipPolicyService $policy): RedirectResponse
    {
        $sender = $request->user();
        if ($sender->id === $user->id) {
            return back()->withErrors(['interest' => 'You cannot send interest to yourself.']);
        }

        abort_unless($policy->canViewProfile($sender, $user), 403);

        if (! $policy->canSendInterest($sender)) {
            return back()->withErrors(['interest' => 'Your current subscription does not allow more interests.']);
        }

        $blocked = IgnoredMember::query()
            ->where(function ($q) use ($sender, $user): void {
                $q->where('user_id', $sender->id)->where('target_user_id', $user->id);
            })
            ->orWhere(function ($q) use ($sender, $user): void {
                $q->where('user_id', $user->id)->where('target_user_id', $sender->id);
            })
            ->exists();
        if ($blocked) {
            return back()->withErrors(['interest' => 'Interest cannot be sent due to ignore settings.']);
        }

        $interest = Interest::firstOrNew([
            'sender_id' => $sender->id,
            'receiver_id' => $user->id,
        ]);

        if ($interest->exists && $interest->status === 'pending') {
            return back()->with('success', 'Interest request already pending.');
        }

        $interest->status = 'pending';
        $interest->responded_at = null;
        $interest->save();

        return back()->with('success', 'Interest sent successfully.');
    }

    public function respondInterest(Request $request, Interest $interest): RedirectResponse
    {
        abort_unless($interest->receiver_id === $request->user()->id, 403);

        $validated = $request->validate([
            'decision' => ['required', 'in:accepted,rejected'],
        ]);

        $interest->update([
            'status' => $validated['decision'],
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Interest request updated.');
    }

    public function ignoredList(Request $request): View
    {
        $ignored = $request->user()
            ->ignoredMembers()
            ->with(['target.profile', 'target.presentAddress', 'target.feature'])
            ->latest()
            ->paginate(12);

        return view('partials.dashboard.ignored-list', compact('ignored'));
    }

    public function toggleIgnore(Request $request, User $user): RedirectResponse
    {
        $owner = $request->user();
        if ($owner->id === $user->id) {
            return back()->withErrors(['ignore' => 'You cannot ignore yourself.']);
        }

        $existing = IgnoredMember::where('user_id', $owner->id)
            ->where('target_user_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from ignored list.');
        }

        IgnoredMember::create([
            'user_id' => $owner->id,
            'target_user_id' => $user->id,
        ]);

        return back()->with('success', 'Added to ignored list.');
    }

    public function editPassword(): View
    {
        return view('partials.dashboard.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();
        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
