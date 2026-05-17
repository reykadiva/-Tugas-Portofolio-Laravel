<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Seed the projects table.
     */
    public function run(): void
    {
        // --- Real Projects from Portfolio ---

        Project::create([
            'title'        => 'Smart Attendance System (SAS) Based On IoT',
            'slug'         => 'smart-attendance-system-sas-based-on-iot',
            'description'  => 'Smart Attendance System (SAS) Based On IoT utilizing ESP32, RFID, and facial verification along with a web monitoring dashboard. The system integrates hardware components like the ESP32 and RFID RC522 with a custom-built web server, featuring a web dashboard for live monitoring and attendance logs.',
            'technologies' => 'ESP32, Python, Flask, RFID, HTML/CSS, IoT',
            'github_url'   => 'https://github.com/reykadiva/AbsenProject',
            'demo_url'     => null,
            'image'        => 'images/sas-iot.jpg',
        ]);

        Project::create([
            'title'        => 'BeBeauty - Sustainable Beauty Platform',
            'slug'         => 'bebeauty-sustainable-beauty-platform',
            'description'  => 'A sustainable beauty movement platform for recycling cosmetic packaging with reward systems and eco-impact tracking. BeBeauty connects users with recycling machines, allowing them to track their environmental impact and earn rewards for their contributions.',
            'technologies' => 'React, Tailwind CSS, Lovable, UI/UX Design, Sustainability',
            'github_url'   => 'https://github.com/reykadiva/bebeautyproject',
            'demo_url'     => 'https://bebeautyproject.lovable.app/',
            'image'        => 'images/bebeauty.jpg',
        ]);

        // --- Dummy Projects via Factory ---
        Project::factory(8)->create();
    }
}
