<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\ProductVariant;

/**
 * Modul informasi produk & stok (WBS 5.1.2) — UC-02, FR-02.
 * Halaman publik: Customer tidak wajib login untuk melihat informasi produk.
 */
class ProductController extends Controller
{
    /** UI-03: Home & Product Catalog. */
    public function index(Request $request): View
    {
        $selected = (string) $request->query('category', '');

        if (!array_key_exists($selected, Product::CATEGORIES)) {
            $selected = null;
        }

        $variants = collect();
        $loadError = false;

        try {
            $query = \App\Models\ProductVariant::with('product')
                ->whereHas('product', function ($query) use ($selected) {
                    $query->whereIn('availability_status', ['available', 'unavailable',])
                        ->when(
                            $selected,
                            fn ($query) => $query->where('category', $selected)
                        );
                })
                ->orderBy(
                    Product::select('product_name')
                        ->whereColumn(
                            'products.id_product',
                            'product_variants.product_id'
                        )
                )
                ->orderBy('price')
                ->orderBy('variant_name');

            $variants = $query->get();
        } catch (\Illuminate\Database\QueryException $e) {
            report($e);
            $loadError = true;
        }

        return view('products.index', [
            'variants'   => $variants,
            'categories' => Product::CATEGORIES,
            'selected'   => $selected,
            'loadError'  => $loadError,
        ]);
    }


    /** UI-04: Product Detail & Variants. Produk tidak ditemukan -> 404. */
    public function show(Product $product): View
    {
        $product->load('variants');

        return view('products.show', ['product' => $product]);
    }
    
    /** UI detail langsung berdasarkan varian yang dipilih customer. */
    public function showVariant(ProductVariant $variant): View
    {
        $variant->load('product');

        $product = $variant->product;

    return view('products.show', compact('variant', 'product'));
    }
}
