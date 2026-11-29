<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\Technology;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Kategori Keahlian & Daftar Skills (Relasi 1:N)
        $categoriesWithSkills = [
            'Programming Languages' => [
                ['name' => 'PHP', 'proficiency' => 75],
                ['name' => 'JavaScript', 'proficiency' => 85],
                ['name' => 'C / C++', 'proficiency' => 70],
                ['name' => 'Python', 'proficiency' => 75],
            ],
            'Frameworks' => [
                ['name' => 'Laravel', 'proficiency' => 80],
                ['name' => 'React.js', 'proficiency' => 80],
            ],
            'Database' => [
                ['name' => 'PostgreSQL', 'proficiency' => 85],
                ['name' => 'MySQL', 'proficiency' => 80],
            ],
            'IoT & Embedded System' => [
                ['name' => 'Embedded System Programming', 'proficiency' => 85],
                ['name' => 'Sensor Integration & Data Acquisition', 'proficiency' => 88],
                ['name' => 'IoT Device Communication', 'proficiency' => 81],
                ['name' => 'IoT System Integration', 'proficiency' => 85],
                ['name' => 'Wireless Communication (LoRa)', 'proficiency' => 80],
                ['name' => 'IoT Protocols (MQTT)', 'proficiency' => 82],
                ['name' => 'Hardware Interfacing & Circuit Integration', 'proficiency' => 85],
            ],
            'Development Tools & DevOps' => [
                ['name' => 'Docker', 'proficiency' => 75],
                ['name' => 'Nginx', 'proficiency' => 70],
                ['name' => 'Git', 'proficiency' => 85],
                ['name' => 'GitHub', 'proficiency' => 89],
            ],
            'UI/UX & Design Tools' => [
                ['name' => 'Figma', 'proficiency' => 85],
            ],
        ];

        $catOrder = 1;
        foreach($categoriesWithSkills as $categoryName => $skills){
            $category = SkillCategory::updateOrCreate(
                ['slug' => Str::slug($categoryName)], // Cari kategori berdasarkan slug (slug dipakai karena berbentuk teks URL-friendly dan dapat menjadi nilai unik untuk kategori)
                ['name' => $categoryName, 'sort_order' => $catOrder++] // Post-Increment (nilai $catOrder digunakan terlebih dahulu, lalu ditambah 1)
            );

            $skillOrder = 1;
            foreach($skills as $skillData){
                Skill::updateOrCreate(
                    [
                        'skill_category_id' => $category->id,
                        'name' => $skillData['name'],
                    ],
                    [
                        'proficiency' => $skillData['proficiency'],
                        'sort_order' => $skillOrder++,
                    ]
                );
            }
        }

        // Ex Master Teknologi untuk Tagging Proyek
        $techNames = ['Laravel', 'React', 'PostgreSQL', 'Docker', 'Tailwind CSS'];
        $techIds = []; // untuk menyimpan kumpulan array ID

        foreach($techNames as $techName){
            $tech = Technology::updateOrCreate(
                ['slug' => Str::slug($techName)],
                ['name' => $techName],
            );
            $techIds[$techName] = $tech->id; // $techName digunakan sebagai key
        }

        // Ex Layanan(Services)
        $services = [
            [
                'title' => 'Full-Stack Web Development',
                'description' => 'End-to-end web application development with a secure, scalable, and easy-to-maintain RESTful API architecture.',
                'icon' => 'code',
            ],
            [
                'title' => 'UI/UX Interface Design',
                'description' => 'Designing clean, responsive web and mobile interfaces focused on user experience using Figma.',
                'icon' => 'layout',
            ],
            [
                'title' => 'IoT & Embedded System Prototyping',
                'description' => 'Integration of sensors, microcontrollers, and wireless communication directly connected to a web monitoring dashboard.',
                'icon' => 'cpu',
            ],
        ];

        foreach($services as $index => $service){
            Service::updateOrCreate(
                ['slug' => Str::slug($service['title'])],
                [
                    'title' => $service['title'],
                    'description' => $service['description'],
                    'icon' => $service['icon'],
                    'is_published' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }

        // Ex Education & Experience
        Education::firstOrCreate(
            ['institution' => 'Perguruan Tinggi'],
            [
                'degree' => 'Bachelor Applied (D4)',
                'field_of_study' => 'Computer Engineering Technology',
                'start_date' => '2023',
                'end_date' => null,
                'description' => 'Focusing on software engineering, computer networks, embedded systems, and IoT.',
                'sort_order' => 1,
            ]
        );

        Experience::firstOrCreate(
            ['title' => 'Full-Stack & IoT Systems Developer', 'Engineer' => 'Internship Project'],
            [
                'type' => 'work',
                'location' => 'Banyuwangi, Indonesia',
                'start_date' => '2026-07-13',
                'end_date' => '2026-12-14',
                'is_current' => true,
                'description' => 'Designing and building web applications based on Laravel-React along with integrating IoT device prototypes.',
                'sort_order' => 1,
            ]
        );

        // Ex 1 Project + Relasi Pivot Many-to-Many (project_technology)
        $project = Project::updateOrCreate(
            ['slug' => 'Personal-Portfolio-CMS'],
            [
                'title' => 'Personal Portfolio Content Management System',
                'summary' => 'A dynamic portfolio platform with a custom CMS dashboard based on decoupled architecture using Laravel 12, React, and PostgreSQL.',
                'description' => 'Built using Docker and Nginx as a reverse proxy. Supports dynamic content management, categorized inbox, scheduling, media library, and page visit analytics.',
                'github_url' => 'https://github.com/agungbgkt/Portfolio-CMS',
                'demo_url' => null,
                'is_featured' => true,
                'status' => 'published',
                'completed_at' => now()->toDateString(),
            ]
        );

        // Pasang tech ke project melalui pivot table (sync mencegah duplikasi)
        $project->technologies()->sync([
            $techIds['Laravel'],
            $techIds['React'],
            $techIds['PostgreSQL'],
            $techIds['Docker'],
            $techIds['Tailwind CSS'],
        ]);
    }
}
