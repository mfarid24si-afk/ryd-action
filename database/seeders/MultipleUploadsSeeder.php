<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class MultipleUploadsSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Ambil semua pelanggan
        $pelanggans = DB::table('pelanggan')->pluck('pelanggan_id');

        // Nama file dummy
        $files = ['profile-picture-1','profile-picture-2','profile-picture-3','profile-picture-4','profile-picture-5'];

        foreach ($pelanggans as $pelangganId) {
            // Setiap pelanggan punya 1-3 foto
            $numFiles = rand(1,3);
            for ($i=0; $i<$numFiles; $i++) {
   DB::table('multipleuploads')->insert([
    'filename'      => $faker->randomElement($files),
    'original_name' => $faker->randomElement($files),
    'file_path'     => 'uploads/'.$faker->randomElement($files), // tambahkan ini
    'ref_table'     => 'pelanggan',
    'ref_id'        => $pelangganId,
    'created_at'    => now(),
    'updated_at'    => now(),
]);

            }
        }
    }
}
