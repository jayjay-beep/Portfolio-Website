<article class="project-card" data-category="{{ strtolower($project->category) }}">
    <a class="project-card-link" href="{{ route('projects.show', $project) }}" aria-label="View project: {{ $project->title }}">
        <div class="project-art {{ $project->art_class }}" style="--project-accent: {{ $project->accent }}">
            @if ($project->thumbnail_url)<img src="{{ $project->thumbnail_url }}" alt="" loading="lazy">@else<span class="art-kicker">{{ $project->cover_tag }}</span><span class="art-display">{!! nl2br(e($project->cover_title)) !!}</span><span class="art-index">GC / {{ str_pad((string) $project->id, 2, '0', STR_PAD_LEFT) }}</span>@endif
            <span class="art-open" aria-hidden="true">↗</span>
        </div>
        <div class="project-card-info"><div><p class="project-category">{{ $project->category }}{{ $project->year ? ' · ' . $project->year : '' }}</p><h3>{{ $project->title }}</h3></div><span class="project-card-arrow" aria-hidden="true">↗</span></div>
        <p class="project-card-summary">{{ $project->summary }}</p>
    </a>
</article>
