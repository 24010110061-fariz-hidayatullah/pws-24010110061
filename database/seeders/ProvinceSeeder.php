<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $provinces = [
            [
                'code' => 'NTB',
                'name' => 'Nusa Tenggara Barat',
            ],
            [
                'code' => 'NTT',
                'name' => 'Nusa Tenggara Timur',
            ],
            [
                'code' => 'KALTARA',
                'name' => 'Kalimantan Utara',
            ],
        ];

        foreach ($provinces as $data) {
            $province = Province::withTrashed()
                ->firstOrNew(['code' => $data['code']]);

            $province->name = $data['name'];
            $province->save();

            if ($province->trashed()) {
                $province->restore();
            }
        }
    }
}