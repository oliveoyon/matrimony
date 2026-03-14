@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="about-hero">
    <div class="hero-content">
        <h1 class="hero-gradient">Member Login</h1>
        <p>Login to your account to continue.</p>
    </div>
</section>

<!-- FORM SECTION -->
<section class="form-section">
    <div class="form-wrapper">
        <div class="form-card-lg">

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-300 rounded text-red-700">
                    <ul class="mb-0 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('member-login') }}" method="POST">
                @csrf

                <div class="form-block">
                    <div class="form-grid cols-2">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus>
                        </div>

                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-input" required>
                        </div>
                    </div>
                </div>

                <div class="form-block">
                    <div class="flex justify-between items-center">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="remember" class="form-input" value="1">
                            Remember Me
                        </label>

                        <a href="{{ route('password.request') }}" class="text-sm text-emerald-700 hover:text-emerald-600">
                            Forgot Password?
                        </a>
                    </div>
                </div>

                <div class="form-navigation mt-6">
                    <button type="submit" class="btn-submit w-full">Login →</button>
                </div>
            </form>

        </div>
    </div>
</section>

@endsection

@push('css')
<style>
/* HERO */
.about-hero {
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                url('{{ asset('img/5.jpg') }}') center/cover no-repeat;
    padding: 120px 20px;
    text-align: center;
    color: #fff;
}

.hero-gradient {
    background: linear-gradient(90deg, #16a34a, #0f766e);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* FORM SECTION */
.form-section {
    background: #f9f9f9;
    padding: 80px 20px;
    display: flex;
    justify-content: center;
}

.form-wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
}

.form-card-lg {
    background: #fff;
    padding: 45px;
    border-radius: 16px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    max-width: 500px;
    width: 100%;
}

/* FORM BLOCK */
.form-block {
    margin-bottom: 25px;
}

/* GRID */
.form-grid {
    display: grid;
    gap: 20px;
}

.cols-2 { grid-template-columns: repeat(2, 1fr); }

@media (max-width: 992px) {
    .cols-2 { grid-template-columns: 1fr; }
}

/* FORM INPUT */
.form-input {
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    background: #fafafa;
    font-size: 14px;
    transition: 0.3s;
}

.form-input:focus {
    border-color: #16a34a;
    box-shadow: 0 0 0 2px rgba(22,163,74,0.2);
    background: #fff;
    outline: none;
}

/* BUTTONS */
.btn-submit {
    padding: 12px 25px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(90deg, #16a34a, #0f766e);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
}

.btn-submit:hover {
    opacity: 0.9;
}

/* LINKS */
a {
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
</style>
@endpush