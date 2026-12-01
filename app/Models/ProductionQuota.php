<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionQuota extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_produk',
        'tanggal_produksi',
        'kuota_maksimal',
        'kuota_terpakai',
        'catatan',
    ];

    protected $casts = [
        'tanggal_produksi' => 'date',
    ];

    // Atribut otomatis untuk menghitung sisa kuota
    public function getSisaKuotaAttribute(): int
    {
        return max(0, $this->kuota_maksimal - $this->kuota_terpakai);
    }
}