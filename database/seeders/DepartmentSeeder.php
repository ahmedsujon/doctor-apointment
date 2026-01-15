<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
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

        foreach ($departments as $dept) {
            DB::table('departments')->insert([
                'user_id'     => $faker->numberBetween(1, 20),
                'name'        => $dept,
                'description' => $dept . ' department description.',
                'icon'        => 'uploads/icons/' . Str::slug($dept) . '.svg',
                'status'      => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }
}
