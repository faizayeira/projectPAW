<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the product management page for admin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedCategory = (string) $request->query('category', 'all');
        $status = (string) $request->query('status', 'all');

        $query = Product::query()->with('category');

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%");
            });
        }

        if ($selectedCategory !== 'all' && ctype_digit($selectedCategory)) {
            $query->where('category_id', (int) $selectedCategory);
        } else {
            $selectedCategory = 'all';
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } else {
            $status = 'all';
        }

        $products = $query
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get();

        $totalProducts = Product::count();
        $activeProducts = Product::where('is_active', true)->count();
        $lowStockProducts = Product::where('stock', '<=', 5)->count();
        $totalStock = (int) Product::sum('stock');

        return view('admin.manajemen_produk', compact(
            'products',
            'categories',
            'search',
            'selectedCategory',
            'status',
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'totalStock',
        ));
    }

    /**
     * Store a newly created product.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge(['_modal' => 'create']);

        $validated = $this->validateProduct($request);
        $imagePath = $this->resolveUploadedImage($request);

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'composition' => $validated['composition'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk baru berhasil ditambahkan.');
    }

    /**
     * Update an existing product.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->merge([
            '_modal' => 'edit',
            '_edit_id' => $product->id,
        ]);

        $validated = $this->validateProduct($request);
        $imagePath = $product->image;

        if ($request->hasFile('image_file')) {
            $this->deleteLocalImageIfManaged($product->image);
            $imagePath = $this->storeUploadedFile($request->file('image_file'));
        } elseif (! empty($validated['image_url'])) {
            if ($validated['image_url'] !== $product->image) {
                $this->deleteLocalImageIfManaged($product->image);
            }
            $imagePath = $validated['image_url'];
        } elseif ($request->boolean('remove_image')) {
            $this->deleteLocalImageIfManaged($product->image);
            $imagePath = null;
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'composition' => $validated['composition'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imagePath,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Remove a product if not referenced by cart items or stock reservations.
     */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->cartItems()->exists() || $product->stockReservations()->exists()) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', "Produk \"{$product->name}\" tidak dapat dihapus karena masih ada di keranjang atau reservasi stok. Non-aktifkan saja jika tidak ingin dijual.");
        }

        $this->deleteLocalImageIfManaged($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Produk \"{$product->name}\" berhasil dihapus.");
    }

    /**
     * Validate product create/update request.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:3000'],
            'composition' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ], [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 150 karakter.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa bilangan bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'composition.max' => 'Komposisi maksimal 500 karakter.',
            'image_file.image' => 'File gambar harus berupa gambar yang valid.',
            'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    private function resolveUploadedImage(Request $request): ?string
    {
        if ($request->hasFile('image_file')) {
            return $this->storeUploadedFile($request->file('image_file'));
        }

        $imageUrl = trim((string) $request->input('image_url', ''));

        return $imageUrl !== '' ? $imageUrl : null;
    }

    private function storeUploadedFile(UploadedFile $file): string
    {
        $directory = public_path('uploads/products');
        File::ensureDirectoryExists($directory);

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = Str::uuid()->toString() . '.' . strtolower($extension);
        $file->move($directory, $filename);

        return 'uploads/products/' . $filename;
    }

    private function deleteLocalImageIfManaged(?string $imagePath): void
    {
        if ($imagePath && str_starts_with($imagePath, 'uploads/products/')) {
            $fullPath = public_path($imagePath);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
