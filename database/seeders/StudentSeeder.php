<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
class StudentSeeder extends Seeder
{
    public function run()
    {
       $faker = Faker::create('id_ID');

       for ($i = 0; $i < 20; $i++) {
        DB::table('students')->insert([
            'nama' => $faker->name,
            'email' => $faker->unique()->safeEmail,
            'jurusan' => $faker->randomElement(['Adbis', 'SIKC', 'Tektel']),
            'umur' => $faker->numberBetween(18,25),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
       }
    }
}
