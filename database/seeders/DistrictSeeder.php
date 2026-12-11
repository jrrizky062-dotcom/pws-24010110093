<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $mataram = City::where('code', '52.71')->firstOrFail();
        District::create(['city_id' => $mataram->id, 'code' => '52.71.01', 'name' => 'Ampenan']);
        District::create(['city_id' => $mataram->id, 'code' => '52.71.02', 'name' => 'Sekarbela']);

        $bima = City::where('code', '52.72')->firstOrFail();
        District::create(['city_id' => $bima->id, 'code' => '52.72.01', 'name' => 'Rasanae Barat']);
        District::create(['city_id' => $bima->id, 'code' => '52.72.02', 'name' => 'Rasanae Timur']);

        $lobar = City::where('code', '52.01')->firstOrFail();
        District::create(['city_id' => $lobar->id, 'code' => '52.01.03', 'name' => 'Gerung']);
        District::create(['city_id' => $lobar->id, 'code' => '52.01.07', 'name' => 'Narmada']);

        $loteng = City::where('code', '52.02')->firstOrFail();
        District::create(['city_id' => $loteng->id, 'code' => '52.02.01', 'name' => 'Praya Barat']);
        District::create(['city_id' => $loteng->id, 'code' => '52.02.03', 'name' => 'Pujut']);
    }
}