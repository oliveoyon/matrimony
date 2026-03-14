<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\CareerHistory;
use App\Models\EducationHistory;
use App\Models\FamilyInformation;
use App\Models\MemberProfile;
use App\Models\PartnerExpectation;
use App\Models\PhysicalAttribute;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MemberProfileSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $femalePhotos = [
            'Sonali/pf1.jpeg',
            'Sonali/pf2.jpeg',
            'Sonali/pf3.jpeg',
            'Sonali/pf4.jpeg',
            'Sonali/pf5.jpeg',
            'Sonali/pf6.jpeg',
            'Sonali/pf7.jpeg',
        ];

        $malePhotos = [
            'Sonali/pm1.jpeg',
            'Sonali/pm2.jpeg',
            'Sonali/pm3.jpeg',
            'Sonali/pm4.jpeg',
            'Sonali/pm5.jpeg',
            'Sonali/pm6.jpeg',
            'Sonali/pm7.jpeg',
            'Sonali/pm8.jpeg',
        ];

        $femaleNames = ['Nusrat', 'Tania', 'Maliha', 'Sadia', 'Farzana', 'Ayesha', 'Sumaiya'];
        $maleNames = ['Rahim', 'Tanvir', 'Hasan', 'Imran', 'Fahim', 'Jahid', 'Sabbir', 'Naeem'];
        $cities = ['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna'];
        $states = ['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna'];
        $professions = ['doctor', 'engineer', 'teacher', 'business', 'private_job', 'govt_job'];
        $bloodGroups = ['A+', 'B+', 'O+', 'AB+'];
        $degrees = ['bachelor', 'masters', 'mba', 'mbbs'];

        foreach ($femalePhotos as $index => $photo) {
            $this->seedMember([
                'name' => $femaleNames[$index] . ' Akter',
                'email' => 'seed.female' . ($index + 1) . '@example.com',
                'phone' => '01710000' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'looking_for' => 'groom',
                'gender' => 'female',
                'photo' => $photo,
                'city' => $cities[$index % count($cities)],
                'state' => $states[$index % count($states)],
                'profession' => $professions[$index % count($professions)],
                'degree' => $degrees[$index % count($degrees)],
                'blood_group' => $bloodGroups[$index % count($bloodGroups)],
                'birth_year' => 1998 - $index,
            ]);
        }

        foreach ($malePhotos as $index => $photo) {
            $this->seedMember([
                'name' => $maleNames[$index] . ' Hossain',
                'email' => 'seed.male' . ($index + 1) . '@example.com',
                'phone' => '01820000' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'looking_for' => 'bride',
                'gender' => 'male',
                'photo' => $photo,
                'city' => $cities[$index % count($cities)],
                'state' => $states[$index % count($states)],
                'profession' => $professions[($index + 2) % count($professions)],
                'degree' => $degrees[($index + 1) % count($degrees)],
                'blood_group' => $bloodGroups[($index + 1) % count($bloodGroups)],
                'birth_year' => 1995 - $index,
            ]);
        }
    }

    private function seedMember(array $data): void
    {
        $user = User::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'phone' => $data['phone'],
                'password' => Hash::make('password123'),
                'looking_for' => $data['looking_for'],
                'feature_id' => null,
                'role' => 'member',
                'status' => true,
                'email_verified_at' => now(),
            ]
        );

        MemberProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'date_of_birth' => $data['birth_year'] . '-01-15',
                'gender' => $data['gender'],
                'religion' => 'islam',
                'marital_status' => 'unmarried',
                'languages' => ['bengali', 'english'],
                'profession' => $data['profession'],
                'financial_condition' => 'middle',
                'smoking_habit' => 'non_smoker',
                'drinking_habit' => 'non_drinker',
                'about_me' => 'Seeded member profile for homepage and listing demonstration.',
                'photo' => $data['photo'],
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $user->id, 'type' => 'present'],
            [
                'address' => 'House 12, Road 4',
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => 'Bangladesh',
                'zip_code' => '1207',
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $user->id, 'type' => 'permanent'],
            [
                'address' => 'Village Home',
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => 'Bangladesh',
                'zip_code' => '1207',
            ]
        );

        FamilyInformation::updateOrCreate(
            ['user_id' => $user->id],
            [
                'father_name' => 'Abdul Karim',
                'father_profession' => 'Business',
                'father_contact' => '01911000111',
                'mother_name' => 'Rokeya Begum',
                'mother_profession' => 'Homemaker',
                'mother_contact' => '01911000112',
                'total_brother' => 1,
                'total_sister' => 1,
            ]
        );

        EducationHistory::where('user_id', $user->id)->delete();
        EducationHistory::create([
            'user_id' => $user->id,
            'institute' => 'University of Dhaka',
            'degree' => $data['degree'],
            'field_of_study' => 'General Studies',
            'registration_no' => 'REG-' . $user->id,
            'roll_no' => 'ROLL-' . $user->id,
            'starting_year' => 2014,
            'ending_year' => 2018,
            'result' => '3.80',
            'out_of' => '4.00',
        ]);

        CareerHistory::where('user_id', $user->id)->delete();
        CareerHistory::create([
            'user_id' => $user->id,
            'company' => 'Sample Organization',
            'designation' => ucfirst(str_replace('_', ' ', $data['profession'])),
            'starting_year' => 2019,
            'ending_year' => null,
        ]);

        PhysicalAttribute::updateOrCreate(
            ['user_id' => $user->id],
            [
                'complexion' => 'fair',
                'height' => $data['gender'] === 'female' ? '5_0_5_3' : '5_8_6_0',
                'weight' => $data['gender'] === 'female' ? '54 kg' : '68 kg',
                'blood_group' => $data['blood_group'],
                'eye_color' => 'black',
                'hair_color' => 'black',
                'disability' => 'none',
            ]
        );

        PartnerExpectation::updateOrCreate(
            ['user_id' => $user->id],
            [
                'general_requirement' => 'Looking for a respectful and family-oriented life partner.',
                'country' => 'BD',
                'min_age' => $data['gender'] === 'female' ? 27 : 22,
                'max_age' => $data['gender'] === 'female' ? 35 : 30,
                'min_height' => '5_0_5_3',
                'max_height' => 'above_6ft',
                'max_weight' => '75 kg',
                'marital_status' => 'unmarried',
                'religion' => 'islam',
                'complexion' => 'medium',
                'smoking_habit' => 'non_smoker',
                'drinking_habit' => 'non_drinker',
                'min_degree' => 'bachelor',
                'profession' => 'private_job',
                'languages' => ['bengali', 'english'],
                'personality' => 'Calm and mature',
                'financial_condition' => 'middle',
                'family_position' => 'middle',
            ]
        );
    }
}

