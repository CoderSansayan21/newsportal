<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleDetailsService;
use App\Services\SeoService;
use App\Services\TrendingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function show(
        Request $request,
        string $article,
        ArticleDetailsService $details,
        TrendingService $trending,
        SeoService $seo,
    ): Response {
        $article = Article::query()
            ->published()
            ->with([
                'category:id,name,slug',
                'author:id,name,bio,photo',
                'tags:id,name',
                'images' => fn ($query) => $query->select('id', 'article_id', 'title', 'image', 'caption')->orderBy('sort_order')->orderBy('id'),
                'videos' => fn ($query) => $query->active()->select('id', 'article_id', 'title', 'youtube_id')->orderBy('id'),
                'comments' => fn ($query) => $query->approved()
                    ->select('id', 'article_id', 'user_id', 'body', 'created_at')
                    ->with('user:id,name'),
            ])
            ->where('slug', $article)
            ->firstOrFail();

        if ($request->method() !== 'HEAD') {
            $trending->recordView($article);
        }

        return Inertia::render('Public/Article', [...$details->data($article, $request->user()), 'seo' => $seo->article($request, $article)]);
    }
}
