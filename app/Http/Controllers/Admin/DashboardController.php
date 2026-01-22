<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $metrics = [
            'orders_today' => Order::whereDate('created_at', $today)->count(),
            'revenue_today' => Order::whereDate('created_at', $today)->sum('total'),
            'open_messages' => ContactMessage::where('is_resolved', false)->count(),
            'menu_count' => MenuItem::count(),
        ];

        $recentOrders = Order::with('items')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $latestOrder = Order::latest('id')->first();
        $latestCancelled = Order::where('status', 'cancelled')->latest('updated_at')->first();

        return view('admin.dashboard', [
            'metrics' => $metrics,
            'recentOrders' => $recentOrders,
            'feed' => [
                'last_id' => $latestOrder?->id ?? 0,
                'last_cancel' => $latestCancelled?->updated_at?->toIso8601String(),
            ],
        ]);
    }
}
