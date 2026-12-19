<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Category;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RandomProjectTableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            $title = 'Project Demo Ke-'.$i;
            $project = Project::updateOrCreate(
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'short_description' => 'Contoh project portfolio nomor '.$i,
                    'description' => 'Deskripsi demonstrasi untuk project portfolio nomor '.$i.'. Data ini digunakan untuk menampilkan daftar, filter, dan pagination.',
                    'status' => 'published',
                    'project_date' => now()->subDays($i + 10)->toDateString(),
                    'category_id' => Category::where('slug', ['web', 'mobile', 'ui-ux'][($i - 1) % 3])->value('id'),
                    'is_featured' => $i <= 3,
                ]
            );

            $project->technologies()->sync(Technology::whereIn('slug', ['laravel', 'javascript'])
                ->pluck('id'));
        }
    }
}
