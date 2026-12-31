<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function index()
    {
        $store = auth()->user()->store;

        return view('stores.index', compact('store'));
    }

    public function create()
    {
        if (auth()->user()->store) {
            return redirect()->route('seller.stores.edit', auth()->user()->store)
                ->with('info', 'Anda sudah memiliki toko. Anda dapat memperbarui profil toko di sini.');
        }

        $this->authorize('create', Store::class);

        return view('stores.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Store::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('stores', 'public');
        }

        $store = new Store([
            'name' => $validated['name'],
            'slug' => Store::generateUniqueSlug($validated['name']),
            'description' => $validated['description'] ?? null,
            'city' => $validated['city'],
            'phone' => $validated['phone'] ?? null,
            'logo' => $logoPath,
            'is_active' => true,
        ]);
        $store->user_id = auth()->id();
        $store->save();

        // Attach any existing seller products that didn't have a store_id yet
        auth()->user()->products()->whereNull('store_id')->update(['store_id' => $store->id]);

        return redirect()->route('seller.dashboard')->with('success', 'Toko berhasil dibuat!');
    }

    public function edit(Store $store)
    {
        $this->authorize('update', $store);

        return view('stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        $this->authorize('update', $store);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'city' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        $logoPath = $store->logo;
        if ($request->hasFile('logo')) {
            if ($store->logo && Storage::disk('public')->exists($store->logo)) {
                Storage::disk('public')->delete($store->logo);
            }
            $logoPath = $request->file('logo')->store('stores', 'public');
        }

        $store->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'city' => $validated['city'],
            'phone' => $validated['phone'] ?? null,
            'logo' => $logoPath,
        ]);

        return redirect()->route('seller.dashboard')->with('success', 'Profil toko berhasil diperbarui.');
    }

    public function destroy(Store $store)
    {
        $this->authorize('delete', $store);

        if ($store->logo && Storage::disk('public')->exists($store->logo)) {
            Storage::disk('public')->delete($store->logo);
        }

        $store->delete();

        return redirect()->route('seller.dashboard')->with('success', 'Toko berhasil dihapus.');
    }
}
