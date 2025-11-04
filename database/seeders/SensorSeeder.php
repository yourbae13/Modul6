<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
class SensorSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');
        $tipeList = ['TMP2346', 'TMP3542', 'TMP2233', 'TMP2235'];

        for ($i =0; $i < 100; $i++) {
            DB::table('sensors')->insert([
                'Tipe'=> $faker->randomElement($tipeList),
                'Deskripsi'=> $faker->sentence(),
                'Latitude'=> $faker->latitude(-90, 90),
                'Longitude'=> $faker->longitude(-180, 90),
                'Alamat'=>$faker->address(),
                'Nilai'=>$faker->numberBetween(30, 100),
                'Tanggal'=> $faker->date(),
                'Jam'=> $faker->time(),
                'is_alarm'=> $faker->boolean(20),
            ]);
        }
    }
}
