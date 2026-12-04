<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $variantIds = array_keys($cart);

        $variants = ProductVariant::with('product')
            ->whereIn('id_variant', $variantIds)
            ->get()
            ->keyBy('id_variant');

        $items = [];
        $totalAmount = 0;
        $totalQuotaUnits = 0;

        foreach ($cart as $variantId => $qty) {
            $variant = $variants->get($variantId);

            if (! $variant || ! $variant->is_available || ($variant->product && $variant->product->availability_status !== 'available')) {
                unset($cart[$variantId]);
                continue;
            }

            $quantity = max(1, min(99, (int) $qty));
            $subtotal = $variant->price * $quantity;
            $quotaUnits = $variant->quota_weight * $quantity;

            $items[] = [
                'variant' => $variant,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
                'quota_units' => $quotaUnits,
            ];

            $totalAmount += $subtotal;
            $totalQuotaUnits += $quotaUnits;
        }

        session(['cart' => $cart]);

        return view('cart.index', compact('items', 'totalAmount', 'totalQuotaUnits'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'exists:product_variants,id_variant'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($validated['variant_id']);

        $isAvailable = $variant->is_available
            && $variant->product
            && $variant->product->availability_status === 'available';

        if (! $isAvailable) {
            return back()->withErrors(['variant' => 'Selected product variant is currently not available.']);
        }

        $cart = session('cart', []);
        $currentQty = $cart[$variant->id_variant] ?? 0;
        $cart[$variant->id_variant] = min(99, $currentQty + (int) $validated['quantity']);

        session(['cart' => $cart]);

        return redirect()->route('cart.index')
            ->with('success', $variant->variant_name . ' has been added to your cart.');
    }

    public function update(Request $request, int $variantId)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cart = session('cart', []);

        if (isset($cart[$variantId])) {
            $cart[$variantId] = (int) $validated['quantity'];
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(int $variantId)
    {
        $cart = session('cart', []);
        unset($cart[$variantId]);
        session(['cart' => $cart]);

        return back()->with('success', 'Item removed from cart.');
    }
}