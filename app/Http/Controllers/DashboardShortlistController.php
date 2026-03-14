<?php

namespace App\Http\Controllers;

use App\Models\ProfileView;
use App\Models\Shortlist;
use App\Models\User;
use App\Services\MembershipPolicyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardShortlistController extends Controller
{
    public function index(Request $request): View
    {
        $shortlists = $request->user()
            ->shortlists()
            ->with(['target.profile', 'target.presentAddress', 'target.feature'])
            ->latest()
            ->paginate(12);

        return view('partials.dashboard.shortlist', compact('shortlists'));
    }

    public function shortlistedMe(Request $request): View
    {
        $shortlistedBy = Shortlist::query()
            ->where('target_user_id', $request->user()->id)
            ->with(['user.profile', 'user.presentAddress', 'user.feature'])
            ->latest()
            ->paginate(12);

        return view('partials.dashboard.shortlisted-by', compact('shortlistedBy'));
    }

    public function profileViews(Request $request): View
    {
        $views = ProfileView::query()
            ->where('viewed_user_id', $request->user()->id)
            ->with(['viewer.profile', 'viewer.presentAddress', 'viewer.feature'])
            ->latest()
            ->paginate(12);

        return view('partials.dashboard.profile-views', compact('views'));
    }

    public function toggle(Request $request, User $user, MembershipPolicyService $policy): RedirectResponse
    {
        $viewer = $request->user();

        if ($viewer->id === $user->id) {
            return back()->withErrors(['shortlist' => 'You cannot shortlist yourself.']);
        }

        abort_unless($policy->canViewProfile($viewer, $user), 403);

        $existing = Shortlist::where('user_id', $viewer->id)
            ->where('target_user_id', $user->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from shortlist.');
        }

        Shortlist::create([
            'user_id' => $viewer->id,
            'target_user_id' => $user->id,
        ]);

        return back()->with('success', 'Added to shortlist.');
    }
}
