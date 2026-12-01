<?php

namespace App\Services;

use App\Models\Faq;
use Illuminate\Support\Facades\DB;

class FaqService
{
    /** @return array<int, array<string, mixed>> */
    public function active(): array
    {
        return Faq::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(['id', 'question', 'answer'])->toArray();
    }

    public function create(array $data): Faq
    {
        return DB::transaction(fn () => Faq::create($data));
    }

    public function update(Faq $faq, array $data): Faq
    {
        DB::transaction(fn () => $faq->update($data));

        return $faq->refresh();
    }

    public function delete(Faq $faq): void
    {
        $faq->delete();
    }
}
