<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Patient;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Patient::create([
            'registration_number' => 'A001',
            'name' => 'Alan Smith',
            'birth_date' => '1995-06-12'
        ]);

        Patient::create([
            'registration_number' => 'A002',
            'name' => 'Beny Handoyo',
            'birth_date' => '1995-05-11'
        ]);
    }
}
