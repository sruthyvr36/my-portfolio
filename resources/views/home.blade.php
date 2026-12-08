@extends('layouts.app')

@section('content')

{{-- HOME --}}
<section id="home" class="hero-wrap">
    <div class="container hero">
        <div class="hero-text">
            <p class="eyebrow">HELLO, I'M</p>
            <h1>{{ $name }}</h1>
            <h2>{{ $title }}</h2>
            <p>{{ $intro }}</p>
            <div class="btn-row">
                <a href="#projects" class="btn">View My Work</a>
                <a href="#contact" class="btn btn-outline">Contact Me</a>
                <a href="{{ asset('files/resume.pdf') }}" class="btn btn-outline" download>Download CV</a>
            </div>
            <div class="social">
                <a href="{{ $github }}" target="_blank">GitHub &#8599;</a>
                <a href="{{ $linkedin }}" target="_blank">LinkedIn &#8599;</a>
            </div>
        </div>
        <div class="hero-img">
            <img src="{{ asset('images/profile.jpeg') }}" alt="{{ $name }}">
            <span class="badge">Open to Opportunities</span>
        </div>
    </div>
    <a href="#about" class="scroll-hint">SCROLL TO EXPLORE</a>
</section>

{{-- ABOUT --}}
<section id="about" class="section alt reveal">
    <div class="container">
        <p class="eyebrow">GET TO KNOW ME</p>
        <h2 class="section-title">About Me</h2>
        <p class="subtitle">A little introduction about my background and passion for development.</p>
        <div class="about-grid">
            <div>
                @foreach ($about as $para)
                    <p>{{ $para }}</p>
                @endforeach
                <a href="#contact" class="btn">Let's Connect</a>
            </div>
            <div class="facts">
                @foreach ($facts as $i => $fact)
                    <div class="fact">
                        <span class="num">{{ sprintf('%02d', $i + 1) }}</span>
                        <h4>{{ $fact[0] }}</h4>
                        <p>{{ $fact[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- SKILLS --}}
<section id="skills" class="section reveal">
    <div class="container">
        <p class="eyebrow">WHAT I WORK WITH</p>
        <h2 class="section-title">My Skills</h2>
        <p class="subtitle">Technologies and tools I have learned and worked with.</p>
        <div class="grid">
            @foreach ($skills as $i => $skill)
                <div class="card">
                    <span class="num">{{ sprintf('%02d', $i + 1) }}</span>
                    <h3>{{ $skill->name }}</h3>
                    <p>{{ $skill->description }}</p>
                    <div class="tags">
                        @foreach ($skill->items as $item)
                            <span>{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PROJECTS --}}
<section id="projects" class="section alt reveal">
    <div class="container">
        <p class="eyebrow">MY WORK</p>
        <h2 class="section-title">My Projects</h2>
        <p class="subtitle">Some of the projects I have built.</p>
        <div class="grid grid-2">
            @foreach ($projects as $project)
                <div class="card">
                    @if ($project->status)
                        <span class="status">{{ $project->status }}</span>
                    @endif
                    <h3>{{ $project->name }}</h3>
                    <p>{{ $project->description }}</p>
                    <div class="tags">
                        @foreach ($project->tech as $t)
                            <span>{{ $t }}</span>
                        @endforeach
                    </div>
                    @if ($project->link)
                        <a href="{{ $project->link }}" target="_blank" class="link">GitHub Project &#8599;</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- EXPERIENCE --}}
<section id="experience" class="section reveal">
    <div class="container">
        <p class="eyebrow">MY JOURNEY</p>
        <h2 class="section-title">Professional Experience</h2>
        <p class="subtitle">My work experience and training.</p>
        @foreach ($experience as $job)
            <div class="card">
                <h3>{{ $job->role }}</h3>
                <h4 class="company">{{ $job->company }}</h4>
                <p class="period">{{ $job->period }}</p>
                <ul>
                    @foreach ($job->points as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>

{{-- CERTIFICATES --}}
<section id="certificates" class="section alt reveal">
    <div class="container">
        <p class="eyebrow">MY ACHIEVEMENTS</p>
        <h2 class="section-title">Certificates &amp; Credentials</h2>
        <p class="subtitle">My training and certifications.</p>
        <div class="grid grid-2">
            @foreach ($certificates as $i => $cert)
                <div class="card">
                    <span class="num">{{ sprintf('%02d', $i + 1) }}</span>
                    <h3>{{ $cert->title }}</h3>
                    <p>{{ $cert->issuer }}</p>
                    @if ($cert->file)
                        <a href="{{ asset($cert->file) }}" target="_blank" class="link">View Certificate &#8599;</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CONTACT --}}
<section id="contact" class="section reveal">
    <div class="container">
        <p class="eyebrow center">CONTACT</p>
        <h2 class="section-title center">Get In Touch</h2>
        <p class="subtitle center">Feel free to contact me for opportunities or collaboration.</p>
        <div class="grid grid-3">
            <div class="card center">
                <h3>Email</h3>
                <a href="mailto:{{ $email }}" class="link">{{ $email }}</a>
            </div>
            <div class="card center">
                <h3>LinkedIn</h3>
                <a href="{{ $linkedin }}" target="_blank" class="link">Visit LinkedIn</a>
            </div>
            <div class="card center">
                <h3>GitHub</h3>
                <a href="{{ $github }}" target="_blank" class="link">Visit GitHub</a>
            </div>
        </div>
    </div>
</section>

@endsection
