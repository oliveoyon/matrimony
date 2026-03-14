<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MemberProfile;
use App\Models\Address;
use App\Models\FamilyInformation;
use App\Models\EducationHistory;
use App\Models\CareerHistory;
use App\Models\PhysicalAttribute;
use App\Models\PartnerExpectation;
use App\Models\MembershipPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Feature;
use Illuminate\Validation\Rule;


class RegisterController extends Controller
{
    // ------------------------------
    // Step 1: Account Info
    // ------------------------------
    
public function step1()
{
    $oldData = session('register_step1', []);
    $features = Feature::all(); // fetch all features from DB
    return view('register.step1', compact('oldData', 'features'));
}

    public function saveStep1(Request $request)
    {
        $request->validate([
            'looking_for' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|string|min:6',
            'feature_id' => 'nullable|exists:features,id',
            'payment_method' => [Rule::requiredIf($request->filled('feature_id')), 'nullable', 'string', 'max:30'],
            'payment_number' => [Rule::requiredIf($request->filled('feature_id')), 'nullable', 'string', 'max:30'],
            'transaction_id' => [Rule::requiredIf($request->filled('feature_id')), 'nullable', 'string', 'max:120', 'unique:membership_payments,transaction_id'],
            'amount' => [Rule::requiredIf($request->filled('feature_id')), 'nullable', 'numeric', 'min:0'],
        ]);

        if ($request->filled('feature_id')) {
            $selectedFeature = Feature::findOrFail((int) $request->feature_id);
            if ((float) $request->amount < (float) $selectedFeature->price) {
                return back()->withErrors([
                    'amount' => 'Entered amount cannot be less than selected plan price.',
                ])->withInput();
            }
        }

        session(['register_step1' => $request->only(
            'looking_for',
            'name',
            'email',
            'phone',
            'password',
            'feature_id',
            'payment_method',
            'payment_number',
            'transaction_id',
            'amount'
        )]);

        return redirect()->route('register.step2');
    }

    // ------------------------------
    // Step 2: Basic Info
    // ------------------------------
    public function step2()
    {
        $oldData = session('register_step2', []);
        return view('register.step2', compact('oldData'));
    }

    public function saveStep2(Request $request)
    {
        $request->validate([
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'religion' => 'required|string',
            'marital_status' => 'required|string',
            'languages' => 'nullable|array',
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

        session(['register_step2' => $request->all()]);

        return redirect()->route('register.step3');
    }

    // ------------------------------
    // Step 3: Family, Education & Career
    // ------------------------------
    public function step3()
    {
        $oldData = session('register_step3', []);
        return view('register.step3', compact('oldData'));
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
            // Education & Career are optional
        ]);

        session(['register_step3' => $request->all()]);

        return redirect()->route('register.step4');
    }

    // ------------------------------
    // Step 4: Physical Attributes & Partner Expectation
    // ------------------------------
    public function step4()
    {
        $oldData = session('register_step4', []);
        return view('register.step4', compact('oldData'));
    }

    public function saveStep4(Request $request)
    {
        $request->validate([
            // Physical
            'complexion' => 'nullable|string',
            'height' => 'nullable|string',
            'weight' => 'nullable|string',
            'blood_group' => 'nullable|string',
            'eye_color' => 'nullable|string',
            'hair_color' => 'nullable|string',
            'disability' => 'nullable|string',
            // Partner
            'general_requirement' => 'nullable|string',
            'country' => 'nullable|string',
            'min_age' => 'nullable|integer',
            'max_age' => 'nullable|integer',
            'min_height' => 'nullable|string',
            'max_height' => 'nullable|string',
            'max_weight' => 'nullable|string',
            'marital_status' => 'nullable|string',
            'religion' => 'nullable|string',
            'smoking_habit' => 'nullable|string',
            'drinking_habit' => 'nullable|string',
            'min_degree' => 'nullable|string',
            'profession' => 'nullable|string',
            'languages' => 'nullable|string',
            'personality' => 'nullable|string',
            'financial_condition' => 'nullable|string',
            'family_position' => 'nullable|string',
        ]);

        session(['register_step4' => $request->all()]);

        // Save all steps to DB
        DB::transaction(function () {
            $step1 = session('register_step1', []);
            $step2 = session('register_step2', []);
            $step3 = session('register_step3', []);
            $step4 = session('register_step4', []);

            $user = User::create([
                'name' => $step1['name'],
                'email' => $step1['email'],
                'phone' => $step1['phone'],
                'password' => Hash::make($step1['password']),
                'looking_for' => $step1['looking_for'],
                'feature_id' => null,
            ]);

            if (!empty($step1['feature_id']) && !empty($step1['transaction_id'])) {
                MembershipPayment::create([
                    'user_id' => $user->id,
                    'feature_id' => $step1['feature_id'],
                    'payment_method' => $step1['payment_method'],
                    'payment_number' => $step1['payment_number'],
                    'transaction_id' => $step1['transaction_id'],
                    'amount' => $step1['amount'],
                    'status' => 'pending',
                    'source' => 'register',
                ]);
            }

            // Member Profile
            MemberProfile::create([
                'user_id' => $user->id,
                'date_of_birth' => $step2['date_of_birth'] ?? null,
                'gender' => $step2['gender'] ?? null,
                'religion' => $step2['religion'] ?? null,
                'marital_status' => $step2['marital_status'] ?? null,
                'languages' => $step2['languages'] ?? [],
                'profession' => $step2['profession'] ?? null,
                'financial_condition' => $step2['financial_condition'] ?? null,
                'smoking_habit' => $step2['smoking_habit'] ?? null,
                'drinking_habit' => $step2['drinking_habit'] ?? null,
            ]);

            // Addresses
            Address::create([
                'user_id' => $user->id,
                'type' => 'present',
                'address' => $step2['present_address'] ?? null,
                'city' => $step2['present_city'] ?? null,
                'state' => $step2['present_state'] ?? null,
                'country' => $step2['present_country'] ?? null,
                'zip_code' => $step2['present_zip'] ?? null,
            ]);
            Address::create([
                'user_id' => $user->id,
                'type' => 'permanent',
                'address' => $step2['permanent_address'] ?? null,
                'city' => $step2['permanent_city'] ?? null,
                'state' => $step2['permanent_state'] ?? null,
                'country' => $step2['permanent_country'] ?? null,
                'zip_code' => $step2['permanent_zip'] ?? null,
            ]);

            // Family Info
            FamilyInformation::create([
                'user_id' => $user->id,
                'father_name' => $step3['father_name'] ?? null,
                'father_profession' => $step3['father_profession'] ?? null,
                'father_contact' => $step3['father_contact'] ?? null,
                'mother_name' => $step3['mother_name'] ?? null,
                'mother_profession' => $step3['mother_profession'] ?? null,
                'mother_contact' => $step3['mother_contact'] ?? null,
                'total_brother' => $step3['total_brother'] ?? null,
                'total_sister' => $step3['total_sister'] ?? null,
            ]);

            // Education History
            if (!empty($step3['education'])) {
                foreach ($step3['education'] as $edu) {
                    EducationHistory::create(array_merge(['user_id' => $user->id], $edu));
                }
            }

            // Career History
            if (!empty($step3['career'])) {
                foreach ($step3['career'] as $career) {
                    CareerHistory::create(array_merge(['user_id' => $user->id], $career));
                }
            }

            // Physical Attribute
            PhysicalAttribute::create(array_merge(['user_id' => $user->id], $step4));

            // Partner Expectation
            PartnerExpectation::create(array_merge(['user_id' => $user->id], $step4));
        });

        // Clear sessions
        session()->forget([
            'register_step1', 'register_step2', 'register_step3', 'register_step4'
        ]);

        return redirect()->route('login')->with('success', 'Registration completed successfully!');
    }
}
