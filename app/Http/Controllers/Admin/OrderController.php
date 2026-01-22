<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'open');
        $query = Order::withCount('items');

        if ($status === 'open') {
            $query->whereIn('status', ['paid', 'preparing', 'ready']);
        } elseif ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $orders = $query->orderByDesc('created_at')->paginate(15);

        $latestOrder = Order::latest('id')->first();
        $latestCancelled = Order::where('status', 'cancelled')->latest('updated_at')->first();

        return view('admin.orders.index', [
            'orders' => $orders,
            'feed' => [
                'last_id' => $latestOrder?->id ?? 0,
                'last_cancel' => $latestCancelled?->updated_at?->toIso8601String(),
            ],
            'currentStatus' => $status,
        ]);
    }

    public function show(Order $order)
    {
        $order->load('items');

        $latestOrder = Order::latest('id')->first();
        $latestCancelled = Order::where('status', 'cancelled')->latest('updated_at')->first();

        return view('admin.orders.show', [
            'order' => $order,
            'feed' => [
                'last_id' => $latestOrder?->id ?? 0,
                'last_cancel' => $latestCancelled?->updated_at?->toIso8601String(),
            ],
        ]);
    }

    public function poll(Request $request)
    {
        $lastId = (int) $request->query('last_id', 0);
        $lastCancel = $request->query('last_cancel');

        $latestOrder = Order::latest('id')->first();
        $latestCancelled = Order::where('status', 'cancelled')->latest('updated_at')->first();

        $newOrders = Order::with('items')
            ->where('id', '>', $lastId)
            ->orderBy('id')
            ->take(5)
            ->get();

        $recentCancelled = Order::where('status', 'cancelled')
            ->when($lastCancel, function ($query) use ($lastCancel) {
                $query->where('updated_at', '>', Carbon::parse($lastCancel));
            })
            ->orderBy('updated_at')
            ->take(5)
            ->get();

        return response()->json([
            'latest_id' => $latestOrder?->id ?? $lastId,
            'latest_cancel' => $latestCancelled?->updated_at?->toIso8601String(),
            'new_orders' => $newOrders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'code' => $order->code,
                    'customer_name' => $order->customer_name,
                    'pickup_time' => $order->pickup_time?->toIso8601String(),
                    'total' => $order->total,
                    'status' => $order->status,
                ];
            }),
            'cancelled' => $recentCancelled->map(function ($order) {
                return [
                    'id' => $order->id,
                    'code' => $order->code,
                    'customer_name' => $order->customer_name,
                    'updated_at' => $order->updated_at?->toIso8601String(),
                ];
            }),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:paid,preparing,ready,cancelled,completed'],
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('status', 'Order status updated.');
    }
}
