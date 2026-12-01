<?php

namespace App\Services;

use App\Models\Article;

class FeedService
{
    public function __construct(private ArticleListingService $listings, private SeoService $seo) {}

    public function xml(): string
    {
        $site = app(SettingService::class)->site();
        $items = $this->listings->feedArticles();
        $escape = fn (?string $value): string => htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $entries = $items->map(function (Article $article) use ($escape): string {
            $description = $this->seo->description($article->excerpt ?: $article->body);
            $link = route('news.show', $article->slug);

            return '<item><title>'.$escape($article->title).'</title><link>'.$escape($link).'</link><guid isPermaLink="true">'.$escape($link).'</guid><pubDate>'.$article->published_at->toRfc2822String().'</pubDate><description>'.$escape($description).'</description></item>';
        })->implode('');

        return '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel><title>'.$escape($site['name']).'</title><link>'.$escape(url('/')).'</link><description>'.$escape($site['description']).'</description>'.$entries.'</channel></rss>';
    }
}
