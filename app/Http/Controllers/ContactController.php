<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact', [
            'siteSetting' => SiteSetting::query()->first(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $contactMessage = ContactMessage::create($validated);

        Notification::make()
            ->title('New website contact message')
            ->body("{$contactMessage->name} sent an enquiry" . ($contactMessage->subject ? ": {$contactMessage->subject}" : '.'))
            ->icon('heroicon-o-chat-bubble-left-right')
            ->iconColor('info')
            ->sendToDatabase(User::query()->get());

        return to_route('contact.index')->with('success', 'Thank you for contacting us. Our clinic team will respond shortly.');
    }
}
