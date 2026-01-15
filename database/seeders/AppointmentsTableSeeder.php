<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AppointmentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        for ($i = 0; $i < 20; $i++) {
            DB::table('appointments')->insert([
                'user_id'      => $faker->numberBetween(1, 20),
                'doctor_id'    => $faker->numberBetween(1, 20),
                'slot_id'    => $faker->numberBetween(1, 20),
                'schedule_slot' => $faker->time('H:i') . ' - ' . $faker->time('H:i', '+1 hour'),
                'name'         => $faker->name,
                'age'          => $faker->numberBetween(18, 80),
                'gender'       => $faker->randomElement(['male', 'female']),
                'email'        => $faker->unique()->safeEmail,
                'phone'        => $faker->phoneNumber,
                'date' => $faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
                'time'         => $faker->time('H:i'),
                'attend_type'  => $faker->randomElement(['inperson', 'virtual']),
                'visit_reason' => $faker->sentence(10),
                'status'       => $faker->randomElement(['pending', 'approved', 'canceled', 'completed']),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
        }
    }
}
