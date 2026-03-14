@extends('layouts.dashboard')

@section('dashboard-content')
<div class="dashboard-section">
    <h2 class="gradient-text" style="margin-bottom:16px;">Membership Subscription</h2>
    <p style="margin-bottom:16px;">Submit mobile banking payment details for your selected plan.</p>
    <a href="{{ route('subscribe') }}" class="btn">Submit New Payment</a>
</div>

<div class="dashboard-section" style="margin-top: 24px;">
    <h3 style="margin-bottom:12px;">Payment History</h3>
    <div style="overflow-x:auto;background:#fff;border-radius:12px;padding:8px;">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Date</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Plan</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Transaction</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Amount</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Status</th>
                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Note</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $payment->created_at->format('d M Y') }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $payment->feature->name }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $payment->transaction_id }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">BDT {{ number_format((float)$payment->amount, 2) }}</td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">
                            @if($payment->status === 'pending')
                                <span style="background:#fef3c7;color:#92400e;padding:3px 8px;border-radius:999px;font-size:12px;">Pending</span>
                            @elseif($payment->status === 'approved')
                                <span style="background:#dcfce7;color:#166534;padding:3px 8px;border-radius:999px;font-size:12px;">Approved</span>
                            @else
                                <span style="background:#fee2e2;color:#991b1b;padding:3px 8px;border-radius:999px;font-size:12px;">Rejected</span>
                            @endif
                        </td>
                        <td style="padding:10px;border-bottom:1px solid #f1f5f9;">{{ $payment->admin_note ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:10px;text-align:center;">No payment history found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $payments->links() }}
    </div>
</div>
@endsection
