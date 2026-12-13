<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\LoyaltyAccount;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'customer')
            ->with('loyaltyAccount')
            ->withCount('orders')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");

                    if (preg_match('/^OVN-0*(\d+)$/i', trim($search), $matches)) {
                        $q->orWhereHas('loyaltyAccount', fn ($la) => $la->where('id', (int) $matches[1]));
                    }
                });
            })
            ->when($request->sort === 'oldest', function ($query) {
                $query->oldest();
            }, function ($query) {
                $query->latest();
            })
            ->paginate(10)
            ->withQueryString();

        $totalCustomers = User::where('role', 'customer')->count();

        $totalTransactions = Order::whereHas('user', function ($query) {
            $query->where('role', 'customer');
        })->count();

        $totalLoyaltyCards = LoyaltyAccount::whereHas('user', function ($query) {
            $query->where('role', 'customer');
        })->count();

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'totalTransactions',
            'totalLoyaltyCards'
        ));
    }
}
