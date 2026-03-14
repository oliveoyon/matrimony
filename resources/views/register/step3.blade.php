@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="about-hero">
    <div class="hero-content">
        <h1 class="hero-gradient">Family, Education & Career</h1>
        <p>Fill family, education, and career information. You can add multiple entries.</p>
    </div>
</section>

<!-- FORM SECTION -->
<section class="form-section">
    <div class="form-wrapper">

        <div class="form-card-lg">

            <form action="{{ route('register.saveStep3') }}" method="POST">
                @csrf

                @php
                    $oldData = session('register_step3', []);
                @endphp

                <!-- ================= FAMILY INFORMATION ================= -->
                <div class="form-block">
                    <h2 class="section-title">Family Information</h2>

                    <div class="form-grid cols-2">
                        <input type="text" name="father_name" placeholder="Father's Name" class="form-input" value="{{ old('father_name', $oldData['father_name'] ?? '') }}">
                        <input type="text" name="father_profession" placeholder="Father's Profession" class="form-input" value="{{ old('father_profession', $oldData['father_profession'] ?? '') }}">
                        <input type="text" name="father_contact" placeholder="Father's Contact" class="form-input" value="{{ old('father_contact', $oldData['father_contact'] ?? '') }}">

                        <input type="text" name="mother_name" placeholder="Mother's Name" class="form-input" value="{{ old('mother_name', $oldData['mother_name'] ?? '') }}">
                        <input type="text" name="mother_profession" placeholder="Mother's Profession" class="form-input" value="{{ old('mother_profession', $oldData['mother_profession'] ?? '') }}">
                        <input type="text" name="mother_contact" placeholder="Mother's Contact" class="form-input" value="{{ old('mother_contact', $oldData['mother_contact'] ?? '') }}">

                        <input type="number" name="total_brother" placeholder="Total Brother" class="form-input" value="{{ old('total_brother', $oldData['total_brother'] ?? '') }}">
                        <input type="number" name="total_sister" placeholder="Total Sister" class="form-input" value="{{ old('total_sister', $oldData['total_sister'] ?? '') }}">
                    </div>
                </div>

                <!-- ================= EDUCATION INFORMATION ================= -->
                <div class="form-block">
                    <h2 class="section-title">Education Information</h2>

                    <div id="education-wrapper">
                        @php
                            $educations = old('education', $oldData['education'] ?? [['institute'=>'','degree'=>'','field_of_study'=>'','registration_no'=>'','roll_no'=>'','starting_year'=>'','ending_year'=>'','result'=>'','out_of'=>'']]);
                        @endphp

                        @foreach($educations as $i => $edu)
                            <div class="education-row form-grid cols-2 mb-4 gap-4">
                                <input type="text" name="education[{{ $i }}][institute]" placeholder="Institute" class="form-input" value="{{ $edu['institute'] ?? '' }}">
                                <input type="text" name="education[{{ $i }}][degree]" placeholder="Degree" class="form-input" value="{{ $edu['degree'] ?? '' }}">
                                <input type="text" name="education[{{ $i }}][field_of_study]" placeholder="Field Of Study" class="form-input" value="{{ $edu['field_of_study'] ?? '' }}">
                                <input type="text" name="education[{{ $i }}][registration_no]" placeholder="Registration No." class="form-input" value="{{ $edu['registration_no'] ?? '' }}">
                                <input type="text" name="education[{{ $i }}][roll_no]" placeholder="Roll No." class="form-input" value="{{ $edu['roll_no'] ?? '' }}">
                                <input type="number" name="education[{{ $i }}][starting_year]" placeholder="Starting Year" class="form-input" value="{{ $edu['starting_year'] ?? '' }}">
                                <input type="number" name="education[{{ $i }}][ending_year]" placeholder="Ending Year" class="form-input" value="{{ $edu['ending_year'] ?? '' }}">
                                <input type="text" name="education[{{ $i }}][result]" placeholder="Result" class="form-input" value="{{ $edu['result'] ?? '' }}">
                                <input type="text" name="education[{{ $i }}][out_of]" placeholder="Out Of" class="form-input" value="{{ $edu['out_of'] ?? '' }}">
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-education" class="btn-submit mt-4">+ Add More Education</button>
                </div>

                <!-- ================= CAREER INFORMATION ================= -->
                <div class="form-block">
                    <h2 class="section-title">Career Information</h2>

                    <div id="career-wrapper">
                        @php
                            $careers = old('career', $oldData['career'] ?? [['company'=>'','designation'=>'','starting_year'=>'','ending_year'=>'']]);
                        @endphp

                        @foreach($careers as $i => $career)
                            <div class="career-row form-grid cols-2 mb-4 gap-4">
                                <input type="text" name="career[{{ $i }}][company]" placeholder="Company" class="form-input" value="{{ $career['company'] ?? '' }}">
                                <input type="text" name="career[{{ $i }}][designation]" placeholder="Designation" class="form-input" value="{{ $career['designation'] ?? '' }}">
                                <input type="number" name="career[{{ $i }}][starting_year]" placeholder="Starting Year" class="form-input" value="{{ $career['starting_year'] ?? '' }}">
                                <input type="number" name="career[{{ $i }}][ending_year]" placeholder="Ending Year" class="form-input" value="{{ $career['ending_year'] ?? '' }}">
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-career" class="btn-submit mt-4">+ Add More Career</button>
                </div>

                <!-- NAVIGATION -->
                <div class="form-navigation">
                    <a href="{{ route('register.step2') }}" class="btn-outline">← Previous</a>
                    <button type="submit" class="btn-submit">Next →</button>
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

/* MARGINS */
.mt-4 { margin-top: 16px; }
.mb-4 { margin-bottom: 16px; }
</style>
@endpush

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // =========================
    // EDUCATION DYNAMIC ROWS
    // =========================
    let educationWrapper = document.getElementById('education-wrapper');
    let addEducationBtn = document.getElementById('add-education');
    let educationIndex = educationWrapper.children.length;

    addEducationBtn.addEventListener('click', function() {
        let newRow = document.createElement('div');
        newRow.className = 'education-row form-grid cols-2 mb-4 gap-4';
        newRow.innerHTML = `
            <input type="text" name="education[${educationIndex}][institute]" placeholder="Institute" class="form-input">
            <input type="text" name="education[${educationIndex}][degree]" placeholder="Degree" class="form-input">
            <input type="text" name="education[${educationIndex}][field_of_study]" placeholder="Field Of Study" class="form-input">
            <input type="text" name="education[${educationIndex}][registration_no]" placeholder="Registration No." class="form-input">
            <input type="text" name="education[${educationIndex}][roll_no]" placeholder="Roll No." class="form-input">
            <input type="number" name="education[${educationIndex}][starting_year]" placeholder="Starting Year" class="form-input">
            <input type="number" name="education[${educationIndex}][ending_year]" placeholder="Ending Year" class="form-input">
            <input type="text" name="education[${educationIndex}][result]" placeholder="Result" class="form-input">
            <input type="text" name="education[${educationIndex}][out_of]" placeholder="Out Of" class="form-input">
        `;
        educationWrapper.appendChild(newRow);
        educationIndex++;
    });

    // =========================
    // CAREER DYNAMIC ROWS
    // =========================
    let careerWrapper = document.getElementById('career-wrapper');
    let addCareerBtn = document.getElementById('add-career');
    let careerIndex = careerWrapper.children.length;

    addCareerBtn.addEventListener('click', function() {
        let newRow = document.createElement('div');
        newRow.className = 'career-row form-grid cols-2 mb-4 gap-4';
        newRow.innerHTML = `
            <input type="text" name="career[${careerIndex}][company]" placeholder="Company" class="form-input">
            <input type="text" name="career[${careerIndex}][designation]" placeholder="Designation" class="form-input">
            <input type="number" name="career[${careerIndex}][starting_year]" placeholder="Starting Year" class="form-input">
            <input type="number" name="career[${careerIndex}][ending_year]" placeholder="Ending Year" class="form-input">
        `;
        careerWrapper.appendChild(newRow);
        careerIndex++;
    });

});
</script>
@endpush
