<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function show()
    {
        $categories = Category::with(['menuItems' => function ($query) {
            $query->where('is_active', true)
                ->orderBy('is_featured', 'desc')
                ->orderBy('name');
        }])
            ->whereHas('menuItems', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('display_order')
            ->get();

        $pickupDefault = now()->addMinutes(20)->format('Y-m-d\TH:i');

        return view('order', [
            'categories' => $categories,
            'pickupDefault' => $pickupDefault,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'pickup_time' => ['required', 'date', 'after:' . now()->subMinutes(1)->format('Y-m-d H:i:s')],
            'notes' => ['nullable', 'string', 'max:500'],
            'cart' => ['required', 'string'],
        ]);

        $pickupTime = Carbon::parse($validated['pickup_time']);
        if ($pickupTime->lt(now()->addMinutes(5))) {
            return back()
                ->withInput()
                ->withErrors(['pickup_time' => 'Pickup time must be at least 5 minutes from now.']);
        }

        $cartItems = json_decode($validated['cart'], true);

        if (!is_array($cartItems) || count($cartItems) === 0) {
            return back()->withInput()->withErrors(['cart' => 'Add at least one item to your order.']);
        }

        $cartCollection = collect($cartItems)->map(function ($item) {
            return [
                'id' => (int) ($item['id'] ?? 0),
                'quantity' => max(1, (int) ($item['quantity'] ?? 1)),
            ];
        });

        $menuItems = MenuItem::where('is_active', true)
            ->whereIn('id', $cartCollection->pluck('id'))
            ->get()
            ->keyBy('id');

        $lines = [];
        $total = 0;

        foreach ($cartCollection as $line) {
            $menuItem = $menuItems->get($line['id']);
            if (!$menuItem) {
                continue;
            }

            $unitPrice = (float) $menuItem->price;
            $lineTotal = $unitPrice * $line['quantity'];

            $lines[] = [
                'menu_item_id' => $menuItem->id,
                'item_name' => $menuItem->name,
                'quantity' => $line['quantity'],
                'unit_price' => $unitPrice,
                'line_total' => $lineTotal,
                'dietary_tags' => $menuItem->dietary_tags,
            ];

            $total += $lineTotal;
        }

        if ($total <= 0 || empty($lines)) {
            return back()->withInput()->withErrors([
                'cart' => 'We could not process your cart. Please add items again.',
            ]);
        }

        $order = DB::transaction(function () use ($validated, $pickupTime, $total, $lines) {
            $order = Order::create([
                'code' => $this->generateCode(),
                'customer_name' => $validated['customer_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'pickup_time' => $pickupTime,
                'status' => 'paid',
                'total' => $total,
                'notes' => $validated['notes'] ?? null,
                'meta' => [
                    'source' => 'web',
                ],
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);
            }

            return $order;
        });

        return redirect()
            ->route('order.show')
            ->with('status', "Order #{$order->code} confirmed. We'll have it ready for " . $pickupTime->format('g:i a') . '.');
    }

    public function trackForm()
    {
        return view('order-track');
    }

    public function track(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
            'email' => ['required', 'email'],
        ]);

        $order = Order::with('items')
            ->where('code', strtoupper($validated['code']))
            ->where('email', $validated['email'])
            ->first();

        if (!$order) {
            return back()->withInput()->withErrors(['code' => 'We could not find an order with that code and email.']);
        }

        return view('order-track', [
            'order' => $order,
        ])->withInput();
    }

    public function cancel(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
            'email' => ['required', 'email'],
        ]);

        $order = Order::where('code', strtoupper($validated['code']))
            ->where('email', $validated['email'])
            ->first();

        if (!$order) {
            return back()->withErrors(['code' => 'We could not find that order.']);
        }

        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->withErrors(['code' => 'This order can no longer be cancelled.']);
        }

        $order->update(['status' => 'cancelled']);

        return redirect()->route('order.track.form')->with('status', 'Your order has been cancelled.');
    }

    protected function generateCode(): string
    {
        do {
            $code = 'BB' . Str::upper(Str::random(5));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
