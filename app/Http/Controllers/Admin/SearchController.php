<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $query = trim($request->query('q', ''));

        if (strlen($query) < 2) {
            return response()->json(['orders' => [], 'menu' => []]);
        }

        $orders = Order::select('id', 'code', 'customer_name', 'status')
            ->where('code', 'like', '%' . $query . '%')
            ->orWhere('customer_name', 'like', '%' . $query . '%')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(fn ($order) => [
                'type' => 'order',
                'label' => "{$order->code} — {$order->customer_name}",
                'status' => $order->status,
                'url' => route('admin.orders.show', $order),
            ]);

        $menu = MenuItem::select('id', 'name', 'slug')
            ->where('name', 'like', '%' . $query . '%')
            ->orderBy('name')
            ->take(5)
            ->get()
            ->map(fn ($item) => [
                'type' => 'menu',
                'label' => $item->name,
                'url' => route('admin.menu.index') . '#item-' . $item->id,
            ]);

        return response()->json([
            'orders' => $orders,
            'menu' => $menu,
        ]);
    }
}
