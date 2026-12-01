<?php

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberService
{
    public function index(Request $request): mixed
    {
        return Subscriber::query()
            ->when($request->string('q')->trim()->toString(), fn ($query, $term) => $query->where('email', 'like', '%'.addcslashes($term, '%_\\').'%'))
            ->latest()
            ->paginate(25)
            ->withQueryString();
    }

    public function csv(): \Generator
    {
        yield ['email', 'subscribed_at'];

        foreach (Subscriber::query()->orderBy('id')->cursor() as $subscriber) {
            yield [$this->safe($subscriber->email), $subscriber->created_at?->toIso8601String()];
        }
    }

    private function safe(?string $value): ?string
    {
        return $value !== null && in_array($value[0] ?? '', ['=', '+', '-', '@'], true) ? "'$value" : $value;
    }
}
