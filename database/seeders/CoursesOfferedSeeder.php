<?php

namespace Database\Seeders;

use App\Models\CoursesOfferedItem;
use App\Models\CoursesOfferedSetting;
use Illuminate\Database\Seeder;

class CoursesOfferedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CoursesOfferedSetting::firstOrCreate(
            ['id' => 1],
            [
                'title' => 'Courses Offered',
                'subtitle' => 'Every child explores, questions, creates and grows at their own pace.',
                'badge_title' => 'IIT / JEE & NEET',
                'badge_subtitle' => 'Foundation Programme',
                'badge_icon' => 'bi bi-award',
                'classes_heading' => 'CLASSES',
                'classes_badge' => 'NURSERY – GRADE 12',
                'classes_icon' => 'bi bi-book',
                'streams_heading' => 'INTERMEDIATE STREAMS',
                'streams_badge' => 'CLASSES 11–12',
                'streams_icon' => 'bi bi-mortarboard',
                'is_active' => true,
            ]
        );

        $classes = [
            [
                'type' => CoursesOfferedItem::TYPE_CLASS,
                'code' => '01',
                'title' => 'Pre-Primary',
                'subtitle' => 'Nursery, PP1, PP2',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_CLASS,
                'code' => '02',
                'title' => 'Primary',
                'subtitle' => 'Classes 1-5',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_CLASS,
                'code' => '03',
                'title' => 'Middle',
                'subtitle' => 'Classes 6-8',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_CLASS,
                'code' => '04',
                'title' => 'Secondary',
                'subtitle' => 'Classes 9-10',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_CLASS,
                'code' => '05',
                'title' => 'Intermediate',
                'subtitle' => 'Classes 11-12',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        $streams = [
            [
                'type' => CoursesOfferedItem::TYPE_STREAM,
                'code' => 'MPC',
                'title' => 'Mathematics, Physics, Chemistry',
                'subtitle' => 'Engineering & Pure Sciences',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_STREAM,
                'code' => 'BiPC',
                'title' => 'Biology, Physics, Chemistry',
                'subtitle' => 'Medical & Life Sciences',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_STREAM,
                'code' => 'MBiPC',
                'title' => 'Mathematics, Biology, Physics, Chemistry',
                'subtitle' => 'Dual STEM Foundation',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_STREAM,
                'code' => 'CEC',
                'title' => 'Commerce, Economics, Civics',
                'subtitle' => 'Business & Public Policy',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'type' => CoursesOfferedItem::TYPE_STREAM,
                'code' => 'MEC',
                'title' => 'Mathematics, Economics, Commerce',
                'subtitle' => 'Finance & Quantitative Studies',
                'sort_order' => 5,
                'is_active' => true,
            ],
        ];

        foreach (array_merge($classes, $streams) as $item) {
            CoursesOfferedItem::firstOrCreate(
                [
                    'type' => $item['type'],
                    'code' => $item['code'],
                ],
                $item
            );
        }
    }
}
