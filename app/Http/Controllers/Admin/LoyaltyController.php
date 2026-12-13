<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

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

        $newStatus = $request->status;

        $errorMessage = DB::transaction(function () use ($id, $newStatus) {
            $redemption = DB::table('reward_redemptions')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (! $redemption) {
                return 'Permintaan penukaran reward tidak ditemukan.';
            }

            $allowed = match ($redemption->status) {
                'pending' => ['approved', 'cancelled'],
                'approved' => ['completed', 'cancelled'],
                default => [],
            };

            if (! in_array($newStatus, $allowed, true)) {
                return 'Status penukaran reward sudah final atau transisi tidak diizinkan.';
            }

            DB::table('reward_redemptions')
                ->where('id', $redemption->id)
                ->update([
                    'status' => $newStatus,
                    'processed_by' => Auth::id(),
                    'updated_at' => now(),
                ]);

            if ($newStatus === 'cancelled') {
                DB::table('loyalty_accounts')
                    ->where('id', $redemption->loyalty_account_id)
                    ->increment('points_balance', (int) $redemption->points_spent);

                DB::table('rewards')
                    ->where('id', $redemption->reward_id)
                    ->increment('stock', 1);

                $rewardName = DB::table('rewards')
                    ->where('id', $redemption->reward_id)
                    ->value('name');

                DB::table('loyalty_transactions')->insert([
                    'loyalty_account_id' => $redemption->loyalty_account_id,
                    'reward_redemption_id' => $redemption->id,
                    'points' => (int) $redemption->points_spent,
                    'type' => 'adjusment',
                    'description' => 'Pengembalian poin penukaran reward dibatalkan' . ($rewardName ? ": {$rewardName}" : ''),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return null;
        });

        if ($errorMessage !== null) {
            return back()->withErrors(['status' => $errorMessage]);
        }

        return back()->with('success', 'Status penukaran reward berhasil diperbarui.');
    }

    public function storeReward(Request $request): RedirectResponse
    {
        $request->merge(['_reward_form' => 'create']);
        $validated = $this->validateReward($request);

        $rewardType = $validated['reward_type'] ?? 'product';

        Reward::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'reward_type' => $rewardType,
            'discount_type' => $rewardType === 'voucher' ? ($validated['discount_type'] ?? 'fixed') : null,
            'discount_value' => $rewardType === 'voucher' ? $validated['discount_value'] : null,
            'points_required' => $validated['points_required'],
            'stock' => $validated['stock'],
            'image' => $this->resolveUploadedRewardImage($request),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.loyalty.index')
            ->with('success', 'Reward baru berhasil ditambahkan.');
    }

    public function updateReward(Request $request, Reward $reward): RedirectResponse
    {
        $request->merge([
            '_reward_form' => 'edit',
            '_reward_edit_id' => $reward->id,
        ]);
        $validated = $this->validateReward($request);

        $imagePath = $reward->image;
        if ($request->hasFile('image_file')) {
            $this->deleteManagedRewardImage($reward->image);
            $imagePath = $this->storeRewardImage($request->file('image_file'));
        } elseif (! empty($validated['image_url'])) {
            if ($validated['image_url'] !== $reward->image) {
                $this->deleteManagedRewardImage($reward->image);
            }
            $imagePath = $validated['image_url'];
        } elseif ($request->boolean('remove_image')) {
            $this->deleteManagedRewardImage($reward->image);
            $imagePath = null;
        }

        $rewardType = $validated['reward_type'] ?? 'product';

        $reward->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'reward_type' => $rewardType,
            'discount_type' => $rewardType === 'voucher' ? ($validated['discount_type'] ?? 'fixed') : null,
            'discount_value' => $rewardType === 'voucher' ? $validated['discount_value'] : null,
            'points_required' => $validated['points_required'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.loyalty.index')
            ->with('success', 'Data reward berhasil diperbarui.');
    }

    public function toggleReward(Reward $reward): RedirectResponse
    {
        $reward->update([
            'is_active' => ! $reward->is_active,
        ]);

        return redirect()
            ->route('admin.loyalty.index')
            ->with('success', 'Status reward berhasil diperbarui.');
    }

    public function destroyReward(Reward $reward): RedirectResponse
    {
        if ($reward->redemptions()->exists()) {
            return redirect()
                ->route('admin.loyalty.index')
                ->with('error', "Reward \"{$reward->name}\" tidak dapat dihapus karena sudah pernah ditukar pelanggan. Nonaktifkan saja jika tidak ingin ditawarkan.");
        }

        $this->deleteManagedRewardImage($reward->image);
        $reward->delete();

        return redirect()
            ->route('admin.loyalty.index')
            ->with('success', "Reward \"{$reward->name}\" berhasil dihapus.");
    }

    /**
     * @return array<string, mixed>
     */
    private function validateReward(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'reward_type' => ['nullable', 'in:product,voucher'],
            'discount_type' => ['required_if:reward_type,voucher', 'nullable', 'in:fixed,percentage'],
            'discount_value' => ['required_if:reward_type,voucher', 'nullable', 'numeric', 'min:1'],
            'points_required' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'image_url' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama reward wajib diisi.',
            'discount_type.required_if' => 'Jenis potongan voucher wajib dipilih.',
            'discount_value.required_if' => 'Nilai potongan voucher wajib diisi.',
            'discount_value.min' => 'Nilai potongan voucher minimal 1.',
            'points_required.required' => 'Jumlah poin reward wajib diisi.',
            'points_required.min' => 'Jumlah poin minimal 1.',
            'stock.required' => 'Stok reward wajib diisi.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'image_file.image' => 'File gambar reward harus berupa gambar yang valid.',
            'image_file.max' => 'Ukuran gambar reward maksimal 2 MB.',
        ]);

        if (($validated['reward_type'] ?? 'product') === 'voucher'
            && ($validated['discount_type'] ?? null) === 'percentage'
            && (float) ($validated['discount_value'] ?? 0) > 100) {
            throw ValidationException::withMessages([
                'discount_value' => 'Diskon persentase voucher maksimal 100%.',
            ]);
        }

        return $validated;
    }

    private function resolveUploadedRewardImage(Request $request): ?string
    {
        if ($request->hasFile('image_file')) {
            return $this->storeRewardImage($request->file('image_file'));
        }

        $imageUrl = trim((string) $request->input('image_url', ''));

        return $imageUrl !== '' ? $imageUrl : null;
    }

    private function storeRewardImage(UploadedFile $file): string
    {
        $directory = public_path('uploads/rewards');
        File::ensureDirectoryExists($directory);

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::uuid()->toString() . '.' . strtolower($extension);
        $file->move($directory, $filename);

        return 'uploads/rewards/' . $filename;
    }

    private function deleteManagedRewardImage(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'uploads/rewards/')) {
            $fullPath = public_path($imagePath);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
