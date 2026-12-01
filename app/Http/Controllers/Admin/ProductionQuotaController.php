<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductionQuota;
use Illuminate\Http\Request;

class ProductionQuotaController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductionQuota::orderBy('tanggal_produksi', 'desc')
            ->orderBy('nama_produk', 'asc');

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_produksi', $request->tanggal);
        }

        $quotas = $query->get();

        return view('admin.production-quotas.index', compact('quotas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'tanggal_produksi' => 'required|date',
            'kuota_maksimal' => 'required|integer|min:1',
            'kuota_terpakai' => 'nullable|integer|min:0|lte:kuota_maksimal',
            'catatan' => 'nullable|string|max:255',
        ], [
            'kuota_terpakai.lte' => 'Kuota terpakai tidak boleh melebihi kuota maksimal.',
        ]);

        $validated['kuota_terpakai'] = $validated['kuota_terpakai'] ?? 0;

        ProductionQuota::create($validated);

        return redirect()->route('admin.production-quotas.index')
            ->with('success', 'Kuota produksi berhasil ditambahkan.');
    }

    public function update(Request $request, ProductionQuota $productionQuota)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:100',
            'tanggal_produksi' => 'required|date',
            'kuota_maksimal' => 'required|integer|min:1',
            'kuota_terpakai' => 'required|integer|min:0|lte:kuota_maksimal',
            'catatan' => 'nullable|string|max:255',
        ], [
            'kuota_terpakai.lte' => 'Kuota terpakai tidak boleh melebihi kuota maksimal.',
        ]);

        $productionQuota->update($validated);

        return redirect()->route('admin.production-quotas.index')
            ->with('success', 'Data kuota produksi berhasil diperbarui.');
    }

    public function destroy(ProductionQuota $productionQuota)
    {
        $productionQuota->delete();

        return redirect()->route('admin.production-quotas.index')
            ->with('success', 'Kuota produksi berhasil dihapus.');
    }
}