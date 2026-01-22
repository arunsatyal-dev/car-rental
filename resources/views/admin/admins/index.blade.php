@extends('layouts.app')

@section('title', 'Admin Users | Bean & Bloom')

@section('content')
    <x-admin-shell title="Admin users" subtitle="Create, update, or remove admin accounts. Passwords must be at least 8 characters.">
        <x-card class="p-6 space-y-4">
            <h2 class="text-xl font-semibold text-ink">Add admin</h2>
            <form action="{{ route('admin.admins.store') }}" method="POST" class="grid gap-3 md:grid-cols-3">
                @csrf
                <x-form-field label="Name" name="name" required />
                <x-form-field label="Email" name="email" type="email" required />
                <x-form-field label="Password" name="password" type="password" required />
                <div class="md:col-span-3">
                    <x-button type="submit" class="w-full justify-center md:w-auto">Create admin</x-button>
                </div>
            </form>
        </x-card>

        <x-card class="p-6 space-y-4">
            <h2 class="text-xl font-semibold text-ink">Manage admins</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-[0.08em] text-muted">
                        <tr>
                            <th class="px-3 py-2">Name</th>
                            <th class="px-3 py-2">Email</th>
                            <th class="px-3 py-2">Created</th>
                            <th class="px-3 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admins as $admin)
                            <tr class="border-t border-border/70">
                                <td class="px-3 py-2 font-semibold text-ink">{{ $admin->name }}</td>
                                <td class="px-3 py-2 text-muted">{{ $admin->email }}</td>
                                <td class="px-3 py-2 text-muted">{{ $admin->created_at->format('M d, Y') }}</td>
                                <td class="px-3 py-2">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <details class="group">
                                            <summary class="cursor-pointer text-sm font-semibold text-forest">Edit</summary>
                                            <div class="mt-2 rounded-xl border border-border bg-card p-3 shadow-sm">
                                                <form action="{{ route('admin.admins.update', $admin) }}" method="POST" class="space-y-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <x-form-field label="Name" name="name" :value="$admin->name" />
                                                    <x-form-field label="Email" name="email" type="email" :value="$admin->email" />
                                                    <x-form-field label="Password (leave blank to keep)" name="password" type="password" />
                                                    <x-button type="submit" class="w-full justify-center text-sm">Save</x-button>
                                                </form>
                                            </div>
                                        </details>
                                        @if ($admins->count() > 1 && auth('admin')->id() !== $admin->id)
                                            <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" onsubmit="return confirm('Remove this admin?');">
                                                @csrf
                                                @method('DELETE')
                                                <x-button type="submit" variant="ghost" class="text-sm">Delete</x-button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-3 text-muted" colspan="4">No admin users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </x-admin-shell>
@endsection
