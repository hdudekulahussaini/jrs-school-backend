<?php

namespace Database\Seeders;

use App\Models\NccTrainingHighlight;
use Illuminate\Database\Seeder;

class NccTrainingHighlightSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'title' => 'Drill & Parade Training',
                'icon' => 'bi bi-bullseye',
                'image_path' => null,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Physical Endurance',
                'icon' => 'bi bi-activity',
                'image_path' => null,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Obstacle Training',
                'icon' => 'fa-solid fa-mountain',
                'image_path' => null,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Teamwork & Discipline',
                'icon' => 'bi bi-people',
                'image_path' => null,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Leadership Activities',
                'icon' => 'bi bi-award',
                'image_path' => null,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Social Service & Community Work',
                'icon' => 'fa-solid fa-leaf',
                'image_path' => null,
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            NccTrainingHighlight::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
