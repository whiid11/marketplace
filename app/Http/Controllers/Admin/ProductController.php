<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');

        $query = Product::with(['seller', 'store', 'categoryModel'])->latest();

        if ($status !== 'all' && in_array($status, ProductStatus::values(), true)) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->paginate(15)->withQueryString();

        $counts = Product::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.products.index', compact('products', 'status', 'counts'));
    }

    public function approve(Product $product)
    {
        $product->update([
            'status' => ProductStatus::APPROVED->value,
            'rejection_reason' => null,
        ]);

        return redirect()->back()->with('success', "Produk \"{$product->name}\" telah disetujui dan tayang di katalog.");
    }

    public function reject(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $product->update([
            'status' => ProductStatus::REJECTED->value,
            'rejection_reason' => $validated['rejection_reason'] ?: 'Produk tidak memenuhi standar katalog Arkana Marketplace.',
        ]);

        return redirect()->back()->with('success', "Produk \"{$product->name}\" telah ditolak.");
    }

    public function toggleFeatured(Product $product)
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        return redirect()->back()->with('success', 'Status produk unggulan berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
