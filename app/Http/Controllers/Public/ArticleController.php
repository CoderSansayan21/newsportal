<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleDetailsService;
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
    ): Response {
        $article = Article::query()
            ->published()
            ->with([
                'category:id,name,slug',
                'author:id,name,bio,photo',
                'tags:id,name',
                'images:id,article_id,title,image,caption',
                'videos:id,article_id,title,youtube_id',
            ])
            ->where('slug', $article)
            ->firstOrFail();

        if ($request->method() !== 'HEAD') {
            $trending->recordView($article);
        }

        return Inertia::render('Public/Article', $details->data($article));
    }
}
