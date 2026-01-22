@extends('layouts.app')

@section('title', 'Contact | Bean & Bloom')

@section('content')
    <section class="bg-gradient-to-b from-cream to-soft">
        <div class="mx-auto max-w-6xl px-4 py-12">
            <div class="grid gap-8 lg:grid-cols-[1fr_0.9fr]">
                <div class="space-y-4">
                    <p class="text-sm font-semibold uppercase tracking-[0.08em] text-muted">Contact</p>
                    <h1 class="text-4xl font-semibold text-ink">Say hello. Book a tasting. Plan a team morning.</h1>
                    <p class="text-muted">We save every message to our log and send an email when configured. Expect a reply within one business day.</p>
                    <div class="rounded-2xl border border-border bg-card p-6 shadow-sm">
                        <h2 class="text-xl font-semibold text-ink">Quick info</h2>
                        <ul class="mt-3 space-y-2 text-sm text-muted">
                            <li>• Private cuppings for teams up to 12.</li>
                            <li>• Wholesale beans and office subscriptions.</li>
                            <li>• Event pastries with 48-hour notice.</li>
                        </ul>
                        <div class="mt-4 rounded-xl bg-forest px-4 py-3 text-sm font-semibold text-card shadow-md">
                            For urgent orders call: (02) 5550 1234
                        </div>
                    </div>
                </div>
                <x-card class="p-6 space-y-5">
                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <x-form-field label="Name" name="name" required />
                        <x-form-field label="Email" name="email" type="email" required />
                        <x-form-field label="Phone" name="phone" type="tel" placeholder="Optional" />
                        <x-form-field label="Topic" name="topic" placeholder="Catering, wholesale, feedback" />
                        <x-form-field label="Message" name="message" as="textarea" required />
                        <x-button type="submit" class="w-full justify-center">Send message</x-button>
                    </form>
                    <p class="text-xs text-muted">Messages are logged in the database and emailed via your configured mailer (logs if not set).</p>
                </x-card>
            </div>
        </div>
    </section>
@endsection
