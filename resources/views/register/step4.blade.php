@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="about-hero">
    <div class="hero-content">
        <h1 class="hero-gradient">Physical Attributes & Partner Expectations</h1>
        <p>Complete your physical info and partner preferences. Profile completion shows your progress.</p>
    </div>
</section>

<!-- FORM SECTION -->
<section class="form-section">
    <div class="form-wrapper">
        <div class="form-card-lg">

            <form action="{{ route('register.saveStep4') }}" method="POST">
                @csrf

                @php
                    $old = session('register_step4', []);
                @endphp

                <!-- PHYSICAL ATTRIBUTES -->
                <div class="form-block">
                    <h2 class="section-title">Physical Attributes</h2>

                    <div class="form-grid cols-2">
                        <select name="complexion" class="form-input w-full">
                            <option value="">Select Complexion</option>
                            @foreach(config('matrimony.complexion') as $c)
                                <option value="{{ $c }}" @selected(($old['complexion'] ?? '') == $c)>{{ $c }}</option>
                            @endforeach
                        </select>

                        <input type="text" name="height" placeholder="Height (cm)" class="form-input w-full" value="{{ $old['height'] ?? '' }}">
                        <input type="text" name="weight" placeholder="Weight (kg)" class="form-input w-full" value="{{ $old['weight'] ?? '' }}">

                        <select name="blood_group" class="form-input w-full">
                            <option value="">Select Blood Group</option>
                            @foreach(config('matrimony.blood_groups') as $b)
                                <option value="{{ $b }}" @selected(($old['blood_group'] ?? '') == $b)>{{ $b }}</option>
                            @endforeach
                        </select>

                        <input type="text" name="eye_color" placeholder="Eye Color" class="form-input w-full" value="{{ $old['eye_color'] ?? '' }}">
                        <input type="text" name="hair_color" placeholder="Hair Color" class="form-input w-full" value="{{ $old['hair_color'] ?? '' }}">

                        <select name="disability" class="form-input w-full">
                            <option value="">Disability</option>
                            @foreach(config('matrimony.disability') as $d)
                                <option value="{{ $d }}" @selected(($old['disability'] ?? '') == $d)>{{ $d }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- PARTNER EXPECTATIONS -->
                <div class="form-block">
                    <h2 class="section-title">Partner Expectations</h2>

                    <div class="form-grid cols-2">
                        <textarea name="general_requirement" placeholder="General Requirement" class="form-input w-full">{{ $old['general_requirement'] ?? '' }}</textarea>

                        <select name="country" class="form-input w-full">
                            <option value="">Preferred Country</option>
                            @foreach(config('matrimony.countries') as $country)
                                <option value="{{ $country }}" @selected(($old['country'] ?? '') == $country)>{{ $country }}</option>
                            @endforeach
                        </select>

                        <input type="number" name="min_age" placeholder="Minimum Age" class="form-input w-full" value="{{ $old['min_age'] ?? '' }}">
                        <input type="number" name="max_age" placeholder="Maximum Age" class="form-input w-full" value="{{ $old['max_age'] ?? '' }}">

                        <input type="text" name="min_height" placeholder="Minimum Height" class="form-input w-full" value="{{ $old['min_height'] ?? '' }}">
                        <input type="text" name="max_height" placeholder="Maximum Height" class="form-input w-full" value="{{ $old['max_height'] ?? '' }}">
                        <input type="text" name="max_weight" placeholder="Maximum Weight" class="form-input w-full" value="{{ $old['max_weight'] ?? '' }}">

                        <select name="marital_status" class="form-input w-full">
                            <option value="">Marital Status</option>
                            @foreach(config('matrimony.marital_status') as $m)
                                <option value="{{ $m }}" @selected(($old['marital_status'] ?? '') == $m)>{{ $m }}</option>
                            @endforeach
                        </select>

                        <select name="religion" class="form-input w-full">
                            <option value="">Religion</option>
                            @foreach(config('matrimony.religions') as $r)
                                <option value="{{ $r }}" @selected(($old['religion'] ?? '') == $r)>{{ $r }}</option>
                            @endforeach
                        </select>

                        <select name="smoking_habit" class="form-input w-full">
                            <option value="">Smoking Habit</option>
                            @foreach(config('matrimony.smoking_habits') as $s)
                                <option value="{{ $s }}" @selected(($old['smoking_habit'] ?? '') == $s)>{{ $s }}</option>
                            @endforeach
                        </select>

                        <select name="drinking_habit" class="form-input w-full">
                            <option value="">Drinking Habit</option>
                            @foreach(config('matrimony.drinking_status') as $d)
                                <option value="{{ $d }}" @selected(($old['drinking_habit'] ?? '') == $d)>{{ $d }}</option>
                            @endforeach
                        </select>

                        <input type="text" name="min_degree" placeholder="Minimum Degree" class="form-input w-full" value="{{ $old['min_degree'] ?? '' }}">
                        <input type="text" name="profession" placeholder="Profession" class="form-input w-full" value="{{ $old['profession'] ?? '' }}">
                        <input type="text" name="languages" placeholder="Languages" class="form-input w-full" value="{{ $old['languages'] ?? '' }}">
                        <input type="text" name="personality" placeholder="Personality" class="form-input w-full" value="{{ $old['personality'] ?? '' }}">
                        <input type="text" name="financial_condition" placeholder="Financial Condition" class="form-input w-full" value="{{ $old['financial_condition'] ?? '' }}">
                        <input type="text" name="family_position" placeholder="Family Position" class="form-input w-full" value="{{ $old['family_position'] ?? '' }}">
                    </div>
                </div>

                <!-- NAVIGATION -->
                <div class="form-navigation">
                    <a href="{{ route('register.step3') }}" class="btn-outline">← Previous</a>
                    <button type="submit" class="btn-submit">Complete Registration →</button>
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
    margin-bottom: 20px;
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

/* FORM INPUTS */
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

/* TEXTAREA */
textarea.form-input {
    min-height: 80px;
    resize: vertical;
}

/* NAVIGATION */
.form-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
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

.btn-submit:hover { opacity: 0.9; }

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