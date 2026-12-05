<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Statistik berdasarkan data asli database
        $totalRevenue = Payment::where('status', 'paid')
            ->sum('amount');

        $totalOrders = Order::count();

        $totalCustomers = User::where('role', 'customer')
            ->count();

        $totalProducts = Product::where('is_active', true)
            ->count();

        // Grafik penjualan 7 hari terakhir
        $salesChart = collect(range(6, 0))->map(function ($day) {
            $date = Carbon::today()->subDays($day);

            $revenue = Payment::where('status', 'paid')
                ->whereDate('paid_at', $date)
                ->sum('amount');

            return [
                'date' => $date->format('d M'),
                'revenue' => (float) $revenue,
            ];
        });

        // Produk terlaris berdasarkan item dari pesanan yang sudah dibayar
        $topProducts = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('payments', 'orders.id', '=', 'payments.order_id')
            ->where('payments.status', 'paid')
            ->select(
                'order_items.product_name',
                DB::raw('SUM(order_items.quantity) as total_sold')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Lima pesanan terbaru
        $recentOrders = Order::with(['user', 'payment'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalCustomers',
            'totalProducts',
            'salesChart',
            'topProducts',
            'recentOrders'
        ));
    }
}
