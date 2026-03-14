<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardProfileSettingsController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user()->load(['profile', 'presentAddress']);

        return view('partials.dashboard.profile-settings', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone,' . $request->user()->id],
            'profession' => ['nullable', 'string', 'max:150'],
            'about_me' => ['nullable', 'string', 'max:3000'],
            'city' => ['nullable', 'string', 'max:150'],
            'country' => ['nullable', 'string', 'max:150'],
        ]);

        $user = $request->user();
        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
        ]);

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'profession' => $validated['profession'] ?? null,
                'about_me' => $validated['about_me'] ?? null,
            ]
        );

        $user->addresses()->updateOrCreate(
            ['user_id' => $user->id, 'type' => 'present'],
            [
                'city' => $validated['city'] ?? null,
                'country' => $validated['country'] ?? null,
            ]
        );

        return back()->with('success', 'Profile settings updated.');
    }
}
