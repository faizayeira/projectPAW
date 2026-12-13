<?php

namespace App\Http\Controllers;

use App\Services\LoyaltyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoyaltyController extends Controller
{
    public function __construct(
        private readonly LoyaltyService $loyaltyService
    ) {
    }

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

        $redemptions = DB::table('reward_redemptions')
            ->join('rewards', 'reward_redemptions.reward_id', '=', 'rewards.id')
            ->where('reward_redemptions.loyalty_account_id', $account->id)
            ->select(
                'reward_redemptions.*',
                'rewards.name as reward_name',
                'rewards.reward_type',
                'rewards.discount_type',
                'rewards.discount_value'
            )
            ->latest('reward_redemptions.created_at')
            ->limit(10)
            ->get();

        $transactions = DB::table('loyalty_transactions')
            ->where('loyalty_account_id', $account->id)
            ->latest()
            ->take(10)
            ->get();

        $totalEarned = (int) DB::table('loyalty_transactions')
            ->where('loyalty_account_id', $account->id)
            ->where('type', 'earn')
            ->sum('points');

        $netRedeemed = (int) DB::table('loyalty_transactions')
            ->where('loyalty_account_id', $account->id)
            ->where(function ($query) {
                $query->where('type', 'redeem')
                    ->orWhere(function ($subQuery) {
                        $subQuery->where('type', 'adjusment')
                            ->whereNotNull('reward_redemption_id');
                    });
            })
            ->sum('points');

        $totalRedeemed = abs(min(0, $netRedeemed));
        $loyaltySettings = $this->loyaltyService->getSettings();

        return view('loyalty.index', compact(
            'account',
            'rewards',
            'redemptions',
            'transactions',
            'totalEarned',
            'totalRedeemed',
            'loyaltySettings'
        ));
    }

    public function redeem($id)
    {
        $isVoucher = DB::transaction(function () use ($id) {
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

            $isVoucherReward = ($reward->reward_type ?? 'product') === 'voucher'
                && (float) ($reward->discount_value ?? 0) > 0;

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
                'status' => $isVoucherReward ? 'approved' : 'pending',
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

            return $isVoucherReward;
        });

        $message = $isVoucher
            ? 'Voucher berhasil ditukar dan langsung aktif untuk dipakai di halaman Checkout.'
            : 'Permintaan penukaran reward berhasil dikirim.';

        return redirect()->route('loyalty.index')
            ->with('success', $message);
    }
}
