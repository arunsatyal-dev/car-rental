@extends('layouts.app')

@section('title', 'Admin Login | Bean & Bloom')

@section('content')
    <section class="bg-gradient-to-b from-cream to-soft">
        <div class="mx-auto flex min-h-[70vh] max-w-lg flex-col justify-center px-4 py-12">
            <x-card class="p-8 space-y-6">
                <div class="text-center space-y-2">
                    <p class="text-sm font-semibold uppercase tracking-[0.08em] text-muted">Admin</p>
                    <h1 class="text-3xl font-semibold text-ink">Sign in</h1>
                    <p class="text-sm text-muted">Manage menu items and contact submissions.</p>
                </div>
                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
                    @csrf
                    <x-form-field label="Email" name="email" type="email" required />
                    <x-form-field label="Password" name="password" type="password" required />
                    <div class="flex items-center justify-between text-sm text-muted">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" name="remember" class="rounded border-border text-forest focus:ring-forest/60">
                            Remember me
                        </label>
                        <span class="text-xs">Demo: admin@beanbloom.com / brewstrong</span>
                    </div>
                    <x-button type="submit" class="w-full justify-center">Login</x-button>
                </form>
            </x-card>
        </div>
    </section>
@endsection
