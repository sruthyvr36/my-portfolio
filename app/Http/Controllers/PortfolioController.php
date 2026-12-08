<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('home', [
            // ---------- Profile (edit here) ----------
            'name'     => 'Sruthy V R',
            'title'    => 'MERN Stack & Laravel Developer',
            'intro'    => 'I build dynamic, high-performance and user-friendly web applications using React.js, Node.js, Express.js and Laravel, with hands-on experience in MongoDB and MySQL.',
            'email'    => 'svr300123@gmail.com',
            'github'   => 'https://github.com/sruthy1505',
            'linkedin' => 'https://linkedin.com/in/sruthy-vr',

            'about' => [
                'I am a passionate and driven MERN Stack Developer with a Master of Computer Applications (MCA) degree and professional experience in Laravel development.',
                'I focus on building efficient, scalable and user-friendly solutions, and I aim to contribute to innovative projects while continuously improving my technical skills in collaborative teams.',
            ],

            'facts' => [
                ['Education', 'MCA, Union Christian College, Aluva'],
                ['Training', 'MERN Full Stack Development, Luminar Technolab'],
                ['Work Experience', 'Junior Laravel Developer and Developer Trainee'],
                ['Career Interest', 'Full Stack and Laravel Development'],
            ],

            // ---------- From database (models) ----------
            'skills'       => Skill::orderBy('id')->get(),
            'projects'     => Project::orderBy('id')->get(),
            'experience'   => Experience::orderBy('id')->get(),
            'certificates' => Certificate::orderBy('id')->get(),
        ]);
    }
}
