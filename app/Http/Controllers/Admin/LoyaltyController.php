<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class LoyaltyController extends Controller
{
    public function index()
    {
        $accounts = DB::table('loyalty_accounts')
            ->join('users', 'loyalty_accounts.user_id', '=', 'users.id')
            ->select('loyalty_accounts.*', 'users.name', 'users.email')
            ->orderByDesc('loyalty_accounts.points_balance')
            ->get();

        $redemptions = DB::table('reward_redemptions')
            ->join('loyalty_accounts', 'reward_redemptions.loyalty_account_id', '=', 'loyalty_accounts.id')
            ->join('users', 'loyalty_accounts.user_id', '=', 'users.id')
            ->join('rewards', 'reward_redemptions.reward_id', '=', 'rewards.id')
            ->select('reward_redemptions.*', 'users.name', 'rewards.name as reward_name')
            ->latest('reward_redemptions.created_at')
            ->get();

        $totalPoints = DB::table('loyalty_accounts')->sum('points_balance');

        $memberCount = DB::table('loyalty_accounts')->count();

        $monthlyRedemptions = DB::table('reward_redemptions')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $activeRewards = DB::table('rewards')
            ->where('is_active', true)
            ->count();

        $settings = DB::table('loyalty_settings')->first();

        $rewards = DB::table('rewards')
            ->orderByDesc('created_at')
            ->get();

        $transactions = DB::table('loyalty_transactions')
            ->join('loyalty_accounts', 'loyalty_transactions.loyalty_account_id', '=', 'loyalty_accounts.id')
            ->join('users', 'loyalty_accounts.user_id', '=', 'users.id')
            ->select(
                'loyalty_transactions.*',
                'users.name',
                'users.email'
            )
            ->latest('loyalty_transactions.created_at')
            ->limit(10)
            ->get();

        return view('admin.loyalty.index', compact(
            'accounts',
            'redemptions',
            'totalPoints',
            'memberCount',
            'monthlyRedemptions',
            'activeRewards',
            'settings',
            'rewards',
            'transactions'
        ));
    }


public function updateSettings(Request $request)
{
    $validated = $request->validate([
        'minimum_purchase' => 'required|integer|min:1',
        'points_earned' => 'required|integer|min:1',
        'is_active' => 'nullable|boolean',
    ]);

    DB::table('loyalty_settings')->updateOrInsert(
        ['id' => 1],
        [
            'minimum_purchase' => $validated['minimum_purchase'],
            'points_earned' => $validated['points_earned'],
            'is_active' => $request->boolean('is_active'),
            'updated_at' => now(),
            'created_at' => now(),
        ]
    );

    return redirect()
        ->route('admin.loyalty.index')
        ->with('success', 'Pengaturan skema poin berhasil diperbarui.');
}


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,completed,cancelled',
        ]);

        DB::table('reward_redemptions')
            ->where('id', $id)
            ->update([
                'status' => $request->status,
                'processed_by' => Auth::id(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Status penukaran reward berhasil diperbarui.');
    }
}
