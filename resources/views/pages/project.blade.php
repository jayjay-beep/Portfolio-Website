@extends('layouts.app')
@section('title', $project->title)
@section('content')
<main class="shell page-main project-detail"><a class="back-link" href="{{ route('work') }}">← <span>All work</span></a><section class="detail-heading"><p class="eyebrow">{{ $project->category }}{{ $project->year ? ' · ' . $project->year : '' }}</p><h1>{{ $project->title }}</h1><p class="detail-summary">{{ $project->summary }}</p></section>
    <div class="detail-art project-art {{ $project->art_class }}" style="--project-accent: {{ $project->accent }}">@if ($project->thumbnail_url)<img class="detail-thumbnail" src="{{ $project->thumbnail_url }}" alt="Still from {{ $project->title }}">@else<span class="art-kicker">{{ $project->cover_tag }}</span><span class="art-display">{!! nl2br(e($project->cover_title)) !!}</span><span class="art-index">CASE STUDY / {{ str_pad((string) $project->id, 2, '0', STR_PAD_LEFT) }}</span>@endif</div>
    @if ($project->video_url && str_ends_with(strtolower($project->video_url), '.mp4'))
        <div class="video-frame video-frame-local"><video controls preload="metadata" playsinline><source src="{{ asset($project->video_url) }}" type="video/mp4">Your browser does not support embedded videos.</video></div>
    @elseif ($project->videoEmbedUrl())
        <div class="video-frame"><iframe src="{{ $project->videoEmbedUrl() }}" title="Video sample: {{ $project->title }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe></div>
    @else
        <div class="video-placeholder"><span class="play-stamp"><span aria-hidden="true">▶</span></span><p>Sample edit coming soon</p><span>VIDEO PREVIEW</span></div>
    @endif
    <section class="detail-copy"><div class="detail-facts"><div><span>THE BRIEF</span><p>{{ $project->client_name ?: 'Independent project' }}</p></div><div><span>MY ROLE</span><p>{{ $project->deliverables ?: 'Editing, Color, Sound' }}</p></div><div><span>FORMAT</span><p>{{ $project->category }}</p></div></div><div class="detail-description"><p class="eyebrow">Behind the edit</p><h2>Finding the feeling<br>inside the <span class="serif-accent">footage.</span></h2><p>{{ $project->description }}</p><a class="text-link" href="{{ route('contact') }}">Have a similar project? <span aria-hidden="true">↗</span></a></div></section><div class="detail-next"><span>UP NEXT</span><a href="{{ route('work') }}">Explore all projects <span aria-hidden="true">↗</span></a></div>
</main>
@endsection
