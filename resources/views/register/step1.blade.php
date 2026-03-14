@extends('layouts.app')

@section('content')
<!-- HERO -->
<section class="about-hero">
    <div class="hero-content">
        <h1 class="hero-gradient">Create Your Account</h1>
        <p>Provide your valid information to register with Gulshan Marriage Media.</p>
    </div>
</section>

<!-- CENTERED FORM -->
<section class="form-section">
    <div class="form-wrapper">
        <div class="form-card">
            <h2>Basic Information</h2>

            <form action="{{ route('register.saveStep1') }}" method="POST">
                @csrf

                <!-- Looking For -->
                <div class="form-group">
                    <label for="looking_for">Looking For</label>
                    <select name="looking_for" id="looking_for" class="form-input" required>
                        <option value="" disabled selected>Select</option>
                        @foreach (config('matrimony.looking_for') as $key => $val)
                            <option value="{{ $key }}" 
                                @selected(old('looking_for', $oldData['looking_for'] ?? '') == $key)>
                                {{ $val }}
                            </option>
                        @endforeach
                    </select>
                    @error('looking_for')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Name -->
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="form-input"
                        value="{{ old('name', $oldData['name'] ?? '') }}" required>
                    @error('name')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-input"
                        value="{{ old('email', $oldData['email'] ?? '') }}" required>
                    @error('email')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" name="phone" id="phone" class="form-input"
                        value="{{ old('phone', $oldData['phone'] ?? '') }}" required>
                    @error('phone')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-input" required>
                    @error('password')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Feature -->
                <div class="form-group">
                    <label for="feature_id">Feature</label>
                    <select name="feature_id" id="feature_id" class="form-input">
                        <option value="">Select Feature</option>
                        @foreach ($features as $feature)
                            <option value="{{ $feature->id }}" data-price="{{ $feature->price }}"
                                @selected(old('feature_id', $oldData['feature_id'] ?? '') == $feature->id)>
                                {{ $feature->name }} - BDT {{ number_format((float) $feature->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @error('feature_id')
                        <span class="error-msg">{{ $message }}</span>
                    @enderror
                </div>

                <div id="payment-box" style="display:none;">
                    <div class="form-group">
                        <label for="payment_method">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="form-input">
                            <option value="">Select Method</option>
                            <option value="bkash" @selected(old('payment_method', $oldData['payment_method'] ?? '') === 'bkash')>bKash</option>
                            <option value="nagad" @selected(old('payment_method', $oldData['payment_method'] ?? '') === 'nagad')>Nagad</option>
                            <option value="rocket" @selected(old('payment_method', $oldData['payment_method'] ?? '') === 'rocket')>Rocket</option>
                            <option value="bank" @selected(old('payment_method', $oldData['payment_method'] ?? '') === 'bank')>Bank</option>
                        </select>
                        @error('payment_method')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="payment_number">Payment Number</label>
                        <input type="text" name="payment_number" id="payment_number" class="form-input"
                            value="{{ old('payment_number', $oldData['payment_number'] ?? '') }}" placeholder="Sender mobile/bank number">
                        @error('payment_number')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="transaction_id">Transaction ID</label>
                        <input type="text" name="transaction_id" id="transaction_id" class="form-input"
                            value="{{ old('transaction_id', $oldData['transaction_id'] ?? '') }}" placeholder="Enter transaction ID">
                        @error('transaction_id')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="amount">Amount (BDT)</label>
                        <input type="number" step="0.01" min="0" name="amount" id="amount" class="form-input"
                            value="{{ old('amount', $oldData['amount'] ?? '') }}">
                        @error('amount')
                            <span class="error-msg">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn-submit">Next →</button>
            </form>
        </div>
    </div>
</section>
@endsection


@push('css')
<style>

/* HERO SECTION */
.about-hero {
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('img/5.jpg') }}') center/cover no-repeat;
    padding: 120px 20px;
    text-align: center;
    color: #fff;
}

.hero-content h1 {
    font-size: 42px;
    margin-bottom: 12px;
}

/* Gradient text ONLY for this hero title */
.hero-gradient {
    background: linear-gradient(90deg, #16a34a, #0f766e);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.about-hero p {
    font-size: 16px;
    opacity: 0.9;
}

/* FORM SECTION */
.form-section {
    background: #f9f9f9;
    padding: 80px 20px;
    min-height: 60vh;
    display: flex;
    justify-content: center;
}

.form-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
}

/* FORM CARD */
.form-card {
    background: #fff;
    padding: 40px 30px;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    max-width: 400px;
    width: 100%;
    transition: all 0.3s ease;
}

.form-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.form-card h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 30px;
}

/* FORM FIELDS */
.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 6px;
    color: #333;
}

.form-input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    background: #fafafa;
    box-sizing: border-box;
    outline: none;
    transition: all 0.3s ease;
}

.form-input:focus {
    border-color: #16a34a;
    box-shadow: 0 0 0 2px rgba(22,163,74,0.2);
    background: #fff;
}

.error-msg {
    color: #ef4444;
    font-size: 12px;
    margin-top: 4px;
}

/* GRADIENT SUBMIT BUTTON */
.btn-submit {
    width: 100%;
    padding: 14px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(90deg, #16a34a, #0f766e);
    color: #fff;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-submit:hover {
    opacity: 0.9;
}

/* RESPONSIVE */
@media (max-width: 480px) {
    .form-card {
        padding: 30px 20px;
    }
}

</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const featureSelect = document.getElementById('feature_id');
    const paymentBox = document.getElementById('payment-box');
    const amountInput = document.getElementById('amount');

    function togglePaymentBox() {
        const selectedOption = featureSelect.options[featureSelect.selectedIndex];
        const price = selectedOption ? selectedOption.getAttribute('data-price') : null;
        const hasFeature = featureSelect.value !== '';

        paymentBox.style.display = hasFeature ? 'block' : 'none';

        if (!hasFeature) {
            return;
        }

        if (price && !amountInput.value) {
            amountInput.value = price;
        }
    }

    togglePaymentBox();
    featureSelect.addEventListener('change', togglePaymentBox);
});
</script>
@endpush
