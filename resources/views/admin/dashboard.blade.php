@extends('layouts.admin')

@php
    $title = 'Admin Dashboard';
    $header = 'Admin Dashboard';
@endphp

@section('content')
    @php
        $expiringSoonMembers = \App\Models\User::with('feature')
            ->where('role', 'member')
            ->whereNotNull('feature_id')
            ->whereNotNull('membership_expired_at')
            ->whereBetween('membership_expired_at', [now(), now()->copy()->addDays(7)])
            ->orderBy('membership_expired_at')
            ->take(8)
            ->get();

        $pendingPayments = \App\Models\MembershipPayment::with(['user', 'feature'])
            ->where('status', 'pending')
            ->latest()
            ->take(8)
            ->get();
    @endphp

    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ \App\Models\User::where('role', 'member')->count() }}</h3>
                    <p>Total Members</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ \App\Models\User::where('role', 'admin')->count() }}</h3>
                    <p>Total Admins</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ \App\Models\User::whereNotNull('membership_expired_at')->count() }}</h3>
                    <p>Members with Plans</p>
                </div>
                <div class="icon">
                    <i class="fas fa-crown"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ \App\Models\User::where('status', true)->count() }}</h3>
                    <p>Active Accounts</p>
                </div>
                <div class="icon">
                    <i class="fas fa-user-check"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Next Admin Modules</h3>
        </div>
        <div class="card-body">
            <ul class="mb-0">
                <li>Member management</li>
                <li>Package and subscription controls</li>
                <li>Story/blog moderation</li>
                <li>Reports and analytics</li>
            </ul>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Expiring Within 7 Days</h3>
                    <a href="{{ route('admin.membership-management.index', ['expiring_days' => 7]) }}" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Plan</th>
                                <th>Expiry</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expiringSoonMembers as $member)
                                <tr>
                                    <td>{{ $member->name }}</td>
                                    <td>{{ $member->feature->name ?? '-' }}</td>
                                    <td>{{ $member->membership_expired_at?->format('d M Y') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No memberships expiring soon.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Pending Membership Payments</h3>
                    <a href="{{ route('admin.membership-payments.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-warning">Review Queue</a>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Member</th>
                                <th>Plan</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingPayments as $payment)
                                <tr>
                                    <td>{{ $payment->user->name ?? '-' }}</td>
                                    <td>{{ $payment->feature->name ?? '-' }}</td>
                                    <td>BDT {{ number_format((float) $payment->amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No pending payments.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
