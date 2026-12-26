<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171715">
    <meta name="description" content="Ajay Pascual — freelance video editor and visual storyteller based in the Philippines.">
    <title>@yield('title', 'Independent video editor') · AJAY PASCUAL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header"><div class="shell nav-shell">
    <a class="brand" href="{{ route('home') }}" aria-label="Ajay Pascual home"><span class="brand-mark">a<span>✳</span></span><span class="brand-word">AJAY PASCUAL<span>VIDEO EDITOR · STORYTELLER</span></span></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav"><span></span><span></span><span class="sr-only">Toggle navigation</span></button>
    <nav class="main-nav" id="main-nav" aria-label="Main navigation"><a class="{{ request()->routeIs('work', 'projects.show') ? 'is-active' : '' }}" href="{{ route('work') }}">Work</a><a class="{{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}">About</a><a class="{{ request()->routeIs('contact*') ? 'is-active' : '' }}" href="{{ route('contact') }}">Contact</a><a class="nav-cta" href="{{ route('contact') }}">Let's talk <span aria-hidden="true">↗</span></a></nav>
</div></header>
<div id="main-content">@yield('content')</div>
<footer class="site-footer"><div class="shell footer-main"><a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark">a<span>✳</span></span><span class="brand-word">AJAY PASCUAL<span>VIDEO EDITOR · STORYTELLER</span></span></a><div class="footer-note">Thoughtful edits for<br>stories worth sharing.</div><div class="footer-links"><a href="{{ route('work') }}">Work</a><a href="{{ route('about') }}">About</a><a href="{{ route('contact') }}">Contact</a></div><a class="footer-top" href="#main-content">BACK TO TOP ↑</a></div><div class="shell footer-bottom"><span>© {{ date('Y') }} AJAY PASCUAL</span><span>BASED IN THE PHILIPPINES · WORKING EVERYWHERE</span></div></footer>
</body>
</html>
