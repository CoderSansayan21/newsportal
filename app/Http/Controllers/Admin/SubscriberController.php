<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Services\SubscriberService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(Request $request, SubscriberService $subscribers): Response
    {
        return Inertia::render('Admin/Subscribers/Index', ['subscribers' => $subscribers->index($request), 'filters' => ['q' => $request->string('q')->toString()]]);
    }

    public function destroy(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return to_route('admin.subscribers.index')->with('success', 'Subscriber deleted.');
    }

    public function export(SubscriberService $subscribers): StreamedResponse
    {
        return response()->streamDownload(function () use ($subscribers): void {
            $output = fopen('php://output', 'w');
            foreach ($subscribers->csv() as $row) {
                fputcsv($output, $row);
            }
            fclose($output);
        }, 'subscribers.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
