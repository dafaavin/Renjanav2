<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            // Full-time
            ['job_title' => 'Telemarketing', 'type' => 'full-time'],
            ['job_title' => 'Business Development', 'type' => 'full-time'],
            ['job_title' => 'Event Marketing', 'type' => 'full-time'],
            ['job_title' => 'Business to Business (B2B)', 'type' => 'full-time'],
            ['job_title' => 'Accounting', 'type' => 'full-time'],

            // Internship
            ['job_title' => 'Human Resource', 'type' => 'internship'],
            ['job_title' => 'Sales Outlet', 'type' => 'internship'],
            ['job_title' => 'Executive Secretary', 'type' => 'internship'],
            ['job_title' => 'Business Development', 'type' => 'internship'],
            ['job_title' => 'Digital Marketing*', 'type' => 'internship'],
            ['job_title' => 'B2B Sales', 'type' => 'internship'],
            ['job_title' => 'Graphic Design*', 'type' => 'internship'],
            ['job_title' => 'Event Marketing', 'type' => 'internship'],
            ['job_title' => 'Accounting', 'type' => 'internship'],
            ['job_title' => 'Personal Branding - Video Editor*', 'type' => 'internship'],
            ['job_title' => 'Personal Branding - Graphic Design*', 'type' => 'internship'],
            ['job_title' => 'Personal Branding - Script Writer*', 'type' => 'internship'],
            ['job_title' => 'Personal Branding - Brand Coordinator*', 'type' => 'internship'],
        ];

        foreach ($positions as $pos) {
            Career::updateOrCreate(
                ['job_title' => $pos['job_title'], 'type' => $pos['type']],
                [
                    'division' => 'General',
                    'city' => 'Surabaya Barat',
                    'description' => 'Renjana Batch 7 - Batas Pendaftaran: 4 Januari 2027',
                    'qualification' => 'Mahasiswa aktif / Fresh Graduate. Posisi bertanda * wajib memiliki portofolio.',
                    'benefits' => 'Paid Internship tersedia.',
                ]
            );
        }
    }
}
