@extends('layouts.app')

@section('title', 'Track Order | Bean & Bloom')

@section('content')
    <section class="bg-gradient-to-b from-cream to-soft">
        <div class="mx-auto max-w-4xl px-4 py-12 space-y-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.08em] text-muted">Order lookup</p>
                    <h1 class="text-3xl font-semibold text-ink">Track or cancel your order</h1>
                    <p class="text-sm text-muted">Enter your order code and email to view status or cancel if needed.</p>
                </div>
                <x-button href="{{ route('order.show') }}" variant="ghost">Start new order</x-button>
            </div>

            <x-card class="p-6 space-y-4">
                <form action="{{ route('order.track') }}" method="POST" class="space-y-3">
                    @csrf
                    <x-form-field label="Order code" name="code" required placeholder="e.g. BB12345" />
                    <x-form-field label="Email used on order" name="email" type="email" required />
                    <x-button type="submit" class="justify-center w-full">Find order</x-button>
                </form>
            </x-card>

            @isset($order)
                <x-card class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.08em] text-muted">Order</p>
                            <h2 class="text-2xl font-semibold text-ink">#{{ $order->code }}</h2>
                            <p class="text-sm text-muted">Pickup {{ optional($order->pickup_time)->format('M d, g:i a') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-sm font-semibold
                            @if($order->status === 'paid') bg-soft text-forest
                            @elseif($order->status === 'cancelled') bg-red-100 text-red-700
                            @elseif($order->status === 'ready') bg-forest text-card
                            @else bg-card text-muted border border-border @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                    <div class="space-y-2">
                        @foreach ($order->items as $item)
                            <div class="flex items-center justify-between rounded-lg border border-border bg-card px-4 py-2">
                                <div>
                                    <p class="text-sm font-semibold text-ink">{{ $item->item_name }}</p>
                                    <p class="text-xs text-muted">Qty {{ $item->quantity }} • ${{ number_format($item->unit_price, 2) }}</p>
                                </div>
                                <div class="text-sm font-semibold text-ink">${{ number_format($item->line_total, 2) }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <p class="text-sm font-semibold text-ink">Total</p>
                        <p class="text-lg font-semibold text-ink">${{ number_format($order->total, 2) }}</p>
                    </div>
                    @if ($order->status !== 'cancelled' && $order->status !== 'completed')
                        <form action="{{ route('order.cancel') }}" method="POST" class="pt-3">
                            @csrf
                            <input type="hidden" name="code" value="{{ $order->code }}">
                            <input type="hidden" name="email" value="{{ request('email') }}">
                            <x-button type="submit" variant="ghost" class="justify-center w-full text-sm">Cancel this order</x-button>
                        </form>
                    @endif
                </x-card>
            @endisset
        </div>
    </section>
@endsection
