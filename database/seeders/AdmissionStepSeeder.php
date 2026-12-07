<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AdmissionStep;

class AdmissionStepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $steps = [
            [
                'step_number' => 1,
                'title'       => 'Meet The Admission Officer',
                'description' => 'Visit the school campus and meet our admission officer for guidance.',
                'image_path'  => null,
            ],
            [
                'step_number' => 2,
                'title'       => 'Procure The Application Form',
                'description' => 'Collect the application form from the school or download it as provided.',
                'image_path'  => null,
            ],
            [
                'step_number' => 3,
                'title'       => 'Register With Us',
                'description' => 'Submit the completed application form with the required details.',
                'image_path'  => null,
            ],
            [
                'step_number' => 4,
                'title'       => 'Appear For The Admission Test',
                'description' => 'The student needs to appear for the admission test as per the grade.',
                'image_path'  => null,
            ],
            [
                'step_number' => 5,
                'title'       => 'Appear For The Personal Interview',
                'description' => 'The student and parents may be called for a personal interview.',
                'image_path'  => null,
            ],
            [
                'step_number' => 6,
                'title'       => 'Pay Fee',
                'description' => 'Upon selection, complete the fee payment to confirm admission.',
                'image_path'  => null,
            ],
        ];

        foreach ($steps as $data) {
            AdmissionStep::updateOrCreate(
                ['step_number' => $data['step_number']],
                $data
            );
        }
    }
}
