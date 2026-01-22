@extends('layouts.app')

@section('title', 'Order Pickup | Bean & Bloom')

@section('content')
    <section class="bg-gradient-to-b from-cream to-soft">
        <div class="mx-auto max-w-6xl px-4 py-12">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.08em] text-muted">Order online</p>
                    <h1 class="text-4xl font-semibold text-ink">Pickup in 10 minutes. Choose your time.</h1>
                    <p class="text-muted">Add to cart, select pickup, and checkout—mock Stripe for now.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <div class="rounded-full bg-card px-4 py-2 text-sm font-semibold text-muted">Toast shows after add-to-cart</div>
                </div>
            </div>
            <div class="mt-8 grid gap-8 lg:grid-cols-[1.3fr_0.9fr]">
                <div class="space-y-6">
                    <div class="flex flex-wrap gap-3">
                        <div class="rounded-full border border-border bg-card px-3 py-1.5 text-xs font-semibold text-muted">Hover to preview</div>
                        <div class="rounded-full border border-border bg-card px-3 py-1.5 text-xs font-semibold text-muted">Keyboard friendly</div>
                    </div>

                    @foreach ($categories as $category)
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <h2 class="text-2xl font-semibold text-ink">{{ $category->name }}</h2>
                                <div class="h-px flex-1 bg-border"></div>
                            </div>
                            <div class="grid gap-4 md:grid-cols-2">
                                @foreach ($category->menuItems as $item)
                                    <x-card class="flex h-full flex-col overflow-hidden" data-order-item>
                                        @if ($item->image)
                                            <img src="{{ $item->image }}" alt="{{ $item->name }}" class="h-36 w-full object-cover" loading="lazy">
                                        @endif
                                        <div class="flex flex-1 flex-col gap-3 p-5">
                                            <div class="flex items-start justify-between gap-2">
                                                <div>
                                                    <p class="text-xs uppercase tracking-[0.08em] text-muted">{{ $category->name }}</p>
                                                    <h3 class="text-xl font-semibold text-ink">{{ $item->name }}</h3>
                                                </div>
                                                <span class="rounded-full bg-forest px-3 py-1 text-sm font-semibold text-card shadow-sm">
                                                    ${{ number_format($item->price, 2) }}
                                                </span>
                                            </div>
                                            <p class="text-sm text-muted line-clamp-2">{{ $item->description }}</p>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach (($item->dietary_tags ?? []) as $tag)
                                                    <span class="rounded-full bg-soft px-3 py-1 text-xs font-semibold text-forest shadow-sm">{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                            <div class="mt-auto pt-2">
                                                <x-button
                                                    class="w-full justify-center text-sm"
                                                    data-add-to-cart
                                                    data-id="{{ $item->id }}"
                                                    data-name="{{ $item->name }}"
                                                    data-price="{{ number_format($item->price, 2) }}"
                                                    data-tags="{{ implode(',', $item->dietary_tags ?? []) }}"
                                                >
                                                    Add to cart
                                                </x-button>
                                            </div>
                                        </div>
                                    </x-card>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-4">
                    <x-card class="p-6 space-y-4" aria-live="polite">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-muted">Your cart</p>
                                <p class="text-xs text-muted">Toast appears when items are added.</p>
                            </div>
                            <div class="rounded-full bg-card px-3 py-1 text-sm font-semibold text-forest shadow-sm" id="cart-count">
                                0 items
                            </div>
                        </div>
                        <div id="cart-empty" class="flex flex-col items-start gap-2 rounded-xl border border-dashed border-border bg-soft px-4 py-3 text-sm text-muted">
                            Your cart is empty, grab a croissant?
                            <x-button href="#menu-list" variant="ghost" class="text-sm">Browse items</x-button>
                        </div>
                        <div id="cart-items" class="hidden space-y-4"></div>
                        <div class="flex items-center justify-between text-lg font-semibold text-ink">
                            <span>Total</span>
                            <span id="cart-total">$0.00</span>
                        </div>
                    </x-card>

                    <x-card class="p-6 space-y-4">
                        <form action="{{ route('order.store') }}" method="POST" id="checkout-form" class="space-y-4">
                            @csrf
                            <x-form-field label="Name" name="customer_name" required />
                            <x-form-field label="Email" name="email" type="email" required />
                            <x-form-field label="Phone" name="phone" type="tel" placeholder="Optional" />
                            <x-form-field label="Pickup time" name="pickup_time" type="datetime-local" value="{{ $pickupDefault }}" required />
                            <x-form-field label="Notes" name="notes" as="textarea" placeholder="Eg. Extra hot, no lid" />
                            <input type="hidden" name="cart" id="cart-json" value="{{ old('cart', '[]') }}">
                            @if ($errors->first('cart'))
                                <p class="text-sm font-semibold text-red-600">{{ $errors->first('cart') }}</p>
                            @endif
                            <x-button type="submit" class="w-full justify-center">Checkout (mock)</x-button>
                        </form>
                    </x-card>
                </div>
            </div>
        </div>
    </section>
@endsection
