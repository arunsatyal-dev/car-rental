@extends('layouts.app')

@section('title', 'Locations & Hours | Bean & Bloom')

@section('content')
    <section class="bg-gradient-to-b from-cream to-soft">
        <div class="mx-auto max-w-6xl px-4 py-12">
            <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="space-y-4">
                    <p class="text-sm font-semibold uppercase tracking-[0.08em] text-muted">Visit us</p>
                    <h1 class="text-4xl font-semibold text-ink">123 Crown St, Surry Hills NSW</h1>
                    <p class="text-muted">Premium espresso bar, alt-milk friendly, designed for focus and calm catch ups.</p>
                    <div class="overflow-hidden rounded-[24px] shadow-[var(--shadow-soft)]">
                        <iframe
                            src="{{ $mapEmbed }}"
                            style="border:0"
                            allowfullscreen
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="h-[360px] w-full"
                            title="Bean & Bloom map"
                        ></iframe>
                    </div>
                    <div class="rounded-2xl border border-border bg-card p-6 shadow-sm">
                        <h2 class="text-xl font-semibold text-ink">Hours</h2>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ($hours as $hour)
                                <div class="flex items-center justify-between rounded-xl bg-soft px-4 py-3 text-sm">
                                    <span class="font-semibold text-ink">{{ $hour['day'] }}</span>
                                    <span class="text-muted">{{ $hour['hours'] }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 rounded-xl bg-forest px-4 py-3 text-sm font-semibold text-card shadow-md">
                            {{ $holidayNotice }}
                        </div>
                    </div>
                </div>
                <div class="space-y-6">
                    <x-card class="p-6 space-y-3">
                        <h2 class="text-2xl font-semibold text-ink">Cafe notes</h2>
                        <ul class="space-y-2 text-sm text-muted">
                            <li>• Plenty of power outlets and Wi-Fi.</li>
                            <li>• Keep cup discount and compostable everything.</li>
                            <li>• Wheelchair accessible, pram friendly.</li>
                            <li>• Music at conversation level. Quiet room from 2-4pm.</li>
                        </ul>
                    </x-card>
                    <x-card class="p-6 space-y-3">
                        <h2 class="text-2xl font-semibold text-ink">Parking & transport</h2>
                        <p class="text-sm text-muted">Street parking on Crown St before 9am. Light rail stop: Surry Hills. Bus 339, 343.</p>
                        <x-button href="https://maps.apple.com/?q=123+Crown+St+Surry+Hills+NSW" variant="ghost" class="justify-center">
                            Open in maps
                        </x-button>
                    </x-card>
                    <x-card class="p-6 space-y-4">
                        <h2 class="text-2xl font-semibold text-ink">Order ahead</h2>
                        <p class="text-sm text-muted">Set your pickup time and we’ll ping a toast when your cart is ready.</p>
                        <x-button href="{{ route('order.show') }}" class="w-full justify-center">Order pickup</x-button>
                    </x-card>
                </div>
            </div>
        </div>
    </section>
@endsection
