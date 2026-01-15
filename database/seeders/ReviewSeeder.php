<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Fetch some IDs from existing tables if available
        $appointmentIds = DB::table('appointments')->pluck('id')->toArray();
        $doctorIds      = DB::table('users')->where('role', 'doctor')->pluck('id')->toArray();
        $userIds        = DB::table('users')->where('role', 'patient')->pluck('id')->toArray();

        for ($i = 1; $i <= 50; $i++) {
            DB::table('reviews')->insert([
                'appointment_id' => $faker->randomElement($appointmentIds ?? [null]),
                'doctor_id'      => $faker->randomElement($doctorIds ?? [null]),
                'user_id'        => $faker->randomElement($userIds ?? [null]),
                'rating'         => $faker->numberBetween(1, 5),
                'comment'        => $faker->boolean(80) ? $faker->paragraph() : null,
                'file'           => $faker->boolean(20) ? 'uploads/reviews/' . Str::random(10) . '.jpg' : null,
                'is_anonymous'   => $faker->boolean(10) ? 1 : 0,
                'status'         => $faker->randomElement([0, 1]),
                'created_at'     => now()->subDays(rand(0, 60)),
                'updated_at'     => now(),
            ]);
        }
    }
}
