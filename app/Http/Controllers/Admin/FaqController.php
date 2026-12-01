<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FaqRequest;
use App\Models\Faq;
use App\Services\FaqService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class FaqController extends Controller
{
    public function __construct(private FaqService $faqs) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Faqs/Index', ['faqs' => Faq::query()->orderBy('sort_order')->orderBy('id')->paginate(20)]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Faqs/Create');
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        $this->faqs->create($request->validated());

        return to_route('admin.faqs.index')->with('success', 'FAQ created.');
    }

    public function edit(Faq $faq): Response
    {
        return Inertia::render('Admin/Faqs/Edit', ['faq' => $faq]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $this->faqs->update($faq, $request->validated());

        return to_route('admin.faqs.index')->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $this->faqs->delete($faq);

        return to_route('admin.faqs.index')->with('success', 'FAQ deleted.');
    }
}
