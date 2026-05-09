<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index()
    {
        $promoCodes = PromoCode::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.promo.index', compact('promoCodes'));
    }

    public function create()
    {
        return view('admin.promo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:promo_codes',
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'min_spend' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        PromoCode::create($validated);

        return redirect()->route('admin.promo')->with('success', 'Promo code created successfully.');
    }

    public function edit(PromoCode $promo)
    {
        return view('admin.promo.edit', compact('promo'));
    }

    public function update(Request $request, PromoCode $promo)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:promo_codes,code,'.$promo->id,
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'min_spend' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
        ]);

        $promo->update($validated);

        return redirect()->route('admin.promo')->with('success', 'Promo code updated.');
    }

    public function destroy(PromoCode $promo)
    {
        $promo->delete();
        return redirect()->route('admin.promo')->with('success', 'Promo code deleted.');
    }
}