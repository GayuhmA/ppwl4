<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Category;
use App\Models\Technology;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RandomProjectTableSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Factory::create('id_ID');
        // Seed tetap membuat judul acak yang sama saat seeder dijalankan ulang.
        $faker->seed(8);

        for ($i = 1; $i <= 25; $i++) {
            $title = 'Project '.$faker->unique()->sentence(3);
            $project = Project::updateOrCreate(
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'short_description' => $faker->sentence(),
                    'description' => $faker->paragraph(),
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
