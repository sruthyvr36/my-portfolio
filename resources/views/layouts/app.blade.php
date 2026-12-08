<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $name }} | {{ $title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <a href="#home" class="logo">{{ strtoupper($name) }}</a>
    <button class="menu-btn" id="menuBtn" aria-label="Menu">&#9776;</button>
    <nav id="nav">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#experience">Experience</a>
        <a href="#certificates">Certificates</a>
        <a href="#contact">Contact</a>
    </nav>
    <a href="#contact" class="btn btn-small">Let's Talk</a>
</header>

<main>
    @yield('content')
</main>

<footer class="footer">
    <p>&copy; {{ date('Y') }} {{ $name }}. All rights reserved.</p>
</footer>

<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
