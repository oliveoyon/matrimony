@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container">
            <div class="page-header text-center">
                <h1 class="gradient-text">Submit Membership Payment</h1>
                <p class="sub-text">Choose your plan, pay via mobile banking, then submit transaction details for admin approval.</p>
            </div>

            @if (session('success'))
                <div class="alert-success-box">{{ session('success') }}</div>
            @endif

            <form action="{{ route('subscribe.store') }}" method="POST" enctype="multipart/form-data" class="subscribe-form">
                @csrf

                <div class="form-group">
                    <label for="feature_id">Select Plan</label>
                    <select name="feature_id" id="feature_id" required>
                        <option value="">-- Choose Plan --</option>
                        @foreach ($features as $feature)
                            <option value="{{ $feature->id }}" data-price="{{ $feature->price }}"
                                @selected((string) old('feature_id', $selectedFeature?->id) === (string) $feature->id)>
                                {{ $feature->name }} - BDT {{ number_format((float) $feature->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @error('feature_id')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_method">Payment Method</label>
                    <select name="payment_method" id="payment_method" required>
                        <option value="">-- Choose Method --</option>
                        <option value="bkash" @selected(old('payment_method') === 'bkash')>bKash</option>
                        <option value="nagad" @selected(old('payment_method') === 'nagad')>Nagad</option>
                        <option value="rocket" @selected(old('payment_method') === 'rocket')>Rocket</option>
                        <option value="bank" @selected(old('payment_method') === 'bank')>Bank</option>
                    </select>
                    @error('payment_method')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_number">Payment Number</label>
                    <input type="text" name="payment_number" id="payment_number" value="{{ old('payment_number') }}" placeholder="Sender mobile/bank number" required>
                    @error('payment_number')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="transaction_id">Transaction ID</label>
                    <input type="text" name="transaction_id" id="transaction_id" value="{{ old('transaction_id') }}" placeholder="Enter transaction ID" required>
                    @error('transaction_id')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="amount">Amount (BDT)</label>
                    <input type="number" step="0.01" min="0" name="amount" id="amount" value="{{ old('amount', $selectedFeature?->price) }}" required>
                    @error('amount')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="payment_slip">Payment Slip (Optional)</label>
                    <input type="file" name="payment_slip" id="payment_slip" accept=".jpg,.jpeg,.png,.pdf">
                    <small>Accepted: jpg, png, pdf (max 4MB).</small>
                    @error('payment_slip')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group text-center">
                    <button type="submit" class="btn">Submit Payment</button>
                </div>
            </form>

            <div class="payment-history">
                <h3 class="gradient-text">Your Recent Payment Requests</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Plan</th>
                                <th>Transaction</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                                <tr>
                                    <td>{{ $payment->created_at->format('d M Y') }}</td>
                                    <td>{{ $payment->feature->name }}</td>
                                    <td>{{ $payment->transaction_id }}</td>
                                    <td>BDT {{ number_format((float) $payment->amount, 2) }}</td>
                                    <td>
                                        @if($payment->status === 'pending')
                                            <span class="status-badge pending">Pending</span>
                                        @elseif($payment->status === 'approved')
                                            <span class="status-badge approved">Approved</span>
                                        @else
                                            <span class="status-badge rejected">Rejected</span>
                                        @endif
                                    </td>
                                    <td>{{ $payment->admin_note ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center;">No payment requests yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('css')
<style>
.alert-success-box {
    margin-bottom: 16px;
    padding: 12px;
    border-radius: 8px;
    background: #dcfce7;
    color: #166534;
}
.error-msg {
    display: block;
    color: #dc2626;
    margin-top: 4px;
    font-size: 12px;
}
.payment-history {
    margin-top: 36px;
}
.table-wrap {
    overflow-x: auto;
    background: #fff;
    border-radius: 10px;
    padding: 8px;
}
.table-wrap table {
    width: 100%;
    border-collapse: collapse;
}
.table-wrap th,
.table-wrap td {
    border-bottom: 1px solid #e5e7eb;
    padding: 10px;
    text-align: left;
    font-size: 14px;
}
.status-badge {
    padding: 4px 8px;
    border-radius: 999px;
    font-size: 12px;
}
.status-badge.pending {
    background: #fef3c7;
    color: #92400e;
}
.status-badge.approved {
    background: #dcfce7;
    color: #166534;
}
.status-badge.rejected {
    background: #fee2e2;
    color: #991b1b;
}
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const featureSelect = document.getElementById('feature_id');
    const amountInput = document.getElementById('amount');

    if (!featureSelect || !amountInput) {
        return;
    }

    featureSelect.addEventListener('change', function () {
        const selected = featureSelect.options[featureSelect.selectedIndex];
        const price = selected ? selected.getAttribute('data-price') : '';
        if (price) {
            amountInput.value = price;
        }
    });
});
</script>
@endpush
