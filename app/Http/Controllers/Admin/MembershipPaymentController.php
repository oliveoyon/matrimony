<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class MembershipPaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();

        $query = MembershipPayment::with(['user', 'feature', 'reviewer'])->latest();
        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $payments = $query->paginate(20)->withQueryString();

        return view('admin.membership-payments.index', compact('payments', 'status'));
    }

    public function approve(Request $request, MembershipPayment $membershipPayment): RedirectResponse
    {
        if ($membershipPayment->status === 'approved') {
            return back()->with('success', 'Payment already approved.');
        }

        $membershipPayment->update([
            'status' => 'approved',
            'admin_note' => $request->input('admin_note'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $durationDays = $membershipPayment->feature->duration_days;
        $membershipPayment->user->update([
            'feature_id' => $membershipPayment->feature_id,
            'membership_expired_at' => $durationDays ? Carbon::now()->addDays($durationDays) : null,
        ]);

        return back()->with('success', 'Payment approved and membership activated.');
    }

    public function reject(Request $request, MembershipPayment $membershipPayment): RedirectResponse
    {
        $request->validate([
            'admin_note' => ['required', 'string', 'max:1000'],
        ]);

        $membershipPayment->update([
            'status' => 'rejected',
            'admin_note' => $request->input('admin_note'),
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Payment rejected.');
    }
}
