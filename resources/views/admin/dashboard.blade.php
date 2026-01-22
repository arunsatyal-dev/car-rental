@extends('layouts.app')

@section('title', 'Admin Dashboard | Bean & Bloom')

@section('content')
    <x-admin-shell title="Dashboard" subtitle="Live view of orders, revenue, and messages">
        <div class="grid gap-4 md:grid-cols-4">
            <x-card class="p-5 space-y-2">
                <p class="text-xs uppercase tracking-[0.08em] text-muted">Orders today</p>
                <p class="text-3xl font-semibold text-ink">{{ $metrics['orders_today'] }}</p>
            </x-card>
            <x-card class="p-5 space-y-2">
                <p class="text-xs uppercase tracking-[0.08em] text-muted">Revenue today</p>
                <p class="text-3xl font-semibold text-ink">${{ number_format($metrics['revenue_today'], 2) }}</p>
            </x-card>
            <x-card class="p-5 space-y-2">
                <p class="text-xs uppercase tracking-[0.08em] text-muted">Open messages</p>
                <p class="text-3xl font-semibold text-ink">{{ $metrics['open_messages'] }}</p>
            </x-card>
            <x-card class="p-5 space-y-2">
                <p class="text-xs uppercase tracking-[0.08em] text-muted">Menu items</p>
                <p class="text-3xl font-semibold text-ink">{{ $metrics['menu_count'] }}</p>
            </x-card>
        </div>

        <x-card class="p-6 space-y-4 mt-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-ink">Recent orders</h2>
                <a href="{{ route('order.show') }}" class="text-sm font-semibold text-forest hover:underline">View storefront</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-[0.08em] text-muted">
                        <tr>
                            <th class="px-3 py-2">Code</th>
                            <th class="px-3 py-2">Customer</th>
                            <th class="px-3 py-2">Pickup</th>
                            <th class="px-3 py-2">Items</th>
                            <th class="px-3 py-2">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr class="border-t border-border/70">
                                <td class="px-3 py-2 font-semibold text-ink">{{ $order->code }}</td>
                                <td class="px-3 py-2 text-muted">{{ $order->customer_name }}</td>
                                <td class="px-3 py-2 text-muted">{{ $order->pickup_time->format('M d, g:i a') }}</td>
                                <td class="px-3 py-2 text-muted">{{ $order->items->count() }}</td>
                                <td class="px-3 py-2 font-semibold text-ink">${{ number_format($order->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-3 text-muted" colspan="5">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>

        <div id="order-feed"
             data-url="{{ route('admin.orders.poll') }}"
             data-last-id="{{ $feed['last_id'] }}"
             data-last-cancel="{{ $feed['last_cancel'] ?? '' }}">
        </div>
    </x-admin-shell>
@endsection
