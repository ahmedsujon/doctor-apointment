<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class UserTableSeeder extends Seeder
{

    public function run(): void
    {
        $faker = Faker::create();

        $emails = ["user@example.com", "doctor@example.com"];
        foreach ($emails as $key => $email) {
            $getUser = User::where('email', $email)->first();
            if (!$getUser) {
                $user = new User();
                if ($key == 0) {
                    $user->full_name = 'Patient';
                    $user->role = 'patient';
                } else {
                    $user->full_name = 'Dr User';
                    $user->role = 'doctor';
                }
                $user->email = $email;
                $user->phone = $key == 0 ? '1234567890' : '0987654321';
                $user->password = Hash::make('12345678');
                $user->email_verified_at = now();
                $user->save();
            }
        }

        for ($i = 1; $i <= 20; $i++) {
            $role = $faker->randomElement(['patient', 'doctor']);

            DB::table('users')->insert([
                'clinic_id'         => 1,
                'full_name'         => $faker->name(),
                'email'             => $faker->unique()->safeEmail(),
                'avatar'            => 'custom-assets/images/place-holder.png',
                'cover'             => $faker->imageUrl(1200, 400, 'nature', true, 'Cover'),
                'role'              => $role,
                'specialization'    => $role === 'doctor' ? $faker->randomElement([
                    'Cardiology',
                    'Dermatology',
                    'Neurology',
                    'Orthopedics',
                    'Pediatrics',
                    'Psychiatry',
                    'Radiology',
                    'Surgery',
                    'Urology',
                    'Oncology'
                ]) : null,
                'designation_id'   => $role === 'doctor' ? $faker->numberBetween(1, 10) : null,
                 'department_id'    => $role === 'doctor' ? $faker->numberBetween(1, 10) : null,
                'blood_group'       => $faker->randomElement(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']),
                'date_of_birth'     => $faker->date('Y-m-d', '-20 years'),
                'phone'             => $faker->phoneNumber(),
                'password'          => Hash::make('password'), // default password
                'address'           => $faker->address(),
                'gender'            => $faker->randomElement(['male', 'female', 'other']),

                'bio'               => $faker->sentence(12),
                'services_offered'  => $role === 'doctor' ? implode(', ', $faker->words(5)) : null,
                'expertise'         => $role === 'doctor' ? $faker->sentence(8) : null,
                'education'         => $role === 'doctor' ? $faker->randomElement([
                    'MBBS',
                    'MD',
                    'DO',
                    'PhD in Medicine',
                    'MS Surgery'
                ]) : null,
                'insurance_accepted' => $role === 'doctor' ? implode(', ', $faker->words(3)) : null,

                'status'            => 1,
                'email_verified_at' => $faker->optional()->dateTimeBetween('-1 years', 'now'),
                'remember_token'    => Str::random(10),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        }
    }
}
