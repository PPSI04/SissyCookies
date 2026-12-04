<?php

namespace App\Http\Controllers;

use App\Models\ProductionSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Modul kuota produksi (WBS 5.3.3).
 */
class ProductionScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $schedules = ProductionSchedule::query()
            ->withSum(
                ['orders as used_quota' => fn ($q) => $q->activeQuota()],
                'total_quota_units'
            )
            ->when($status === 'open', fn ($q) => $q->where('is_open', true))
            ->when($status === 'closed', fn ($q) => $q->where('is_open', false))
            ->orderBy('production_date')
            ->get();

        return view('production_schedules.index', [
            'schedules' => $schedules,
            'status'    => $status,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'production_date' => ['required', 'date', 'unique:production_schedules,production_date'],
            'max_quota'       => ['required', 'integer', 'min:1'],
            'notes'           => ['nullable', 'string', 'max:255'],
        ], [
            'production_date.unique' => 'Jadwal untuk tanggal tersebut sudah ada.',
            'max_quota.min'          => 'Kuota maksimal minimal 1 toples.',
        ]);

        ProductionSchedule::create([
            'production_date' => $validated['production_date'],
            'max_quota'       => $validated['max_quota'],
            'is_open'         => $request->boolean('is_open', true),
            'notes'           => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal kuota produksi berhasil ditambahkan.');
    }

    public function update(Request $request, ProductionSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'max_quota' => ['required', 'integer', 'min:1'],
            'notes'     => ['nullable', 'string', 'max:255'],
        ], [
            'max_quota.min' => 'Kuota maksimal minimal 1 toples.',
        ]);

        $schedule->update([
            'max_quota' => $validated['max_quota'],
            'is_open'   => $request->boolean('is_open'),
            'notes'     => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal kuota produksi berhasil diperbarui.');
    }

    public function toggle(ProductionSchedule $schedule): RedirectResponse
    {
        $schedule->update([
            'is_open' => !$schedule->is_open,
        ]);

        $label = $schedule->is_open ? 'dibuka' : 'ditutup';

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', "Jadwal tanggal {$schedule->production_date->format('d M Y')} berhasil {$label}.");
    }

    public function destroy(ProductionSchedule $schedule): RedirectResponse
    {
        if ($schedule->orders()->exists()) {
            return redirect()
                ->route('admin.schedules.index')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah memiliki pesanan.');
        }

        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal produksi berhasil dihapus.');
    }
}