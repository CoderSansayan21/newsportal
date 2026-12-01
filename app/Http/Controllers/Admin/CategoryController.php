<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\TaxonomyInUseException;
use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categories) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Categories/Index', ['categories' => $this->categories->paginate($request->string('q')->trim()->toString()), 'filters' => $request->only('q')]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Categories/Create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $this->categories->create($request->validated());

        return to_route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(Category $category): Response
    {
        return Inertia::render('Admin/Categories/Edit', ['category' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $this->categories->update($category, $request->validated());

        return to_route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        try {
            $this->categories->delete($category);

            return to_route('admin.categories.index')->with('success', 'Category deleted.');
        } catch (TaxonomyInUseException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function quick(CategoryRequest $request): JsonResponse
    {
        $category = $this->categories->create($request->validated());

        return response()->json(['category' => $category->only('id', 'name')], 201);
    }
}
