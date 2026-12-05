<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoyaltyController extends Controller
{
    public function index()
    {
        $account = DB::table('loyalty_accounts')
            ->where('user_id', Auth::id())
            ->first();

        if (!$account) {
            $id = DB::table('loyalty_accounts')->insertGetId([
                'user_id' => Auth::id(),
                'points_balance' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $account = DB::table('loyalty_accounts')->where('id', $id)->first();
        }

        $rewards = DB::table('rewards')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('points_required')
            ->get();

        $transactions = DB::table('loyalty_transactions')
            ->where('loyalty_account_id', $account->id)
            ->latest()
            ->take(10)
            ->get();

        $totalEarned = DB::table('loyalty_transactions')
            ->where('loyalty_account_id', $account->id)
            ->where('points', '>', 0)
            ->sum('points');

        $totalRedeemed = abs(DB::table('loyalty_transactions')
            ->where('loyalty_account_id', $account->id)
            ->where('points', '<', 0)
            ->sum('points'));

        return view('loyalty.index', compact(
            'account',
            'rewards',
            'transactions',
            'totalEarned',
            'totalRedeemed'
        ));
    }

    public function redeem($id)
    {
        DB::transaction(function () use ($id) {
            $account = DB::table('loyalty_accounts')
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->first();

            $reward = DB::table('rewards')
                ->where('id', $id)
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$account || !$reward || $reward->stock < 1) {
                throw ValidationException::withMessages([
                    'reward' => 'Reward tidak tersedia.',
                ]);
            }

            if ($account->points_balance < $reward->points_required) {
                throw ValidationException::withMessages([
                    'reward' => 'Poin kamu belum mencukupi.',
                ]);
            }

            DB::table('loyalty_accounts')
                ->where('id', $account->id)
                ->decrement('points_balance', $reward->points_required);

            DB::table('rewards')
                ->where('id', $reward->id)
                ->decrement('stock');

            $redemptionId = DB::table('reward_redemptions')->insertGetId([
                'loyalty_account_id' => $account->id,
                'reward_id' => $reward->id,
                'points_spent' => $reward->points_required,
                'status' => 'pending',
                'redeemed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('loyalty_transactions')->insert([
                'loyalty_account_id' => $account->id,
                'reward_redemption_id' => $redemptionId,
                'points' => -$reward->points_required,
                'type' => 'redeem',
                'description' => 'Penukaran reward: ' . $reward->name,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('loyalty.index')
            ->with('success', 'Permintaan penukaran reward berhasil dikirim!');
    }
}
