<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Project::truncate();
        Skill::truncate();
        Experience::truncate();
        Certificate::truncate();

        // ---------- SKILLS ----------
        $skills = [
            ['Programming Languages', 'Core languages I code in.', ['JavaScript', 'Python', 'PHP']],
            ['Frontend', 'Responsive and interactive interfaces.', ['HTML5', 'CSS3', 'Bootstrap', 'React.js']],
            ['Backend', 'Server-side logic and REST APIs.', ['Laravel', 'Node.js', 'Express.js']],
            ['Databases', 'Storing and managing application data.', ['MongoDB', 'MySQL']],
            ['Tools & Platforms', 'Everyday development tools.', ['Git', 'GitHub', 'VS Code', 'Postman']],
        ];
        foreach ($skills as $s) {
            Skill::create(['name' => $s[0], 'description' => $s[1], 'items' => $s[2]]);
        }

        // ---------- PROJECTS ----------
        $projects = [
            [
                'name'        => 'Human Resource Management System',
                'description' => 'An HRMS application to manage employees, leave requests and expenses, with CRUD operations, REST APIs and MySQL.',
                'tech'        => ['Laravel', 'MySQL', 'REST API'],
                'link'        => null,
                'status'      => null,
            ],
            [
                'name'        => 'Blood Bank Management System',
                'description' => 'Manages donors, blood requests and inventory, with authentication and database management.',
                'tech'        => ['React.js', 'Node.js', 'Express.js', 'MongoDB'],
                'link'        => null,
                'status'      => null,
            ],
            [
                'name'        => 'Accident Monitoring System',
                'description' => 'Manages accident reports, vehicle records and driver case histories, with data analysis, visualization and complaint management.',
                'tech'        => ['Python'],
                'link'        => null,
                'status'      => null,
            ],
            [
                'name'        => 'Memory Game',
                'description' => 'An interactive memory card game with random card shuffling and a responsive design.',
                'tech'        => ['React.js', 'JavaScript'],
                'link'        => null,
                'status'      => null,
            ],
            [
                'name'        => 'Denco',
                'description' => 'Workforce management and ERP application covering employee management, attendance tracking and performance monitoring.',
                'tech'        => ['Laravel', 'MySQL'],
                'link'        => null,
                'status'      => null,
            ],
        ];
        foreach ($projects as $p) {
            Project::create($p);
        }

        // ---------- EXPERIENCE ----------
        $experiences = [
            [
                'role'    => 'Junior Laravel Developer',
                'company' => 'Mediezy Technologies, Kochi',
                'period'  => 'Jun 2026 - Nov 2026',
                'points'  => [
                    'Developed scalable backend modules and REST APIs using PHP, Laravel and MySQL, following MVC architecture.',
                    'Built responsive frontend components using React.js, JavaScript, jQuery, AJAX, HTML5, CSS3 and Bootstrap.',
                    'Implemented authentication and third-party integrations.',
                    'Optimized performance using Laravel Jobs, Queues and MySQL queries; handled testing, deployment and production support.',
                ],
            ],
            [
                'role'    => 'Junior Software Developer Trainee',
                'company' => 'Mdigitz Soft Solutions, Kochi',
                'period'  => 'Oct 2025 - May 2026',
                'points'  => [
                    'Assisted in developing responsive web applications for client requirements.',
                    'Worked on front-end and back-end development tasks.',
                    'Fixed bugs and collaborated with the team for smooth project delivery.',
                ],
            ],
            [
                'role'    => 'MERN Full Stack Development Training',
                'company' => 'Luminar Technolab, Kochi',
                'period'  => 'Jul 2024 - Feb 2025',
                'points'  => [
                    'Completed professional training in MERN full-stack web development.',
                    'Gained hands-on experience in MongoDB, Express.js, React.js and Node.js.',
                ],
            ],
        ];
        foreach ($experiences as $e) {
            Experience::create($e);
        }

        // ---------- CERTIFICATES ----------
        // 'file' = path inside public/ (null if you have no PDF)
        Certificate::create([
            'title'  => 'MERN Stack Developer Certification',
            'issuer' => 'Luminar Technolab',
            'file'   => null,
        ]);
        Certificate::create([
            'title'  => 'Cloud Computing',
            'issuer' => 'Swayam NPTEL Online Certification',
            'file'   => null,
        ]);
    }
}
