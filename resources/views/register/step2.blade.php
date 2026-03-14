@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="about-hero">
    <div class="hero-content">
        <h1 class="hero-gradient">Complete Your Profile</h1>
        <p>Provide your detailed information to continue registration.</p>
    </div>
</section>

<!-- FORM SECTION -->
<section class="form-section">
    <div class="form-wrapper">

        <div class="form-card-lg">

            <form action="{{ route('register.saveStep2') }}" method="POST">
                @csrf

                <!-- ================= BASIC INFORMATION ================= -->
                <div class="form-block">

                    <h2 class="section-title">Basic Information</h2>
                    <p class="section-subtitle">
                        Fill your basic information. You can skip optional fields.
                    </p>

                    <div class="form-grid cols-4">

                        <div class="form-group">
                            <label>Date of Birth</label>
                            <input type="date" name="date_of_birth"
                                   value="{{ old('date_of_birth', $oldData['date_of_birth'] ?? '') }}"
                                   class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" class="form-input" required>
                                @foreach(config('matrimony.genders') as $key => $val)
                                    <option value="{{ $key }}" @selected(old('gender', $oldData['gender'] ?? '') == $key)>
                                        {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Religion</label>
                            <select name="religion" class="form-input" required>
                                @foreach(config('matrimony.religions') as $key => $val)
                                    <option value="{{ $key }}" @selected(old('religion', $oldData['religion'] ?? '') == $key)>
                                        {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Marital Status</label>
                            <select name="marital_status" class="form-input" required>
                                @foreach(config('matrimony.marital_status') as $key => $val)
                                    <option value="{{ $key }}" @selected(old('marital_status', $oldData['marital_status'] ?? '') == $key)>
                                        {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Languages</label>
                            <select name="languages[]" class="form-input" multiple>
                                @foreach(config('matrimony.languages') as $key => $val)
                                    <option value="{{ $key }}"
                                        @selected(collect(old('languages', $oldData['languages'] ?? []))->contains($key))>
                                        {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Profession</label>
                            <select name="profession" class="form-input" required>
                                @foreach(config('matrimony.professions') as $key => $val)
                                    <option value="{{ $key }}" @selected(old('profession', $oldData['profession'] ?? '') == $key)>
                                        {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Financial Condition</label>
                            <input type="text" name="financial_condition"
                                   value="{{ old('financial_condition', $oldData['financial_condition'] ?? '') }}"
                                   class="form-input">
                        </div>

                        <div class="form-group">
                            <label>Smoking Habit</label>
                            <select name="smoking_habit" class="form-input">
                                @foreach(config('matrimony.smoking_habits') as $key => $val)
                                    <option value="{{ $key }}" @selected(old('smoking_habit', $oldData['smoking_habit'] ?? '') == $key)>
                                        {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Drinking Habit</label>
                            <select name="drinking_habit" class="form-input">
                                @foreach(config('matrimony.drinking_status') as $key => $val)
                                    <option value="{{ $key }}" @selected(old('drinking_habit', $oldData['drinking_habit'] ?? '') == $key)>
                                        {{ $val }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>

                <!-- ================= PRESENT ADDRESS ================= -->
                <div class="form-block">
                    <h3 class="block-title">Present Address</h3>

                    <div class="form-grid cols-3">
                        <input type="text" name="present_address" placeholder="Address" class="form-input">
                        <input type="text" name="present_city" placeholder="City" class="form-input">
                        <input type="text" name="present_state" placeholder="State" class="form-input">
                        <input type="text" name="present_country" placeholder="Country" class="form-input">
                        <input type="text" name="present_zip" placeholder="Zip Code" class="form-input">
                    </div>
                </div>

                <!-- ================= PERMANENT ADDRESS ================= -->
                <div class="form-block">
                    <h3 class="block-title">Permanent Address</h3>

                    <div class="form-grid cols-3">
                        <input type="text" name="permanent_address" placeholder="Address" class="form-input">
                        <input type="text" name="permanent_city" placeholder="City" class="form-input">
                        <input type="text" name="permanent_state" placeholder="State" class="form-input">
                        <input type="text" name="permanent_country" placeholder="Country" class="form-input">
                        <input type="text" name="permanent_zip" placeholder="Zip Code" class="form-input">
                    </div>
                </div>

                <!-- NAVIGATION -->
                <div class="form-navigation">
                    <a href="{{ route('register.step1') }}" class="btn-outline">← Previous</a>
                    <button type="submit" class="btn-submit">Next →</button>
                </div>

            </form>

        </div>
    </div>
</section>
@endsection

@push('css')
<style>

/* HERO (same as Step 1) */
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
    max-width: 1100px;
    width: 100%;
}

/* BLOCK */
.form-block {
    margin-bottom: 45px;
}

/* TITLES */
.section-title {
    font-size: 26px;
    margin-bottom: 10px;
}

.section-subtitle {
    color: #666;
    margin-bottom: 30px;
}

.block-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 20px;
    border-bottom: 2px solid #16a34a;
    display: inline-block;
    padding-bottom: 6px;
}

/* GRID */
.form-grid {
    display: grid;
    gap: 20px;
}

.cols-4 { grid-template-columns: repeat(4, 1fr); }
.cols-3 { grid-template-columns: repeat(3, 1fr); }

@media (max-width: 992px) {
    .cols-4, .cols-3 { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 600px) {
    .form-grid { grid-template-columns: 1fr !important; }
}

/* FORM */
.form-group {
    display: flex;
    flex-direction: column;
}

label {
    font-weight: 600;
    font-size: 13px;
    margin-bottom: 6px;
}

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

/* NAVIGATION */
.form-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
}

/* BUTTONS (same as step 1) */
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

.btn-outline {
    padding: 10px 20px;
    border: 1px solid #16a34a;
    color: #16a34a;
    border-radius: 10px;
    text-decoration: none;
}

.btn-outline:hover {
    background: #16a34a;
    color: #fff;
}

</style>
@endpush