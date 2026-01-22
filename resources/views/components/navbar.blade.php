@php
    $links = [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Menu', 'route' => 'menu'],
        ['label' => 'Order', 'route' => 'order.show'],
        ['label' => 'Locations', 'route' => 'locations'],
        ['label' => 'Contact', 'route' => 'contact.form'],
    ];
@endphp

<nav class="sticky top-0 z-40 border-b border-border/80 bg-cream/90 backdrop-blur-md">
    <div class="mx-auto flex max-w-6xl flex-col px-4">
        <div class="flex items-center justify-between py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="Bean & Bloom home">
                <div class="grid h-12 w-12 place-items-center rounded-full bg-forest text-card shadow-md">
                    <span class="font-display text-xl">B</span>
                </div>
                <div>
                    <div class="font-display text-xl leading-5">Bean & Bloom</div>
                    <p class="text-xs text-muted">Surry Hills, Sydney</p>
                </div>
            </a>
            <div class="flex items-center gap-3">
                <div class="hidden items-center gap-2 text-sm font-semibold text-muted lg:flex">
                    @foreach ($links as $link)
                        <a
                            href="{{ route($link['route']) }}"
                            class="rounded-full px-3 py-2 transition hover:bg-card hover:text-ink focus-ring {{ request()->routeIs($link['route']) ? 'text-ink' : '' }}"
                        >
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
                <div class="hidden lg:block">
                    <x-button href="{{ route('order.show') }}" class="whitespace-nowrap">Order Pickup</x-button>
                </div>
                <button
                    class="flex h-11 w-11 items-center justify-center rounded-full border border-border bg-card text-ink transition hover:-translate-y-0.5 hover:shadow-md focus-ring lg:hidden"
                    data-nav-toggle
                    aria-expanded="false"
                    aria-controls="mobile-nav"
                >
                    <span class="sr-only">Toggle navigation</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 7.5h16.5M3.75 12h16.5m-16.5 4.5h16.5" />
                    </svg>
                </button>
            </div>
        </div>
        <div id="mobile-nav" class="hidden flex-col gap-2 pb-4 lg:hidden">
            @foreach ($links as $link)
                <a
                    href="{{ route($link['route']) }}"
                    class="rounded-xl border border-border bg-card px-4 py-2 text-sm font-semibold text-ink shadow-sm transition hover:border-coffee hover:-translate-y-0.5 focus-ring"
                >
                    {{ $link['label'] }}
                </a>
            @endforeach
            <x-button href="{{ route('order.show') }}" class="w-full justify-center">Order Pickup</x-button>
        </div>
    </div>
</nav>
