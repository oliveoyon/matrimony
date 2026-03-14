<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Education;
use App\Models\Career;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MemberRegisterController extends Controller
{
    /**
     * Step 1: Basic Account Info
     */
    public function step1()
    {
        return view('register.step1');
    }

    public function saveStep1(Request $request)
    {
        $request->validate([
            'looking_for' => 'required|in:bride,groom',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'feature_id' => 'nullable|integer'
        ]);

        session(['step1' => $request->only(['looking_for', 'name', 'email', 'password', 'feature_id'])]);

        return redirect()->route('register.step2');
    }

    /**
     * Step 2: Basic Information
     */
    public function step2()
    {
        return view('register.step2');
    }

    public function saveStep2(Request $request)
    {
        $request->validate([
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'religion' => 'required|string',
            'marital_status' => 'required|string',
            'languages' => 'nullable|array',
            'languages.*' => 'string',
            'profession' => 'required|string',
            'financial_condition' => 'nullable|string',
            'smoking_habit' => 'nullable|string',
            'drinking_habit' => 'nullable|string',
            'present_address' => 'required|string',
            'present_city' => 'required|string',
            'present_state' => 'required|string',
            'present_country' => 'required|string',
            'present_zip' => 'nullable|string',
            'permanent_address' => 'required|string',
            'permanent_city' => 'required|string',
            'permanent_state' => 'required|string',
            'permanent_country' => 'required|string',
            'permanent_zip' => 'nullable|string',
        ]);

        session(['step2' => $request->all()]);

        return redirect()->route('register.step3');
    }

    /**
     * Step 3: Family, Education & Career
     */
    public function step3()
    {
        return view('register.step3');
    }

    public function saveStep3(Request $request)
    {
        $request->validate([
            // Family
            'father_name' => 'nullable|string',
            'father_profession' => 'nullable|string',
            'father_contact' => 'nullable|string',
            'mother_name' => 'nullable|string',
            'mother_profession' => 'nullable|string',
            'mother_contact' => 'nullable|string',
            'total_brother' => 'nullable|integer',
            'total_sister' => 'nullable|integer',

            // Education
            'education' => 'nullable|array',
            'education.*.institute' => 'nullable|string',
            'education.*.degree' => 'nullable|string',
            'education.*.field_of_study' => 'nullable|string',
            'education.*.registration_no' => 'nullable|string',
            'education.*.roll_no' => 'nullable|string',
            'education.*.starting_year' => 'nullable|integer',
            'education.*.ending_year' => 'nullable|integer',
            'education.*.result' => 'nullable|string',
            'education.*.out_of' => 'nullable|string',

            // Career
            'career' => 'nullable|array',
            'career.*.company' => 'nullable|string',
            'career.*.designation' => 'nullable|string',
            'career.*.starting_year' => 'nullable|integer',
            'career.*.ending_year' => 'nullable|integer',
        ]);

        session(['step3' => $request->all()]);

        return redirect()->route('register.step4');
    }

    /**
     * Step 4: Physical & Partner Expectations
     */
    public function step4()
    {
        return view('register.step4');
    }

    public function saveStep4(Request $request)
    {
        $request->validate([
            // Physical Attributes
            'complexion' => 'nullable|string',
            'height' => 'nullable|string',
            'weight' => 'nullable|string',
            'blood_group' => 'nullable|string',
            'eye_color' => 'nullable|string',
            'hair_color' => 'nullable|string',
            'disability' => 'nullable|string',

            // Partner Expectations
            'general_requirement' => 'nullable|string',
            'country' => 'nullable|string',
            'min_age' => 'nullable|integer',
            'max_age' => 'nullable|integer',
            'min_height' => 'nullable|string',
            'max_height' => 'nullable|string',
            'max_weight' => 'nullable|string',
            'marital_status' => 'nullable|string',
            'religion' => 'nullable|string',
            'complexion' => 'nullable|string',
            'smoking_habit' => 'nullable|string',
            'drinking_habit' => 'nullable|string',
            'min_degree' => 'nullable|string',
            'profession' => 'nullable|string',
            'languages' => 'nullable|string',
            'personality' => 'nullable|string',
            'financial_condition' => 'nullable|string',
            'family_position' => 'nullable|string',
        ]);

        session(['step4' => $request->all()]);

        // Save everything into DB
        DB::transaction(function() {
            $step1 = session('step1');
            $step2 = session('step2');
            $step3 = session('step3');
            $step4 = session('step4');

            // Create user
            $user = User::create([
                'name' => $step1['name'],
                'email' => $step1['email'],
                'password' => Hash::make($step1['password']),
                'looking_for' => $step1['looking_for'],
                'feature_id' => $step1['feature_id'] ?? null,
                'date_of_birth' => $step2['date_of_birth'],
                'gender' => $step2['gender'],
                'religion' => $step2['religion'],
                'marital_status' => $step2['marital_status'],
                'languages' => isset($step2['languages']) ? implode(',', $step2['languages']) : null,
                'profession' => $step2['profession'],
                'financial_condition' => $step2['financial_condition'] ?? null,
                'smoking_habit' => $step2['smoking_habit'] ?? null,
                'drinking_habit' => $step2['drinking_habit'] ?? null,
                'present_address' => $step2['present_address'],
                'present_city' => $step2['present_city'],
                'present_state' => $step2['present_state'],
                'present_country' => $step2['present_country'],
                'present_zip' => $step2['present_zip'] ?? null,
                'permanent_address' => $step2['permanent_address'],
                'permanent_city' => $step2['permanent_city'],
                'permanent_state' => $step2['permanent_state'],
                'permanent_country' => $step2['permanent_country'],
                'permanent_zip' => $step2['permanent_zip'] ?? null,
                'father_name' => $step3['father_name'] ?? null,
                'father_profession' => $step3['father_profession'] ?? null,
                'father_contact' => $step3['father_contact'] ?? null,
                'mother_name' => $step3['mother_name'] ?? null,
                'mother_profession' => $step3['mother_profession'] ?? null,
                'mother_contact' => $step3['mother_contact'] ?? null,
                'total_brother' => $step3['total_brother'] ?? null,
                'total_sister' => $step3['total_sister'] ?? null,
                'complexion' => $step4['complexion'] ?? null,
                'height' => $step4['height'] ?? null,
                'weight' => $step4['weight'] ?? null,
                'blood_group' => $step4['blood_group'] ?? null,
                'eye_color' => $step4['eye_color'] ?? null,
                'hair_color' => $step4['hair_color'] ?? null,
                'disability' => $step4['disability'] ?? null,
                'general_requirement' => $step4['general_requirement'] ?? null,
                'expect_country' => $step4['country'] ?? null,
                'expect_min_age' => $step4['min_age'] ?? null,
                'expect_max_age' => $step4['max_age'] ?? null,
                'expect_min_height' => $step4['min_height'] ?? null,
                'expect_max_height' => $step4['max_height'] ?? null,
                'expect_max_weight' => $step4['max_weight'] ?? null,
                'expect_marital_status' => $step4['marital_status'] ?? null,
                'expect_religion' => $step4['religion'] ?? null,
                'expect_complexion' => $step4['complexion'] ?? null,
                'expect_smoking' => $step4['smoking_habit'] ?? null,
                'expect_drinking' => $step4['drinking_habit'] ?? null,
                'expect_min_degree' => $step4['min_degree'] ?? null,
                'expect_profession' => $step4['profession'] ?? null,
                'expect_languages' => $step4['languages'] ?? null,
                'expect_personality' => $step4['personality'] ?? null,
                'expect_financial_condition' => $step4['financial_condition'] ?? null,
                'expect_family_position' => $step4['family_position'] ?? null,
            ]);

            // Save Education
            if(isset($step3['education'])){
                foreach($step3['education'] as $edu){
                    if(!empty(array_filter($edu))){
                        $user->educations()->create($edu);
                    }
                }
            }

            // Save Career
            if(isset($step3['career'])){
                foreach($step3['career'] as $career){
                    if(!empty(array_filter($career))){
                        $user->careers()->create($career);
                    }
                }
            }

            // Clear session
            session()->forget(['step1','step2','step3','step4']);
        });

        return redirect()->route('register.success');
    }

    /**
     * Registration Success Page
     */
    public function success()
    {
        return view('register.success');
    }
}