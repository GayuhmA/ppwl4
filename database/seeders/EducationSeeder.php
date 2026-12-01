<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'institution' => 'Universitas Teknologi Indonesia',
                'degree' => 'S1 Teknik Informatika',
                'period' => '2023 - Sekarang',
                'description' => 'Fokus pada rekayasa perangkat lunak dan pengembangan aplikasi web.',
                'sort_order' => 1,
            ],
            [
                'institution' => 'SMA Negeri 1',
                'degree' => 'IPA',
                'period' => '2020 - 2023',
                'description' => 'Aktif pada ekstrakurikuler komputer dan olimpiade informatika.',
                'sort_order' => 2,
            ],
        ];

        foreach ($items as $item) {
            Education::firstOrCreate(
                ['institution' => $item['institution'], 'degree' => $item['degree']],
                $item
            );
        }
    }
}

