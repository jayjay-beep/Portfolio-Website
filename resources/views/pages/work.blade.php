@extends('layouts.app')
@section('title', 'Selected work')
@section('content')
<main class="shell page-main"><section class="page-intro"><p class="eyebrow">The portfolio</p><h1>Work with a<br><span class="serif-accent">point of view.</span></h1><p>Different briefs, different worlds. The same care in every frame.</p></section>
    <div class="filter-bar" aria-label="Filter projects"><button class="filter-button is-active" type="button" data-filter="all">All work <span>{{ $projects->count() }}</span></button>@foreach ($categories as $category)<button class="filter-button" type="button" data-filter="{{ strtolower($category) }}">{{ $category }}</button>@endforeach</div>
    <div class="project-grid project-grid-large">@forelse ($projects as $project) @include('components.project-card', ['project' => $project]) @empty<div class="empty-state"><p>Projects are on the way. Check back soon.</p></div>@endforelse</div>
    <section class="work-cta"><p class="eyebrow">Your project could be next</p><h2>Let's find the<br><span class="serif-accent">right rhythm.</span></h2><a class="button button-primary" href="{{ route('contact') }}">Tell me what you're making <span aria-hidden="true">↗</span></a></section>
</main>
@endsection
