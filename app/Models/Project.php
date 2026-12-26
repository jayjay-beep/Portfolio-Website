<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'portfolio_projects';

    protected $fillable = [
        'title', 'slug', 'category', 'client_name', 'summary', 'description',
        'deliverables', 'year', 'cover_tag', 'cover_title', 'accent', 'art_class',
        'thumbnail_url', 'video_url', 'featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['featured' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function videoEmbedUrl(): ?string
    {
        if ($this->video_url && str_ends_with(strtolower((string) $this->video_url), '.mp4')) {
            return null;
        }

        $parts = parse_url((string) $this->video_url);
        if (!$parts || empty($parts['host'])) return null;

        $host = strtolower($parts['host']);
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true)) {
            parse_str($parts['query'] ?? '', $query);
            $id = $query['v'] ?? '';
            if (preg_match('/^[A-Za-z0-9_-]{11}$/', $id)) return 'https://www.youtube-nocookie.com/embed/' . $id;
            if (preg_match('~^/embed/([A-Za-z0-9_-]{11})$~', $parts['path'] ?? '', $match)) return 'https://www.youtube-nocookie.com/embed/' . $match[1];
        }
        if ($host === 'youtu.be' && preg_match('~^/([A-Za-z0-9_-]{11})$~', $parts['path'] ?? '', $match)) return 'https://www.youtube-nocookie.com/embed/' . $match[1];
        if (in_array($host, ['vimeo.com', 'www.vimeo.com', 'player.vimeo.com'], true) && preg_match('~/(?:video/)?([0-9]{6,12})$~', $parts['path'] ?? '', $match)) {
            return 'https://player.vimeo.com/video/' . $match[1];
        }
        return null;
    }
}
