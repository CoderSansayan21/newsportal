<?php

namespace App\Services;

use Illuminate\Support\Str;

class UniqueSlugService
{
    public function make(string $value, string $modelClass, string $fallback = 'item'): string
    {
        $base = Str::slug($value) ?: $fallback;
        $taken = $modelClass::query()
            ->where('slug', $base)
            ->orWhere('slug', 'like', $base.'-%')
            ->pluck('slug')
            ->all();

        if (in_array($base, $taken, true) === false) {
            return $base;
        }

        $number = 2;
        while (in_array("$base-$number", $taken, true)) {
            $number++;
        }

        return "$base-$number";
    }
}
