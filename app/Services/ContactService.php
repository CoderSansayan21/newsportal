<?php

namespace App\Services;

use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class ContactService
{
    public function create(array $data): ?ContactMessage
    {
        if (filled($data['website'] ?? null)) {
            return null;
        }

        return DB::transaction(fn () => ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
        ]));
    }

    public function markRead(ContactMessage $message): ContactMessage
    {
        $message->update(['is_read' => true]);

        return $message->refresh();
    }
}
