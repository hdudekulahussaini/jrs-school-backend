<?php

namespace Database\Seeders;

use App\Models\NccSection;
use Illuminate\Database\Seeder;

class NccSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NccSection::firstOrCreate(
            ['id' => 1],
            NccSection::defaults()
        );
    }
}
