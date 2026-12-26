<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class PortfolioProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['title' => 'Motion Graphics', 'slug' => 'motion-graphics', 'category' => 'Motion Graphics', 'client_name' => 'Personal work', 'summary' => 'A motion graphics piece focused on visual rhythm, timing, and animated design.', 'description' => 'A personal motion graphics project using animation, visual hierarchy, and carefully timed movement to communicate ideas clearly.', 'deliverables' => 'Motion design, Animation, Editing', 'year' => 2026, 'cover_tag' => 'MOTION GRAPHICS', 'cover_title' => "MOTION\nDESIGN.", 'accent' => '#d46b45', 'art_class' => 'art-sunday', 'thumbnail_url' => null, 'video_url' => '/videos/motion-graphics.mp4', 'featured' => true, 'sort_order' => 1],
            ['title' => 'Quick Cuts', 'slug' => 'quick-cuts', 'category' => 'Documentary', 'client_name' => 'Personal work', 'summary' => 'A fast-cut travel recap capturing moments from a journey through a documentary-style edit.', 'description' => 'A travel vlog and dump-style recap shaped with quick cuts, natural moments, and an energetic rhythm.', 'deliverables' => 'Documentary-style editing, Fast cuts, Color, Sound', 'year' => 2026, 'cover_tag' => 'TRAVEL / RECAP', 'cover_title' => "QUICK\nCUTS.", 'accent' => '#69857c', 'art_class' => 'art-journey', 'thumbnail_url' => null, 'video_url' => '/videos/quick-cuts.mp4', 'featured' => true, 'sort_order' => 2],
        ];

        Project::query()->delete();

        foreach ($projects as $project) {
            Project::updateOrCreate(['slug' => $project['slug']], $project);
        }
    }
}
