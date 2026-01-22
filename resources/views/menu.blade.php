@extends('layouts.app')

@section('title', 'Menu | Bean & Bloom')

@section('content')
    <section class="relative overflow-hidden bg-gradient-to-b from-soft to-cream">
        <div class="mx-auto max-w-6xl px-4 py-12">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.08em] text-muted">Our menu</p>
                    <h1 class="text-4xl font-semibold text-ink">Coffee bar, cold sips, pastries.</h1>
                    <p class="text-muted">Modern cozy cafe with premium brews. Filter by dietary and quick view details.</p>
                </div>
                <div class="flex gap-3">
                    <x-button href="{{ route('order.show') }}">Order pickup</x-button>
                    <x-button href="#menu-list" variant="ghost">Jump to menu</x-button>
                </div>
            </div>
            <div class="mt-6 grid gap-4 md:grid-cols-[2fr_1fr]">
                <div class="flex items-center gap-3 rounded-2xl border border-border bg-card px-4 py-3 shadow-sm">
                    <input
                        id="menu-search"
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Search for flat white, cold brew, pastry..."
                        class="w-full bg-transparent text-sm text-ink placeholder:text-muted focus:outline-none"
                        aria-label="Search menu"
                    >
                    <div class="rounded-full bg-soft px-3 py-1 text-xs font-semibold text-forest">Ctrl/⌘ + K</div>
                </div>
                <div class="flex flex-wrap gap-3 md:justify-end">
                    <select
                        id="dietary-filter"
                        class="w-full rounded-full border border-border bg-card px-4 py-2 text-sm text-ink shadow-sm focus:border-forest focus:ring-2 focus:ring-forest/60 md:w-auto"
                        aria-label="Filter by dietary preference"
                    >
                        <option value="">All dietary</option>
                        @foreach ($dietaryTags as $tag)
                            <option value="{{ $tag }}" @selected($selectedDietary === $tag)>{{ ucfirst($tag) }}</option>
                        @endforeach
                    </select>
                    <div class="hidden rounded-full border border-border bg-card px-3 py-2 text-xs font-semibold text-muted md:flex">
                        Scroll to explore
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="menu-list" class="mx-auto max-w-6xl px-4 py-12">
        <div class="flex flex-wrap gap-3 pb-4">
            @foreach ($categories as $category)
                <button
                    class="rounded-full border border-border bg-card px-4 py-2 text-sm font-semibold text-muted transition hover:border-coffee hover:text-ink focus-ring"
                    data-category-filter="{{ $category->slug }}"
                >
                    {{ $category->name }}
                </button>
            @endforeach
            <button class="rounded-full bg-forest px-4 py-2 text-sm font-semibold text-card shadow-sm focus-ring" data-category-filter="">
                Show all
            </button>
        </div>

        <div class="grid gap-10" id="menu-grid">
            @foreach ($categories as $category)
                <div class="space-y-4" data-category-section="{{ $category->slug }}">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.08em] text-muted">{{ $category->name }}</p>
                            <h2 class="text-2xl font-semibold text-ink">{{ $category->name }}</h2>
                        </div>
                        <div class="h-px flex-1 bg-border"></div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($category->menuItems as $item)
                            <x-card
                                class="group flex h-full flex-col gap-3 overflow-hidden border border-border/90"
                                data-item-card
                                data-name="{{ strtolower($item->name) }}"
                                data-category="{{ $category->slug }}"
                                data-tags="{{ implode(',', $item->dietary_tags ?? []) }}"
                            >
                                @if ($item->image)
                                    <img src="{{ $item->image }}" alt="{{ $item->name }}" class="h-40 w-full object-cover transition duration-300 group-hover:scale-[1.02]" loading="lazy">
                                @endif
                                <div class="flex flex-1 flex-col gap-3 p-5">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <p class="text-xs uppercase tracking-[0.08em] text-muted">{{ $category->name }}</p>
                                            <h3 class="text-xl font-semibold text-ink">{{ $item->name }}</h3>
                                        </div>
                                        <div class="rounded-full bg-soft px-3 py-1 text-sm font-semibold text-forest shadow-sm">
                                            ${{ number_format($item->price, 2) }}
                                        </div>
                                    </div>
                                    <p class="text-sm text-muted line-clamp-2">{{ $item->description }}</p>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach (($item->dietary_tags ?? []) as $tag)
                                            <span class="rounded-full bg-soft px-3 py-1 text-xs font-semibold text-forest shadow-sm">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                    <div class="mt-auto flex items-center gap-2 pt-2">
                                        <x-button
                                            variant="ghost"
                                            class="w-full justify-center text-sm"
                                            data-open-modal="item-modal"
                                            data-item-name="{{ $item->name }}"
                                            data-item-category="{{ $category->name }}"
                                            data-item-description="{{ $item->description }}"
                                            data-item-price="{{ number_format($item->price, 2) }}"
                                            data-item-tags="{{ implode(',', $item->dietary_tags ?? []) }}"
                                            data-item-image="{{ $item->image }}"
                                        >
                                            Details
                                        </x-button>
                                        <x-button href="{{ route('order.show') }}" class="w-full justify-center text-sm">Order</x-button>
                                    </div>
                                </div>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div id="menu-empty" class="hidden rounded-2xl border border-border bg-card p-8 text-center text-muted shadow-sm">
            No matches—try another brew or clear your filters.
        </div>
    </section>

    <x-modal id="item-modal">
        <div class="grid gap-4 md:grid-cols-[1.2fr_1fr]">
            <div class="overflow-hidden rounded-2xl bg-soft">
                <img src="" alt="Menu item image" class="h-full w-full object-cover" id="modal-item-image">
            </div>
            <div class="space-y-3">
                <p class="text-xs uppercase tracking-[0.08em] text-muted" id="modal-item-category">Bean & Bloom</p>
                <h3 class="text-2xl font-semibold text-ink" id="modal-item-name">Item name</h3>
                <p class="text-lg font-semibold text-forest" id="modal-item-price">$0.00</p>
                <p class="text-sm text-muted" id="modal-item-description">Description goes here.</p>
                <div class="flex flex-wrap gap-2" id="modal-item-tags"></div>
                <div class="pt-2">
                    <x-button href="{{ route('order.show') }}" class="w-full justify-center">Start an order</x-button>
                </div>
            </div>
        </div>
    </x-modal>
@endsection
