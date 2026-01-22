@extends('layouts.app')

@section('title', 'Orders | Bean & Bloom Admin')

@section('content')
    <x-admin-shell title="Orders" subtitle="Track and act on live orders with filters and real-time alerts">
        <x-card class="p-4 space-y-3">
            @php
                $statuses = [
                    'open' => 'Open',
                    'paid' => 'Paid',
                    'preparing' => 'Preparing',
                    'ready' => 'Ready',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                    'all' => 'All',
                ];
            @endphp
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <div class="flex flex-wrap gap-2">
                    @foreach ($statuses as $key => $label)
                        <button name="status" value="{{ $key }}" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ ($currentStatus ?? 'open') === $key ? 'bg-forest text-card shadow-sm' : 'bg-card text-muted border border-border' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
                <div class="ml-auto flex items-center gap-2">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search code or customer" class="w-56 rounded-full border border-border bg-card px-3 py-2 text-sm text-ink focus:border-forest focus:ring-2 focus:ring-forest/60">
                    <x-button type="submit" variant="ghost" class="text-sm">Filter</x-button>
                </div>
            </form>
        </x-card>

        <x-card class="mt-4 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-ink">Orders</h2>
                <a href="{{ route('order.show') }}" class="text-sm font-semibold text-forest hover:underline">View storefront</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-[0.08em] text-muted">
                        <tr>
                            <th class="px-3 py-2">Code</th>
                            <th class="px-3 py-2">Customer</th>
                            <th class="px-3 py-2">Status</th>
                            <th class="px-3 py-2">Pickup</th>
                            <th class="px-3 py-2">Items</th>
                            <th class="px-3 py-2">Total</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr class="border-t border-border/70 hover:bg-soft/50">
                                <td class="px-3 py-2 font-semibold text-ink">{{ $order->code }}</td>
                                <td class="px-3 py-2 text-muted">{{ $order->customer_name }}</td>
                                <td class="px-3 py-2">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                                        @if($order->status === 'paid') bg-soft text-forest
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                                        @elseif($order->status === 'ready') bg-forest text-card
                                        @elseif($order->status === 'preparing') bg-amber-100 text-amber-800
                                        @else bg-card text-muted border border-border @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-muted">{{ optional($order->pickup_time)->format('M d, g:i a') }}</td>
                                <td class="px-3 py-2 text-muted">{{ $order->items_count }}</td>
                                <td class="px-3 py-2 font-semibold text-ink">${{ number_format($order->total, 2) }}</td>
                                <td class="px-3 py-2">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-sm font-semibold text-forest hover:underline">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-3 text-muted" colspan="7">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                {{ $orders->withQueryString()->links() }}
            </div>
        </x-card>

        <div id="order-feed"
             data-url="{{ route('admin.orders.poll') }}"
             data-last-id="{{ $feed['last_id'] }}"
             data-last-cancel="{{ $feed['last_cancel'] ?? '' }}">
        </div>
    </x-admin-shell>
@endsection
