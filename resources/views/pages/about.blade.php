@extends('layouts.app')
@section('title', 'About Ajay')
@section('content')
<main class="shell page-main about-page"><section class="page-intro"><p class="eyebrow">The person behind the timeline</p><h1>Hi, I'm Ajay<br><span class="serif-accent">Pascual.</span></h1><p>Freelance video editor and visual storyteller—helping good stories find their rhythm.</p></section>
    <section class="about-feature"><div class="portrait-placeholder">@if (file_exists(public_path('images/ajay-headshot.jpg')))<img class="portrait-photo" src="{{ asset('images/ajay-headshot.jpg') }}" alt="Portrait of Ajay Pascual" loading="lazy">@else<span class="portrait-shape"></span><span class="portrait-label">AJAY PASCUAL</span>@endif<span class="portrait-spark">✳</span></div><div class="about-copy"><p class="eyebrow">A thoughtful edit makes all the difference</p><h2>Good editing isn't just what you <span class="serif-accent">see.</span></h2><p>It's what you feel. I'm Ajay, a freelance video editor who helps creators, small businesses, and brands shape their footage into stories that feel clear, considered, and unmistakably theirs.</p><p>From the first assembly to the final sound mix, I bring a curious eye, an open mind, and a lot of care to the process. I enjoy finding the strongest moments in every story.</p><a class="text-link" href="{{ route('contact') }}">Tell me about your project <span aria-hidden="true">↗</span></a></div></section>
    <section class="photo-strip" aria-label="Ajay personal photos and certificates">
        @for ($i = 1; $i <= 7; $i++)
            @if (file_exists(public_path("images/ajay-about-$i.jpg")))
                <figure><img src="{{ asset("images/ajay-about-$i.jpg") }}" alt="Ajay Pascual · {{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}" loading="lazy"><figcaption>Ajay · {{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}</figcaption></figure>
            @endif
        @endfor
    </section>
    <section class="profile-details"><div><p class="eyebrow">Get in touch</p><h2>Let's make<br><span class="serif-accent">something good.</span></h2></div><div class="profile-contact-list"><a href="tel:09753802781"><span>PHONE</span><strong>0975 380 2781</strong><span aria-hidden="true">↗</span></a><a href="mailto:ajaypascual2006@gmail.com"><span>EMAIL</span><strong>ajaypascual2006@gmail.com</strong><span aria-hidden="true">↗</span></a></div></section>
    <section class="values-section"><div class="section-heading"><div><p class="eyebrow">How I like to work</p><h2>Clear process.<br><span class="serif-accent">Good energy.</span></h2></div></div><div class="values-grid"><article><span>01 / LISTEN</span><h3>Start with the why.</h3><p>First, I get to know your audience, goals, and what the footage means to you.</p></article><article><span>02 / SHAPE</span><h3>Find the story.</h3><p>We build the right pace and tone, then refine the details together.</p></article><article><span>03 / DELIVER</span><h3>Make it land.</h3><p>Polished, platform-ready exports—organized and ready to share.</p></article></div></section>
</main>
@endsection
