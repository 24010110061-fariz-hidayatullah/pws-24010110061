<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '65.01' => [
                ['code' => '65.01.01', 'name' => 'Tanjung Selor'],
                ['code' => '65.01.02', 'name' => 'Tanjung Palas'],
            ],
            '65.02' => [
                ['code' => '65.02.01', 'name' => 'Malinau Kota'],
                ['code' => '65.02.02', 'name' => 'Malinau Utara'],
            ],
            '65.03' => [
                ['code' => '65.03.01', 'name' => 'Nunukan'],
                ['code' => '65.03.02', 'name' => 'Sebatik'],
            ],
            '65.04' => [
                ['code' => '65.04.01', 'name' => 'Sesayap'],
                ['code' => '65.04.02', 'name' => 'Sesayap Hilir'],
            ],
            '65.71' => [
                ['code' => '65.71.01', 'name' => 'Tarakan Barat'],
                ['code' => '65.71.02', 'name' => 'Tarakan Tengah'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $item) {
                District::updateOrCreate(
                    ['code' => $item['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $item['name'],
                    ]
                );
            }
        }
    }
}
