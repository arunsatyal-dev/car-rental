<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function form()
    {
        return view('contact');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'topic' => ['nullable', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $contact = ContactMessage::create($validated);

        try {
            $toAddress = config('mail.from.address') ?? $validated['email'];
            Mail::raw(
                "New contact message from {$validated['name']} ({$validated['email']})\nTopic: " . ($validated['topic'] ?? 'General') . "\n\n" . $validated['message'],
                function ($mail) use ($toAddress) {
                    $mail->to($toAddress);
                    $mail->subject('New Bean & Bloom contact');
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Contact email failed', ['message' => $e->getMessage()]);
        }

        return redirect()->route('contact.form')->with('status', 'Thanks for reaching out. We will reply shortly.');
    }
}
