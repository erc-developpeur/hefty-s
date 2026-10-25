<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Order::whereDate('created_at', today())
            ->where('status', '!=', OrderStatus::Cancelled);

        return view('admin.dashboard', [
            'revenueToday' => (clone $today)->sum('total'),
            'ordersToday' => (clone $today)->count(),
            'pendingOrders' => Order::where('status', OrderStatus::Pending)->count(),
            'unreadMessages' => ContactMessage::whereNull('read_at')->count(),
            'unavailableProducts' => Product::where('is_available', false)->count(),
            'latestOrders' => Order::latest()->take(8)->get(),
        ]);
    }
}
