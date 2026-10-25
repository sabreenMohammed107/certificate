<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Seed the template's sample student plus a few random ones.
     */
    public function run(): void
    {
        Student::query()->updateOrCreate(['email' => 'mariam.adel@example.com'], [
            'full_name' => 'Mariam Adel Hassan',
            'phone' => '+20 100 234 5678',
            'linkedin_url' => 'https://linkedin.com/in/mariam-adel',
            'github_url' => 'https://github.com/mariamadel',
        ]);

        Student::factory()->count(8)->create();
    }
}
