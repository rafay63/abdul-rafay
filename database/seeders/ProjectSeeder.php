<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::firstOrCreate(
            ['title' => 'Dynamic Laravel Portfolio'],
            [
                'description' => 'A full-stack portfolio website with a dynamic projects showcase and working contact form.',
                'tech_stack' => 'Laravel, PHP, Tailwind CSS, SQLite',
                'live_url' => 'https://github.com',
            ]
        );

        Project::firstOrCreate(
            ['title' => 'E-Commerce Store API'],
            [
                'description' => 'RESTful backend API with user authentication, product management, and order tracking.',
                'tech_stack' => 'Laravel, MySQL, REST API',
                'live_url' => null,
            ]
        );
    }
}
