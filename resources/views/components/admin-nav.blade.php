@php
    $links = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard'],
        ['label' => 'Orders', 'route' => 'admin.orders.index'],
        ['label' => 'Menu', 'route' => 'admin.menu.index'],
        ['label' => 'Contacts', 'route' => 'admin.contacts.index'],
        ['label' => 'Admin Users', 'route' => 'admin.admins.index'],
    ];
@endphp

<div class="border-b border-border/80 bg-card/70">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-2 px-4 py-3 text-sm font-semibold text-muted">
        @foreach ($links as $link)
            <a
                href="{{ route($link['route']) }}"
                class="rounded-full px-3 py-2 transition hover:bg-soft hover:text-ink focus-ring {{ request()->routeIs($link['route']) || request()->routeIs($link['route'] . '*') ? 'bg-forest text-card shadow-sm' : '' }}"
            >
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</div>
