<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Internship;
use App\Models\Supervisor;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $supervisorUser = User::firstOrCreate(
            ['email' => 'dosen@sipmag.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
            ]
        );

        $supervisor = Supervisor::firstOrCreate(
            ['user_id' => $supervisorUser->id],
            [
                'nidn' => '1122334455',
                'study_program' => 'Informatika',
            ]
        );

        $companyOne = Company::firstOrCreate(
            ['name' => 'PT Digital Kaltim'],
            [
                'address' => 'Jl. Merdeka No. 10, Samarinda',
                'contact_person' => 'Ibu Rina',
                'phone' => '081234567890',
                'email' => 'hrd@digitalkaltim.test',
            ]
        );

        $companyTwo = Company::firstOrCreate(
            ['name' => 'CV Media Nusantara'],
            [
                'address' => 'Jl. Ahmad Yani No. 25, Balikpapan',
                'contact_person' => 'Pak Andi',
                'phone' => '082233445566',
                'email' => 'admin@medianusantara.test',
            ]
        );

        Internship::firstOrCreate(
            ['title' => 'Web Developer Intern'],
            [
                'company_id' => $companyOne->id,
                'supervisor_id' => $supervisor->id,
                'division' => 'IT Development',
                'location' => 'Samarinda',
                'quota' => 3,
                'start_date' => now()->addWeeks(2)->toDateString(),
                'end_date' => now()->addMonths(3)->toDateString(),
                'status' => 'open',
                'requirements' => 'Menguasai dasar PHP, Laravel, HTML, dan CSS.',
            ]
        );

        Internship::firstOrCreate(
            ['title' => 'UI/UX Designer Intern'],
            [
                'company_id' => $companyTwo->id,
                'supervisor_id' => $supervisor->id,
                'division' => 'Creative',
                'location' => 'Balikpapan',
                'quota' => 2,
                'start_date' => now()->addWeeks(3)->toDateString(),
                'end_date' => now()->addMonths(3)->toDateString(),
                'status' => 'open',
                'requirements' => 'Memahami desain aplikasi, wireframe, dan Figma.',
            ]
        );
    }
}
