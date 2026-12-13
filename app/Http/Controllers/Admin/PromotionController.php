<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::latest()->get();

        $totalPromotions = Promotion::count();
        $activePromotions = Promotion::where('is_active', true)->count();
        $inactivePromotions = Promotion::where('is_active', false)->count();

        return view('admin.promotions.index', compact(
            'promotions',
            'totalPromotions',
            'activePromotions',
            'inactivePromotions'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:promotions,code',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'minimum_order' => 'required|numeric|min:0',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active');

        Promotion::create($validated);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('promotions', 'code')->ignore($promotion->id),
            ],
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'minimum_order' => 'required|numeric|min:0',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['is_active'] = $request->boolean('is_active');

        $promotion->update($validated);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $promotion = Promotion::findOrFail($id);

        $promotion->update([
            'is_active' => ! $promotion->is_active,
        ]);

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Status promo berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);

        if ($promotion->orders()->exists()) {
            return redirect()
                ->route('admin.promotions.index')
                ->with('error', 'Promo tidak dapat dihapus karena sudah digunakan pada pesanan.');
        }

        $promotion->delete();

        return redirect()
            ->route('admin.promotions.index')
            ->with('success', 'Promo berhasil dihapus.');
    }
}
