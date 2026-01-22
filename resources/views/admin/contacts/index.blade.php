@php
    use Illuminate\Support\Str;
@endphp
@extends('layouts.app')

@section('title', 'Contact Messages | Bean & Bloom')

@section('content')
    <x-admin-shell title="Contact submissions" subtitle="Saved to database and emailed if mail is configured.">
        <x-card class="p-6 space-y-4">
            <div class="flex items-center gap-2">
                @foreach (['open' => 'Open', 'resolved' => 'Resolved', 'all' => 'All'] as $key => $label)
                    <a href="{{ request()->fullUrlWithQuery(['status' => $key]) }}"
                       class="rounded-full px-3 py-2 text-sm font-semibold transition {{ ($status ?? 'open') === $key ? 'bg-forest text-card shadow-sm' : 'bg-card text-muted border border-border' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-[0.08em] text-muted">
                        <tr>
                            <th class="px-3 py-2">Name</th>
                            <th class="px-3 py-2">Email</th>
                            <th class="px-3 py-2">Topic</th>
                            <th class="px-3 py-2">Message</th>
                            <th class="px-3 py-2">Status</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($messages as $message)
                            <tr class="border-t border-border/70">
                                <td class="px-3 py-2 font-semibold text-ink">{{ $message->name }}</td>
                                <td class="px-3 py-2 text-muted">{{ $message->email }}</td>
                                <td class="px-3 py-2 text-muted">{{ $message->topic ?? 'General' }}</td>
                                <td class="px-3 py-2 text-muted max-w-xs">{{ Str::limit($message->message, 80) }}</td>
                                <td class="px-3 py-2">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $message->is_resolved ? 'bg-soft text-forest' : 'bg-card text-muted border border-border' }}">
                                        {{ $message->is_resolved ? 'Resolved' : 'Open' }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-right">
                                    <form action="{{ route('admin.contacts.toggle', $message) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <x-button type="submit" variant="ghost" class="text-xs">
                                            {{ $message->is_resolved ? 'Mark open' : 'Mark resolved' }}
                                        </x-button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-3 text-muted" colspan="6">No messages yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                {{ $messages->links() }}
            </div>
        </x-card>
    </x-admin-shell>
@endsection
