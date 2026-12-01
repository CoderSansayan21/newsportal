<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class NewsletterService
{
    public function subscribe(string $email): bool
    {
        return DB::transaction(fn (): bool => DB::table('subscribers')->insertOrIgnore([
            'email' => $email,
            'created_at' => now(),
            'updated_at' => now(),
        ]) === 1);
    }
}
