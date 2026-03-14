@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title mb-0">Membership Management</h3>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('admin.membership-management.index') }}" class="form-inline mb-3">
            <label class="mr-2" for="status">Status</label>
            <select name="status" id="status" class="form-control mr-3">
                <option value="" @selected($status === '')>All</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="expired" @selected($status === 'expired')>Expired</option>
                <option value="pending" @selected($status === 'pending')>Pending Approval</option>
            </select>

            <label class="mr-2" for="expiring_days">Expiring In</label>
            <select name="expiring_days" id="expiring_days" class="form-control mr-3">
                <option value="0" @selected($expiringDays === 0)>Any</option>
                <option value="3" @selected($expiringDays === 3)>3 days</option>
                <option value="7" @selected($expiringDays === 7)>7 days</option>
                <option value="15" @selected($expiringDays === 15)>15 days</option>
                <option value="30" @selected($expiringDays === 30)>30 days</option>
            </select>

            <button type="submit" class="btn btn-primary">Apply Filter</button>
            <a href="{{ route('admin.membership-management.index') }}" class="btn btn-secondary ml-2">Reset</a>
            <a href="{{ route('admin.membership-management.export-csv', ['status' => $status, 'expiring_days' => $expiringDays]) }}" class="btn btn-outline-success ml-2">Export CSV</a>
        </form>

        <form method="POST" action="{{ route('admin.membership-management.bulk-update') }}" id="bulkActionForm" class="mb-3">
            @csrf
            <div class="row">
                <div class="col-md-2 mb-2">
                    <select name="action_type" id="action_type" class="form-control form-control-sm" required>
                        <option value="">Bulk Action</option>
                        <option value="change_plan">Change Plan</option>
                        <option value="extend">Extend</option>
                        <option value="cancel">Cancel</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2 bulk-change-only d-none">
                    <select name="bulk_feature_id" class="form-control form-control-sm">
                        <option value="">Select Plan</option>
                        @foreach($features as $feature)
                            <option value="{{ $feature->id }}">{{ $feature->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2 bulk-change-only d-none">
                    <input type="number" name="bulk_duration_days" class="form-control form-control-sm" placeholder="Days (optional)">
                </div>
                <div class="col-md-2 mb-2 bulk-extend-only d-none">
                    <input type="number" name="bulk_extend_days" class="form-control form-control-sm" placeholder="Extend days">
                </div>
                <div class="col-md-3 mb-2">
                    <input type="text" name="bulk_note" class="form-control form-control-sm" placeholder="Bulk note / cancel reason">
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-sm btn-dark btn-block" onclick="return confirm('Apply bulk action to selected members?');">Apply Bulk</button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 40px;">
                            <input type="checkbox" id="select_all_members">
                        </th>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Current Plan</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Quick Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $member)
                        @php
                            $isExpired = $member->membership_expired_at && $member->membership_expired_at->isPast();
                            $hasPlan = !empty($member->feature_id);
                            $statusLabel = 'No Plan';
                            $statusClass = 'secondary';
                            if ($member->pending_payments_count > 0) {
                                $statusLabel = 'Pending Approval';
                                $statusClass = 'warning';
                            } elseif ($hasPlan && !$isExpired) {
                                $statusLabel = 'Active';
                                $statusClass = 'success';
                            } elseif ($hasPlan && $isExpired) {
                                $statusLabel = 'Expired';
                                $statusClass = 'danger';
                            }
                        @endphp
                        <tr>
                            <td>
                                <input type="checkbox" name="bulk_member_ids[]" value="{{ $member->id }}" form="bulkActionForm" class="member-checkbox">
                            </td>
                            <td>{{ $member->id }}</td>
                            <td>
                                {{ $member->name }}<br>
                                <small>{{ $member->email }}</small>
                            </td>
                            <td>{{ $member->feature->name ?? '-' }}</td>
                            <td>{{ $member->membership_expired_at?->format('d M Y h:i A') ?? 'N/A' }}</td>
                            <td><span class="badge badge-{{ $statusClass }}">{{ $statusLabel }}</span></td>
                            <td style="min-width:420px;">
                                <form method="POST" action="{{ route('admin.membership-management.change-plan', $member) }}" class="mb-2">
                                    @csrf
                                    <div class="input-group input-group-sm mb-1">
                                        <select name="feature_id" class="form-control" required>
                                            <option value="">Select Plan</option>
                                            @foreach($features as $feature)
                                                <option value="{{ $feature->id }}">{{ $feature->name }} ({{ $feature->duration_days ?? 'flex' }} days)</option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="duration_days" class="form-control" placeholder="Days (optional)">
                                        <input type="text" name="note" class="form-control" placeholder="Note (optional)">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary">Change</button>
                                        </div>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('admin.membership-management.extend', $member) }}" class="mb-2">
                                    @csrf
                                    <div class="input-group input-group-sm mb-1">
                                        <input type="number" name="extend_days" class="form-control" placeholder="Extend days" required>
                                        <input type="text" name="note" class="form-control" placeholder="Note (optional)">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-success">Extend</button>
                                        </div>
                                    </div>
                                </form>

                                <form method="POST" action="{{ route('admin.membership-management.cancel', $member) }}">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="note" class="form-control" placeholder="Cancel reason (required)" required>
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Cancel membership for this member?')">Cancel</button>
                                        </div>
                                    </div>
                                </form>

                                <a href="{{ route('admin.membership-management.index', array_filter(['member_id' => $member->id, 'status' => $status, 'expiring_days' => $expiringDays])) }}" class="btn btn-link btn-sm pl-0 mt-1">View Member History</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No members found for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h3 class="card-title mb-0">
            Membership Action History
            @if($memberId > 0)
                <small class="text-muted">for Member ID: {{ $memberId }}</small>
            @endif
        </h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Member</th>
                        <th>Action</th>
                        <th>From/To Plan</th>
                        <th>Expiry Change</th>
                        <th>Admin</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y h:i A') }}</td>
                            <td>{{ $log->user->name }} (#{{ $log->user_id }})</td>
                            <td>{{ str_replace('_', ' ', ucfirst($log->action)) }}</td>
                            <td>{{ $log->oldFeature->name ?? '-' }} → {{ $log->newFeature->name ?? '-' }}</td>
                            <td>{{ $log->old_expired_at?->format('d M Y') ?? '-' }} → {{ $log->new_expired_at?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $log->admin->name ?? '-' }}</td>
                            <td>{{ $log->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No membership action history found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select_all_members');
    const checkboxes = document.querySelectorAll('.member-checkbox');
    const actionType = document.getElementById('action_type');
    const changeFields = document.querySelectorAll('.bulk-change-only');
    const extendFields = document.querySelectorAll('.bulk-extend-only');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(function (cb) { cb.checked = selectAll.checked; });
        });
    }

    function toggleBulkFields() {
        const action = actionType ? actionType.value : '';
        changeFields.forEach(function (el) { el.classList.toggle('d-none', action !== 'change_plan'); });
        extendFields.forEach(function (el) { el.classList.toggle('d-none', action !== 'extend'); });
    }

    if (actionType) {
        actionType.addEventListener('change', toggleBulkFields);
        toggleBulkFields();
    }
});
</script>
@endpush
