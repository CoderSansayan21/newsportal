<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SeoService
{
    public function __construct(private SettingService $settings) {}

    /** @return array<string, mixed> */
    public function default(Request $request): array
    {
        $site = $this->settings->site();
        $adminOrAuth = $request->is('admin', 'admin/*') || $request->is('login', 'register', 'password/*', 'verification/*', 'dashboard', 'profile', 'account/*');

        return $this->make(
            $request,
            $adminOrAuth ? $site['name'] : $site['name'].' | '.($site['tagline'] ?: $site['description']),
            $site['description'],
            ['robots' => $adminOrAuth ? 'noindex,nofollow' : 'index,follow'],
        );
    }

    /** @return array<string, mixed> */
    public function home(Request $request): array
    {
        $site = $this->settings->site();
        $title = $site['name'].($site['tagline'] ? ' | '.$site['tagline'] : '');

        return $this->make($request, $title, $site['description'], [
            'json_ld' => [[
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $site['name'],
                'url' => url('/'),
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => url('/search').'?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ]],
        ]);
    }

    /** @return array<string, mixed> */
    public function article(Request $request, Article $article): array
    {
        $site = $this->settings->site();
        $description = $this->description($article->excerpt ?: $article->body);
        $image = $article->image_url ?: asset('favicon.ico');
        $articleUrl = route('news.show', $article->slug);

        return $this->make($request, $article->title, $description, [
            'type' => 'article',
            'image' => $image,
            'published_time' => $article->published_at?->toIso8601String(),
            'section' => $article->category?->name,
            'author' => $article->author?->name,
            'json_ld' => [[
                '@context' => 'https://schema.org',
                '@type' => 'NewsArticle',
                'headline' => Str::limit($article->title, 110, ''),
                'image' => [$image],
                'datePublished' => $article->published_at?->toIso8601String(),
                'dateModified' => $article->updated_at?->toIso8601String(),
                'author' => ['@type' => 'Person', 'name' => $article->author?->name ?: $site['name']],
                'publisher' => ['@type' => 'Organization', 'name' => $site['name'], 'url' => url('/')],
                'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $articleUrl],
            ], [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_values(array_filter([
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $site['name'], 'item' => url('/')],
                    $article->category ? ['@type' => 'ListItem', 'position' => 2, 'name' => $article->category->name, 'item' => route('category.show', $article->category->slug)] : null,
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => $articleUrl],
                ])),
            ]],
        ]);
    }

    /** @return array<string, mixed> */
    public function page(Request $request, string $title, string $description, array $options = []): array
    {
        return $this->make($request, $title, $description, $options);
    }

    public function description(?string $value): string
    {
        $plain = trim((string) Str::of((string) $value)
            ->stripTags()
            ->replaceMatches('/[#*_`>\[\]~!-]+/u', ' ')
            ->replaceMatches('/\s+/u', ' '));

        if (Str::length($plain) <= 160) {
            return $plain;
        }

        return rtrim(Str::limit($plain, 160, ''));
    }

    /** @return array<string, mixed> */
    private function make(Request $request, string $title, ?string $description, array $options = []): array
    {
        $site = $this->settings->site();
        $page = (int) $request->query('page', 1);
        $canonical = $request->url();
        if ($page > 1) {
            $canonical .= '?page='.$page;
        }

        $title = Str::limit(trim($title), 120, '');
        if ($title !== $site['name'] && ! str_starts_with($title, $site['name'].' | ')) {
            $title .= ' | '.$site['name'];
        }

        return [
            'title' => $title,
            'description' => $this->description($description ?: $site['description']),
            'canonical' => $canonical,
            'robots' => $options['robots'] ?? 'index,follow',
            'type' => $options['type'] ?? 'website',
            'image' => $options['image'] ?? asset('favicon.ico'),
            'site_name' => $site['name'],
            'twitter_card' => 'summary_large_image',
            'published_time' => $options['published_time'] ?? null,
            'section' => $options['section'] ?? null,
            'author' => $options['author'] ?? null,
            'json_ld' => $options['json_ld'] ?? [],
        ];
    }
}
