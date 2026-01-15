<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $designations = [
            'Chief Medical Officer',
            'Consultant Physician',
            'Resident Doctor',
            'Surgeon',
            'Pediatrician',
            'Gynecologist',
            'Dermatologist',
            'Psychiatrist',
            'Radiologist',
            'Anesthesiologist',
            'Dentist',
            'Nurse',
            'Pharmacist',
            'Medical Technologist',
            'Administrative Officer',
        ];

        $designation_icons = [
            'General Physician',
            'Pediatrics',
            'Gynaecology',
            'Neurology',
            'Dermatology',
            'Internal Medicine',
            'Psychiatry',
            'Nephrology',
            'Orthopedics',
            'Gastroenterology',
            'Cardiology',
            'General Surgery',
            'Dentistry',
            'Ophthalmology',
            'Pulmonology',
        ];

        $faker = Faker::create();

        foreach ($designations as $index => $designation) {
            DB::table('designations')->insert([
                'user_id'     => $faker->numberBetween(1, 20),
                'designation_name'        => $designation,
                'designation_description' => $designation . ' designation description.',
                'designation_icon'        => 'uploads/icons/' . Str::slug($designation_icons[$index]) . '.svg',
                'designation_status'      => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
