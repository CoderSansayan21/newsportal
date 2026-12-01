<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Messages/Index', ['messages' => ContactMessage::query()->orderBy('is_read')->latest()->paginate(20)]);
    }

    public function show(ContactMessage $message, ContactService $contacts): Response
    {
        $message = $contacts->markRead($message);

        return Inertia::render('Admin/Messages/Show', ['message' => $message]);
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return to_route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
