<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $status = $request->input('status', 'all');

        $query = Product::with(['categoryModel', 'store'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('seller_id', $user->id))
            ->latest();

        if ($status !== 'all' && in_array($status, ProductStatus::values(), true)) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->paginate(10)->withQueryString();
        $store = $user->store;

        return view('seller.products.index', compact('products', 'status', 'store'));
    }

    public function create()
    {
        $this->authorize('create', Product::class);

        $user = auth()->user();
        if ($user->isSeller() && ! $user->store) {
            return redirect()->route('seller.stores.create')
                ->with('info', 'Buat profil toko Anda terlebih dahulu sebelum menambahkan produk.');
        }

        $categories = Category::active()->orderBy('name')->get();

        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $user = auth()->user();
        if ($user->isSeller() && ! $user->store) {
            return redirect()->route('seller.stores.create')
                ->with('error', 'Anda harus memiliki toko sebelum menambahkan produk.');
        }

        $parsedPrice = Money::parse($request->input('price'));
        $request->merge(['price' => $parsedPrice]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:100', 'max:9999999999'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'weight_grams' => ['nullable', 'integer', 'min:10', 'max:100000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        $category = Category::findOrFail($validated['category_id']);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $status = $user->isAdmin()
            ? ProductStatus::APPROVED->value
            : ProductStatus::PENDING->value;

        Product::create([
            'name' => $validated['name'],
            'slug' => Product::generateUniqueSlug($validated['name']),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
            'weight_grams' => $validated['weight_grams'] ?? 500,
            'category_id' => $category->id,
            'category' => $category->name,
            'image' => $imagePath,
            'user_id' => $user->id,
            'seller_id' => $user->id,
            'store_id' => $user->store?->id,
            'status' => $status,
        ]);

        $message = $status === ProductStatus::PENDING->value
            ? 'Produk berhasil ditambahkan dan sedang menunggu persetujuan admin.'
            : 'Produk berhasil ditambahkan.';

        return redirect()->route('seller.products.index')->with('success', $message);
    }

    public function show(Product $product)
    {
        return redirect()->route('catalog.show', $product);
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        $categories = Category::active()->orderBy('name')->get();

        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $parsedPrice = Money::parse($request->input('price'));
        $request->merge(['price' => $parsedPrice]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:100', 'max:9999999999'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'weight_grams' => ['nullable', 'integer', 'min:10', 'max:100000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        $category = Category::findOrFail($validated['category_id']);

        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $updateData = [
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'quantity' => $validated['quantity'],
            'weight_grams' => $validated['weight_grams'] ?? $product->weight_grams,
            'category_id' => $category->id,
            'category' => $category->name,
            'image' => $imagePath,
            'store_id' => $product->store_id ?: auth()->user()->store?->id,
        ];

        // If a previously rejected product is edited, resubmit for admin moderation
        if ($product->status === ProductStatus::REJECTED->value) {
            $updateData['status'] = ProductStatus::PENDING->value;
            $updateData['rejection_reason'] = null;
        }

        $product->update($updateData);

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
