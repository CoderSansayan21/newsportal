<?php

namespace App\Support;

class YouTubeId
{
    public static function parse(string $value): ?string
    {
        $value = trim($value);

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $value)) {
            return $value;
        }

        $parts = parse_url($value);

        if (! is_array($parts) || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = trim($parts['path'] ?? '', '/');
        $query = [];
        parse_str($parts['query'] ?? '', $query);

        $id = match (true) {
            in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true) && $path === 'watch' => $query['v'] ?? null,
            in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com'], true) && preg_match('#^(embed|shorts)/([^/]+)$#', $path, $matches) === 1 => $matches[2],
            $host === 'youtu.be' && $path !== '' && ! str_contains($path, '/') => $path,
            default => null,
        };

        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{11}$/', $id) ? $id : null;
    }
}
