<?php

namespace App\Http\Controllers;

use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    public function apply(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $promo = PromoCode::where('code', $request->code)->first();

        if (!$promo) {
            return response()->json(['success' => false, 'message' => 'Promo code not found.']);
        }

        if (!$promo->isValid()) {
            return response()->json(['success' => false, 'message' => 'Promo code expired or usage limit reached.']);
        }

        // Store in session for later use when booking
        session(['promo_code' => $promo]);

        $discount = $promo->type === 'fixed' ? '$'.$promo->value : $promo->value.'%';
        return response()->json(['success' => true, 'discount' => $discount]);
    }
}