@extends('layouts.app')

@section('title', 'Order ' . $order->code . ' | Bean & Bloom Admin')

@section('content')
    <x-admin-shell title="Order #{{ $order->code }}" subtitle="Pickup {{ optional($order->pickup_time)->format('M d, g:i a') }}">
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach (['paid' => 'Paid', 'preparing' => 'Preparing', 'ready' => 'Ready', 'completed' => 'Completed', 'cancelled' => 'Cancel'] as $status => $label)
                <form action="{{ route('admin.orders.update_status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $status }}">
                    <x-button type="submit" variant="{{ $status === 'cancelled' ? 'ghost' : 'secondary' }}" class="text-sm {{ $order->status === $status ? 'opacity-100' : 'opacity-80' }}">
                        {{ $label }}
                    </x-button>
                </form>
            @endforeach
            <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-forest hover:underline ml-auto">Back to list</a>
        </div>

        <x-card class="p-6 space-y-3">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <p class="text-xs uppercase tracking-[0.08em] text-muted">Customer</p>
                    <p class="text-lg font-semibold text-ink">{{ $order->customer_name }}</p>
                    <p class="text-sm text-muted">{{ $order->email }}</p>
                    @if ($order->phone)
                        <p class="text-sm text-muted">{{ $order->phone }}</p>
                    @endif
                </div>
                <div class="space-y-1">
                    <p class="text-xs uppercase tracking-[0.08em] text-muted">Status</p>
                    <p class="text-lg font-semibold text-ink">{{ ucfirst($order->status) }}</p>
                    <p class="text-sm text-muted">Total ${{ number_format($order->total, 2) }}</p>
                </div>
            </div>
            @if ($order->notes)
                <div class="rounded-xl bg-soft px-4 py-3 text-sm text-muted">
                    <span class="font-semibold text-ink">Notes:</span> {{ $order->notes }}
                </div>
            @endif
        </x-card>

        <x-card class="p-6 space-y-3 mt-4">
            <h2 class="text-xl font-semibold text-ink">Timeline</h2>
            <div class="space-y-2 text-sm text-muted">
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-forest"></span>
                    <span>Placed {{ $order->created_at->format('M d, g:i a') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-amber-500"></span>
                    <span>Current status: {{ ucfirst($order->status) }}</span>
                </div>
            </div>
        </x-card>

        <x-card class="p-6 space-y-3 mt-4">
            <h2 class="text-xl font-semibold text-ink">Items</h2>
            <div class="space-y-3">
                @foreach ($order->items as $item)
                    <div class="flex items-center justify-between rounded-xl border border-border bg-card px-4 py-3">
                        <div>
                            <p class="text-sm font-semibold text-ink">{{ $item->item_name }}</p>
                            <p class="text-xs text-muted">Qty {{ $item->quantity }} • ${{ number_format($item->unit_price, 2) }}</p>
                        </div>
                        <div class="text-sm font-semibold text-ink">${{ number_format($item->line_total, 2) }}</div>
                    </div>
                @endforeach
            </div>
        </x-card>

        <div id="order-feed"
             data-url="{{ route('admin.orders.poll') }}"
             data-last-id="{{ $feed['last_id'] }}"
             data-last-cancel="{{ $feed['last_cancel'] ?? '' }}">
        </div>
    </x-admin-shell>
@endsection
