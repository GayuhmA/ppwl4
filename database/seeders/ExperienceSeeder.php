<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Asisten Praktikum Pemrograman Web',
                'organization' => 'Laboratorium Informatika',
                'period' => '2025 - Sekarang',
                'description' => 'Membimbing mahasiswa dalam praktikum Laravel, routing, database, dan testing.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Web Developer Intern',
                'organization' => 'Studio Digital Nusantara',
                'period' => '2024',
                'description' => 'Mengembangkan sistem manajemen konten dan integrasi REST API.',
                'sort_order' => 2,
            ],
        ];

        foreach ($items as $item) {
            Experience::firstOrCreate(
                ['title' => $item['title'], 'organization' => $item['organization']],
                $item
            );
        }
    }
}

