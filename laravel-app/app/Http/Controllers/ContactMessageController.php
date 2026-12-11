<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        ContactMessage::query()->create($request->validated());

        return back()->with('success', 'Thanks for reaching out. Your message has been sent.');
    }

    public function index(): Response
    {
        return Inertia::render('manage/Messages', [
            'messages' => ContactMessage::query()->latest()->get(),
        ]);
    }

    public function markRead(ContactMessage $message): RedirectResponse
    {
        if ($message->read_at === null) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return back()->with('success', 'Message marked as read.');
    }
}
