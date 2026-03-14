@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Membership Payments</h3>
        <div>
            <a href="{{ route('admin.membership-payments.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
            <a href="{{ route('admin.membership-payments.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">Pending</a>
            <a href="{{ route('admin.membership-payments.index', ['status' => 'approved']) }}" class="btn btn-sm {{ $status === 'approved' ? 'btn-success' : 'btn-outline-success' }}">Approved</a>
            <a href="{{ route('admin.membership-payments.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">Rejected</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member</th>
                        <th>Plan</th>
                        <th>Method/Number</th>
                        <th>Transaction</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>
                                {{ $payment->user->name }}<br>
                                <small>{{ $payment->user->email }}</small>
                            </td>
                            <td>{{ $payment->feature->name }}</td>
                            <td>{{ strtoupper($payment->payment_method) }}<br><small>{{ $payment->payment_number }}</small></td>
                            <td>
                                {{ $payment->transaction_id }}
                                @if($payment->proof_path)
                                    <br><a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank">View Slip</a>
                                @endif
                            </td>
                            <td>BDT {{ number_format((float)$payment->amount, 2) }}</td>
                            <td>
                                @if($payment->status === 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @elseif($payment->status === 'approved')
                                    <span class="badge badge-success">Approved</span>
                                @else
                                    <span class="badge badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td>{{ $payment->created_at->format('d M Y h:i A') }}</td>
                            <td style="min-width: 260px;">
                                @if($payment->status === 'pending')
                                    <form method="POST" action="{{ route('admin.membership-payments.approve', $payment) }}" class="mb-2">
                                        @csrf
                                        <input type="text" name="admin_note" class="form-control form-control-sm mb-1" placeholder="Note (optional)">
                                        <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.membership-payments.reject', $payment) }}">
                                        @csrf
                                        <input type="text" name="admin_note" class="form-control form-control-sm mb-1" placeholder="Rejection reason (required)">
                                        <button type="submit" class="btn btn-sm btn-danger">Reject</button>
                                    </form>
                                @else
                                    <small>
                                        Reviewed: {{ optional($payment->reviewer)->name ?? '-' }}<br>
                                        {{ optional($payment->reviewed_at)->format('d M Y h:i A') ?? '-' }}<br>
                                        Note: {{ $payment->admin_note ?? '-' }}
                                    </small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No payments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
