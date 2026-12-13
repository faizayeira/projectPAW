<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        // Query pembayaran yang berhasil
        $paymentsQuery = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->where('payments.status', 'paid');

        if ($startDate) {
            $paymentsQuery->whereDate('payments.paid_at', '>=', $startDate);
        }

        if ($endDate) {
            $paymentsQuery->whereDate('payments.paid_at', '<=', $endDate);
        }

        // Statistik penjualan
        $totalRevenue = (clone $paymentsQuery)->sum('payments.amount');

        $totalTransactions = (clone $paymentsQuery)
            ->distinct('orders.id')
            ->count('orders.id');

        // Query item produk terjual
        $itemsQuery = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('payments', 'payments.order_id', '=', 'orders.id')
            ->where('payments.status', 'paid');

        if ($startDate) {
            $itemsQuery->whereDate('payments.paid_at', '>=', $startDate);
        }

        if ($endDate) {
            $itemsQuery->whereDate('payments.paid_at', '<=', $endDate);
        }

        $totalProductsSold = (clone $itemsQuery)
            ->sum('order_items.quantity');

        // Riwayat transaksi
        $transactions = (clone $paymentsQuery)
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'orders.id',
                'orders.order_number',
                'orders.order_status',
                'orders.total_amount',
                'payments.amount',
                'payments.paid_at',
                'users.name as customer_name'
            )
            ->orderByDesc('payments.paid_at')
            ->get();

        return view('admin.reports.sales', compact(
            'totalRevenue',
            'totalTransactions',
            'totalProductsSold',
            'transactions',
            'startDate',
            'endDate'
        ));
    }
}
