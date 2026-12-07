<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'KALTARA')->firstOrFail();

        $cities = [
            [
                'code' => '65.01',
                'name' => 'Kabupaten Bulungan',
            ],
            [
                'code' => '65.02',
                'name' => 'Kabupaten Malinau',
            ],
            [
                'code' => '65.03',
                'name' => 'Kabupaten Nunukan',
            ],
            [
                'code' => '65.04',
                'name' => 'Kabupaten Tana Tidung',
            ],
            [
                'code' => '65.71',
                'name' => 'Kota Tarakan',
            ],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'province_id' => $province->id,
                    'name' => $city['name'],
                ]
            );
        }
    }
}