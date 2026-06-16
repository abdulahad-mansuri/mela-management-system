<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\Mela;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Shop::with('mela');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('shop_name', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('mela_id')) {
            $query->where('mela_id', $request->input('mela_id'));
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        $shops = $query->orderBy('id', 'desc')->paginate(10);
        $melas = Mela::all();

        return view('shop.index', compact('shops', 'melas'));
    }

    public function create()
    {
        $melas = Mela::all();
        return view('shop.create', compact('melas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'address' => 'nullable|string',
            'rent_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:paid,pending,partial',
            'mela_id' => 'required|exists:melas,id',
            'category' => 'required|string|max:255',
        ]);

        Shop::create($validated);

        return redirect()->route('shops.index')->with('success', 'Shop allocated successfully.');
    }

    public function edit(Shop $shop)
    {
        $melas = Mela::all();
        return view('shop.edit', compact('shop', 'melas'));
    }

    public function update(Request $request, Shop $shop)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'mobile' => 'required|string|max:20',
            'address' => 'nullable|string',
            'rent_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:paid,pending,partial',
            'mela_id' => 'required|exists:melas,id',
            'category' => 'required|string|max:255',
        ]);

        $shop->update($validated);

        return redirect()->route('shops.index')->with('success', 'Shop details updated successfully.');
    }

    public function destroy(Shop $shop)
    {
        $shop->delete();
        return redirect()->route('shops.index')->with('success', 'Shop record deleted successfully.');
    }
}
