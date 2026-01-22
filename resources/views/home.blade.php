@extends('layouts.app')

@section('title', 'Bean & Bloom Coffee | Surry Hills')

@section('content')
    <section class="relative overflow-hidden bg-forest">
        <div class="mx-auto flex max-w-6xl flex-col gap-10 px-4 pb-16 pt-16 md:flex-row md:items-center">
            <div class="flex-1 space-y-6">
                <h1 class="text-4xl leading-tight text-card sm:text-5xl">
                    Espresso artistry, ready when you are.
                </h1>
                <p class="max-w-2xl text-lg text-card/80">
                    Bean & Bloom crafts warm, precise coffee with a seamless pickup flow for Sydney mornings.
                </p>
                <div class="flex flex-wrap gap-3">
                    <x-button href="{{ route('order.show') }}" variant="secondary" class="bg-card text-forest hover:-translate-y-0.5">Order pickup</x-button>
                </div>
                <div class="flex flex-wrap gap-3 pt-2">
                    @foreach ($highlights as $highlight)
                        <div class="flex items-center gap-2 rounded-full bg-card/10 px-3 py-1.5 text-sm text-card/90 border border-card/20">
                            <span class="text-card">●</span> {{ $highlight }}
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="flex-1 flex justify-center">
                <img
                    src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=800&q=80&sat=-20"
                    alt="Coffee cup"
                    class="h-[320px] w-auto object-contain drop-shadow-2xl"
                    loading="lazy"
                >
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-semibold text-ink">Featured pours</h2>
                <p class="text-muted">Seasonal highlights crafted for Sydney mornings.</p>
            </div>
            <x-button href="{{ route('menu') }}" variant="ghost" class="hidden md:inline-flex">View full menu</x-button>
        </div>
        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($featured as $item)
                <x-card class="flex h-full flex-col overflow-hidden">
                    @if ($item->image)
                        <img src="{{ $item->image }}" alt="{{ $item->name }}" class="h-44 w-full object-cover" loading="lazy">
                    @endif
                    <div class="flex flex-1 flex-col gap-3 p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="text-xs uppercase tracking-[0.08em] text-muted">{{ $item->category?->name }}</p>
                                <h3 class="text-xl text-ink">{{ $item->name }}</h3>
                            </div>
                            <span class="rounded-full bg-forest px-3 py-1 text-sm font-semibold text-card shadow-sm">
                                ${{ number_format($item->price, 2) }}
                            </span>
                        </div>
                        <p class="text-sm text-muted">{{ $item->description }}</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach (($item->dietary_tags ?? []) as $tag)
                                <span class="rounded-full bg-soft px-3 py-1 text-xs font-semibold text-forest shadow-sm">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto pt-3">
                            <x-button href="{{ route('order.show') }}" variant="secondary" class="w-full justify-center">
                                Add to pickup
                            </x-button>
                        </div>
                    </div>
                </x-card>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <x-card class="p-8">
                    <div class="flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.1em] text-muted">
                        Our story
                    </div>
                    <h2 class="mt-3 text-3xl text-ink">A warm living room with barista precision.</h2>
                    <p class="mt-4 text-muted">
                        Bean & Bloom was built for Surry Hills creatives, founders, and neighbours who crave space to breathe.
                        We roast in small batches, dial in every shot, and champion local bakers. The room is all soft light,
                        rounded corners, and conversations that linger.
                    </p>
                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl border border-border bg-card/70 p-4 shadow-sm">
                            <p class="text-sm font-semibold text-ink">Sustainably-minded</p>
                            <p class="text-xs text-muted">Oat-forward menu, compostable cups, keep-cup rewards.</p>
                        </div>
                        <div class="rounded-2xl border border-border bg-card/70 p-4 shadow-sm">
                            <p class="text-sm font-semibold text-ink">Fast pickup</p>
                            <p class="text-xs text-muted">Order ahead, choose your pickup time, skip the queue.</p>
                        </div>
                        <div class="rounded-2xl border border-border bg-card/70 p-4 shadow-sm">
                            <p class="text-sm font-semibold text-ink">Community-first</p>
                            <p class="text-xs text-muted">Latte art throwdowns, cupping nights, and neighbour discounts.</p>
                        </div>
                    </div>
                </x-card>
            </div>
            <x-card class="p-6 flex flex-col gap-4">
                <div class="text-sm font-semibold text-muted uppercase tracking-[0.1em]">Plan your visit</div>
                <p class="text-lg font-semibold text-ink">123 Crown St, Surry Hills NSW</p>
                <p class="text-sm text-muted">7 days · Pickup + dine-in · Specialty coffee</p>
                <div class="rounded-2xl bg-forest px-5 py-4 text-card shadow-md">
                    <p class="text-sm font-semibold">Holiday notice</p>
                    <p class="text-sm opacity-90">ANZAC Day 8:00a - 2:00p · Closed Christmas Day</p>
                </div>
                <x-button href="{{ route('locations') }}" variant="ghost" class="justify-center">See map & hours</x-button>
            </x-card>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl font-semibold text-ink">Voices from the bar</h2>
            <x-button href="{{ route('contact.form') }}" variant="ghost" class="hidden md:inline-flex">Leave a note</x-button>
        </div>
        <div class="mt-8 grid gap-6 md:grid-cols-3">
            @foreach ($testimonials as $quote)
                <x-card class="p-6 flex flex-col gap-4">
                    <p class="text-muted">“{{ $quote['quote'] }}”</p>
                    <div class="text-sm font-semibold text-ink">{{ $quote['name'] }}</div>
                    <p class="text-xs uppercase tracking-[0.08em] text-muted">{{ $quote['role'] }}</p>
                </x-card>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 pb-16">
        <x-card class="flex flex-col items-start gap-6 bg-gradient-to-r from-card to-soft p-8 shadow-[var(--shadow-soft)] md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.08em] text-muted">Ready when you are</p>
                <h3 class="mt-2 text-3xl font-semibold text-ink">Order pickup, choose your time, cruise past the queue.</h3>
            </div>
            <div class="flex flex-wrap gap-3">
                <x-button href="{{ route('order.show') }}">Start an order</x-button>
                <x-button href="{{ route('menu') }}" variant="ghost">View menu</x-button>
            </div>
        </x-card>
    </section>
@endsection
