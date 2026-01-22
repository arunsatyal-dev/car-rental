<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'open');

        $messages = ContactMessage::when($status === 'open', fn ($q) => $q->where('is_resolved', false))
            ->when($status === 'resolved', fn ($q) => $q->where('is_resolved', true))
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('admin.contacts.index', [
            'messages' => $messages,
            'status' => $status,
        ]);
    }

    public function toggleResolved(ContactMessage $contactMessage)
    {
        $contactMessage->update([
            'is_resolved' => !$contactMessage->is_resolved,
        ]);

        return back()->with('status', 'Contact message updated.');
    }
}
