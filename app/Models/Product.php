<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tabel 3b SDD: products.
 * "Stok" pada sistem ini hanya berarti status ketersediaan (Tersedia / Tidak Tersedia)
 * yang ditentukan Admin, bukan jumlah kue jadi atau bahan baku (SRS, Tabel 2).
 */
class Product extends Model
{
    /** Kategori untuk filter UI-03 (kunci disimpan di kolom category). */
    public const CATEGORIES = [
        'cookies'  => 'Cookies',
        'brownies' => 'Brownies',
        'cake'     => 'Cake',
    ];

    protected $table = 'products';
    protected $primaryKey = 'id_product';

    protected $fillable = [
        'product_name', 'category', 'description', 'image_url', 'availability_status',
    ];

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class, 'product_id', 'id_product')
            ->orderBy('price')
            ->orderBy('variant_name');
    }

    public function scopeInCategory(Builder $query, ?string $category): Builder
    {
        if ($category !== null && array_key_exists($category, self::CATEGORIES)) {
            return $query->where('category', $category);
        }

        return $query;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    /** Produk tersedia jika statusnya 'available' dan minimal satu varian tersedia. */
    public function isAvailable(): bool
    {
        return $this->availability_status === 'available'
            && $this->variants->contains(fn (ProductVariant $v) => (bool) $v->is_available);
    }

    /** Varian hanya dapat dipesan bila produk dan varian sama-sama tersedia. */
    public function isVariantOrderable(ProductVariant $variant): bool
    {
        return $this->availability_status === 'available' && (bool) $variant->is_available;
    }

    /** Label harga untuk kartu produk: "Rp65.000" atau "From Rp65.000" bila harga varian berbeda. */
    public function priceLabel(): string
    {
        $pool = $this->variants->filter(fn (ProductVariant $v) => (bool) $v->is_available);
        if ($pool->isEmpty()) {
            $pool = $this->variants;
        }
        if ($pool->isEmpty()) {
            return '-';
        }

        $min = (float) $pool->min('price');
        $max = (float) $pool->max('price');

        return $min === $max ? self::rupiah($min) : 'From ' . self::rupiah($min);
    }

    public static function rupiah($amount): string
    {
        return 'Rp' . number_format((float) $amount, 0, ',', '.');
    }

    /** URL foto: path di storage/app/public, atau URL penuh. Null bila belum ada foto. */
    public function imageSrc(): ?string
    {
        $path = trim((string) $this->image_url);
        if ($path === '') {
            return null;
        }

        return preg_match('#^https?://#i', $path) ? $path : asset('storage/' . ltrim($path, '/'));
    }
}
