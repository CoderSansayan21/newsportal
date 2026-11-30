<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\Tag;
use App\Services\ArticleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ArticleController extends Controller
{
    public function __construct(private ArticleService $articles) {}

    public function index(Request $request): Response
    {
        $filters = $request->only(['q', 'status', 'category_id']);

        $articles = Article::query()
            ->with(['category:id,name', 'author:id,name'])
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where('title', 'like', '%'.addcslashes($term, '%_\\').'%'))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['category_id'] ?? null, fn ($query, $id) => $query->where('category_id', $id))
            ->latest()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Article $a) => [
                'id' => $a->id,
                'title' => $a->title,
                'status' => $a->status->value,
                'is_featured' => $a->is_featured,
                'is_breaking' => $a->is_breaking,
                'published_at' => $a->published_at?->format('d M Y H:i'),
                'category' => $a->category->name,
                'author' => $a->author->name,
                'thumb_url' => $a->thumb_url,
            ]);

        return Inertia::render('Admin/Articles/Index', [
            'articles' => $articles,
            'filters' => $filters,
            'categories' => Category::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Articles/Create', $this->formOptions());
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $this->articles->create($request->validated(), $request->file('image'));

        return to_route('admin.articles.index')->with('success', 'Article created.');
    }

    public function edit(Article $article): Response
    {
        return Inertia::render('Admin/Articles/Edit', [
            ...$this->formOptions(),
            'article' => [
                ...$article->only([
                    'id', 'title', 'excerpt', 'body', 'category_id', 'author_id',
                    'is_featured', 'is_breaking', 'on_homepage',
                ]),
                'status' => $article->status->value,
                'published_at' => $article->published_at?->format('Y-m-d\TH:i'),
                'tag_ids' => $article->tags()->pluck('tags.id'),
                'thumb_url' => $article->thumb_url,
            ],
        ]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $this->articles->update($article, $request->validated(), $request->file('image'));

        return to_route('admin.articles.index')->with('success', 'Article updated.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->articles->delete($article);

        return to_route('admin.articles.index')->with('success', 'Article deleted.');
    }

    private function formOptions(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'authors' => Author::orderBy('name')->get(['id', 'name']),
            'tags' => Tag::orderBy('name')->get(['id', 'name']),
        ];
    }
}
