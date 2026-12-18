<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectTableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $project = Project::updateOrCreate(
                ['title' => 'Project Judul Ke-'.$i],
                [
                    'description' => 'Deskripsi untuk project judul ke-'.$i.'. Contoh project portfolio untuk demonstrasi fitur katalog.',
                    'short_description' => 'Contoh project portfolio nomor '.$i,
                    'slug' => Str::slug('Project Judul Ke-'.$i),
                    'status' => 'published',
                    'project_date' => now()->subDays($i)->toDateString(),
                    'category_id' => Category::where('slug', ['web', 'mobile', 'ui-ux'][($i - 1) % 3])->value('id'),
                    'is_featured' => $i <= 3,
                ]
            );

            $technologyIds = Technology::whereIn('slug', ['laravel', 'php', 'mysql'])
                ->pluck('id');
            $project->technologies()->sync($technologyIds);
        }
    }
}
