<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'NTB')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '52.71', 'name' => 'Kota Mataram']);
        City::create(['province_id' => $province->id, 'code' => '52.72', 'name' => 'Kota Bima']);
        City::create(['province_id' => $province->id, 'code' => '52.01', 'name' => 'Kabupaten Lombok Barat']);
        City::create(['province_id' => $province->id, 'code' => '52.02', 'name' => 'Kabupaten Lombok Tengah']);
    }
}
