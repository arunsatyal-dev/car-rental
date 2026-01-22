@props([
    'title' => '',
    'subtitle' => '',
    'actions' => null,
])

@php
    $navLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'Orders', 'route' => 'admin.orders.index'],
        ['label' => 'Menu', 'route' => 'admin.menu.index'],
        ['label' => 'Contacts', 'route' => 'admin.contacts.index'],
        ['label' => 'Admin Users', 'route' => 'admin.admins.index'],
    ];
@endphp

<div class="min-h-screen bg-gradient-to-b from-cream to-soft">
    <div class="flex">
        <aside class="hidden lg:flex w-64 shrink-0 flex-col border-r border-border/80 bg-card/80 px-4 py-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 pb-6 border-b border-border/60">
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-forest text-card shadow-sm">
                    <span class="font-display text-lg">BB</span>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink">Bean & Bloom</p>
                    <p class="text-xs text-muted">Admin</p>
                </div>
            </a>
            <nav class="mt-6 flex flex-col gap-1 text-sm font-semibold">
                @foreach ($navLinks as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        class="rounded-xl px-3 py-2 transition hover:bg-soft hover:text-ink focus-ring {{ request()->routeIs($link['route']) || request()->routeIs($link['route'] . '*') ? 'bg-forest text-card shadow-sm' : 'text-muted' }}"
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="sticky top-0 z-40 border-b border-border/70 bg-cream/90 backdrop-blur-md">
                <div class="flex items-center justify-between px-4 py-3">
                    <div class="flex items-center gap-2">
                        <button class="lg:hidden rounded-full border border-border bg-card px-3 py-2 text-sm" data-admin-search-trigger>Menu</button>
                        <div class="hidden sm:flex items-center rounded-full border border-border bg-card px-3 py-2 text-sm text-muted shadow-sm" data-admin-search-trigger>
                            <span class="text-xs">⌘/Ctrl + K</span>
                            <span class="ml-2">Search</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.menu.index') }}" class="hidden md:block">
                            <x-button variant="ghost" class="text-sm">New menu item</x-button>
                        </a>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <x-button type="submit" variant="ghost" class="text-sm">Logout</x-button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="w-full px-4 py-6 lg:px-8">
                <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                        @if ($title)
                            <h1 class="text-3xl font-semibold text-ink">{{ $title }}</h1>
                        @endif
                        @if ($subtitle)
                            <p class="text-sm text-muted">{{ $subtitle }}</p>
                        @endif
                    </div>
                    @if ($actions)
                        <div class="flex flex-wrap gap-2">
                            {{ $actions }}
                        </div>
                    @endif
                </div>

                {{ $slot }}
            </main>
        </div>
    </div>

    <div
        id="admin-search"
        data-url="{{ route('admin.search') }}"
        class="fixed inset-0 z-[70] hidden items-start justify-center bg-black/40 p-4 backdrop-blur-sm"
        aria-hidden="true"
    >
        <div class="mt-20 w-full max-w-2xl rounded-2xl bg-card p-4 shadow-2xl">
            <div class="flex items-center gap-2 rounded-xl border border-border bg-cream px-3 py-2">
                <input type="search" id="admin-search-input" class="w-full bg-transparent text-sm text-ink focus:outline-none" placeholder="Search orders by code/customer or menu items by name">
                <button type="button" class="text-muted hover:text-ink" data-admin-search-close aria-label="Close search">✕</button>
            </div>
            <div id="admin-search-results" class="mt-3 max-h-72 overflow-y-auto space-y-2 text-sm text-ink"></div>
            <p class="mt-2 text-xs text-muted">Hit Enter to navigate, Esc to close.</p>
        </div>
    </div>
</div>
