<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\MembershipActionLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class MembershipManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $expiringDays = (int) $request->integer('expiring_days', 0);
        $memberId = (int) $request->integer('member_id', 0);

        $users = $this->membershipQuery($status, $expiringDays)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $logsQuery = MembershipActionLog::with(['user', 'admin', 'oldFeature', 'newFeature'])->latest();
        if ($memberId > 0) {
            $logsQuery->where('user_id', $memberId);
        }
        $logs = $logsQuery->paginate(15, ['*'], 'logs_page')->withQueryString();

        $features = Feature::orderBy('price')->get();

        return view('admin.membership-management.index', compact(
            'users',
            'logs',
            'features',
            'status',
            'expiringDays',
            'memberId'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $status = $request->string('status')->toString();
        $expiringDays = (int) $request->integer('expiring_days', 0);

        $members = $this->membershipQuery($status, $expiringDays)
            ->latest()
            ->get();

        $fileName = 'membership-management-' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($members): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Member ID',
                'Name',
                'Email',
                'Phone',
                'Current Plan',
                'Expiry',
                'Pending Payments',
                'Current Status',
            ]);

            foreach ($members as $member) {
                $isExpired = $member->membership_expired_at && $member->membership_expired_at->isPast();
                $hasPlan = !empty($member->feature_id);
                $statusLabel = 'No Plan';
                if ($member->pending_payments_count > 0) {
                    $statusLabel = 'Pending Approval';
                } elseif ($hasPlan && !$isExpired) {
                    $statusLabel = 'Active';
                } elseif ($hasPlan && $isExpired) {
                    $statusLabel = 'Expired';
                }

                fputcsv($handle, [
                    $member->id,
                    $member->name,
                    $member->email,
                    $member->phone,
                    $member->feature->name ?? '',
                    $member->membership_expired_at?->format('Y-m-d H:i:s') ?? '',
                    $member->pending_payments_count,
                    $statusLabel,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bulk_member_ids' => ['required', 'array', 'min:1'],
            'bulk_member_ids.*' => ['integer', 'exists:users,id'],
            'action_type' => ['required', 'in:change_plan,extend,cancel'],
            'bulk_feature_id' => ['nullable', 'integer', 'exists:features,id'],
            'bulk_duration_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'bulk_extend_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'bulk_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $action = $validated['action_type'];
        $memberIds = array_unique(array_map('intval', $validated['bulk_member_ids']));
        $members = User::whereIn('id', $memberIds)->where('role', 'member')->get()->keyBy('id');

        if ($members->isEmpty()) {
            return back()->withErrors(['membership' => 'No valid members selected for bulk action.']);
        }

        $processed = 0;
        $skipped = 0;
        $feature = null;
        if ($action === 'change_plan') {
            if (empty($validated['bulk_feature_id'])) {
                return back()->withErrors(['membership' => 'Plan is required for bulk change plan action.']);
            }
            $feature = Feature::findOrFail((int) $validated['bulk_feature_id']);
        } elseif ($action === 'extend' && empty($validated['bulk_extend_days'])) {
            return back()->withErrors(['membership' => 'Extend days is required for bulk extend action.']);
        } elseif ($action === 'cancel' && empty($validated['bulk_note'])) {
            return back()->withErrors(['membership' => 'Cancel reason is required for bulk cancel action.']);
        }

        DB::transaction(function () use ($action, $members, $validated, $feature, &$processed, &$skipped): void {
            foreach ($members as $member) {
                if ($action === 'change_plan') {
                    $oldFeatureId = $member->feature_id;
                    $oldExpiredAt = $member->membership_expired_at;
                    $duration = (int) ($validated['bulk_duration_days'] ?? $feature->duration_days ?? 0);
                    $newExpiredAt = $duration > 0 ? Carbon::now()->addDays($duration) : null;

                    $member->update([
                        'feature_id' => $feature->id,
                        'membership_expired_at' => $newExpiredAt,
                    ]);

                    MembershipActionLog::create([
                        'user_id' => $member->id,
                        'admin_id' => auth()->id(),
                        'action' => 'change_plan',
                        'old_feature_id' => $oldFeatureId,
                        'new_feature_id' => $feature->id,
                        'old_expired_at' => $oldExpiredAt,
                        'new_expired_at' => $newExpiredAt,
                        'note' => $validated['bulk_note'] ?? null,
                    ]);
                    $processed++;
                    continue;
                }

                if ($action === 'extend') {
                    if (empty($member->feature_id)) {
                        $skipped++;
                        continue;
                    }
                    $oldExpiredAt = $member->membership_expired_at;
                    $baseDate = $oldExpiredAt && $oldExpiredAt->isFuture() ? $oldExpiredAt : Carbon::now();
                    $newExpiredAt = $baseDate->copy()->addDays((int) $validated['bulk_extend_days']);

                    $member->update([
                        'membership_expired_at' => $newExpiredAt,
                    ]);

                    MembershipActionLog::create([
                        'user_id' => $member->id,
                        'admin_id' => auth()->id(),
                        'action' => 'extend',
                        'old_feature_id' => $member->feature_id,
                        'new_feature_id' => $member->feature_id,
                        'old_expired_at' => $oldExpiredAt,
                        'new_expired_at' => $newExpiredAt,
                        'note' => $validated['bulk_note'] ?? null,
                    ]);
                    $processed++;
                    continue;
                }

                if ($action === 'cancel') {
                    $oldFeatureId = $member->feature_id;
                    $oldExpiredAt = $member->membership_expired_at;
                    $member->update([
                        'feature_id' => null,
                        'membership_expired_at' => null,
                    ]);

                    MembershipActionLog::create([
                        'user_id' => $member->id,
                        'admin_id' => auth()->id(),
                        'action' => 'cancel',
                        'old_feature_id' => $oldFeatureId,
                        'new_feature_id' => null,
                        'old_expired_at' => $oldExpiredAt,
                        'new_expired_at' => null,
                        'note' => $validated['bulk_note'],
                    ]);
                    $processed++;
                }
            }
        });

        $message = "Bulk action completed. Processed: {$processed}.";
        if ($skipped > 0) {
            $message .= " Skipped: {$skipped}.";
        }

        return back()->with('success', $message);
    }

    public function changePlan(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'feature_id' => ['required', 'exists:features,id'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($user->role !== 'member') {
            return back()->withErrors(['membership' => 'Selected user is not a member.']);
        }

        $feature = Feature::findOrFail((int) $validated['feature_id']);
        $oldFeatureId = $user->feature_id;
        $oldExpiredAt = $user->membership_expired_at;
        $duration = (int) ($validated['duration_days'] ?? $feature->duration_days ?? 0);
        $newExpiredAt = $duration > 0 ? Carbon::now()->addDays($duration) : null;

        DB::transaction(function () use ($user, $feature, $newExpiredAt, $oldFeatureId, $oldExpiredAt, $validated): void {
            $user->update([
                'feature_id' => $feature->id,
                'membership_expired_at' => $newExpiredAt,
            ]);

            MembershipActionLog::create([
                'user_id' => $user->id,
                'admin_id' => auth()->id(),
                'action' => 'change_plan',
                'old_feature_id' => $oldFeatureId,
                'new_feature_id' => $feature->id,
                'old_expired_at' => $oldExpiredAt,
                'new_expired_at' => $newExpiredAt,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return back()->with('success', 'Membership plan updated successfully.');
    }

    public function extend(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'extend_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($user->role !== 'member' || empty($user->feature_id)) {
            return back()->withErrors(['membership' => 'Member does not have an assigned plan to extend.']);
        }

        $oldExpiredAt = $user->membership_expired_at;
        $baseDate = $oldExpiredAt && $oldExpiredAt->isFuture() ? $oldExpiredAt : Carbon::now();
        $newExpiredAt = $baseDate->copy()->addDays((int) $validated['extend_days']);

        DB::transaction(function () use ($user, $oldExpiredAt, $newExpiredAt, $validated): void {
            $user->update([
                'membership_expired_at' => $newExpiredAt,
            ]);

            MembershipActionLog::create([
                'user_id' => $user->id,
                'admin_id' => auth()->id(),
                'action' => 'extend',
                'old_feature_id' => $user->feature_id,
                'new_feature_id' => $user->feature_id,
                'old_expired_at' => $oldExpiredAt,
                'new_expired_at' => $newExpiredAt,
                'note' => $validated['note'] ?? null,
            ]);
        });

        return back()->with('success', 'Membership extended successfully.');
    }

    public function cancel(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['required', 'string', 'max:1000'],
        ]);

        if ($user->role !== 'member') {
            return back()->withErrors(['membership' => 'Selected user is not a member.']);
        }

        $oldFeatureId = $user->feature_id;
        $oldExpiredAt = $user->membership_expired_at;

        DB::transaction(function () use ($user, $oldFeatureId, $oldExpiredAt, $validated): void {
            $user->update([
                'feature_id' => null,
                'membership_expired_at' => null,
            ]);

            MembershipActionLog::create([
                'user_id' => $user->id,
                'admin_id' => auth()->id(),
                'action' => 'cancel',
                'old_feature_id' => $oldFeatureId,
                'new_feature_id' => null,
                'old_expired_at' => $oldExpiredAt,
                'new_expired_at' => null,
                'note' => $validated['note'],
            ]);
        });

        return back()->with('success', 'Membership canceled successfully.');
    }

    private function membershipQuery(string $status, int $expiringDays)
    {
        $users = User::query()
            ->where('role', 'member')
            ->with(['feature'])
            ->withCount([
                'membershipPayments as pending_payments_count' => function ($builder): void {
                    $builder->where('status', 'pending');
                },
            ]);

        if ($status === 'active') {
            $users->whereNotNull('feature_id')
                ->where(function ($builder): void {
                    $builder->whereNull('membership_expired_at')
                        ->orWhere('membership_expired_at', '>', now());
                });
        } elseif ($status === 'expired') {
            $users->whereNotNull('feature_id')
                ->whereNotNull('membership_expired_at')
                ->where('membership_expired_at', '<=', now());
        } elseif ($status === 'pending') {
            $users->whereHas('membershipPayments', function ($builder): void {
                $builder->where('status', 'pending');
            });
        }

        if ($expiringDays > 0) {
            $users->whereNotNull('feature_id')
                ->whereNotNull('membership_expired_at')
                ->whereBetween('membership_expired_at', [now(), now()->copy()->addDays($expiringDays)]);
        }

        return $users;
    }
}
