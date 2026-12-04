<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/** Tabel 3e SDD: orders. */
class Order extends Model
{
    public const STATUSES = [
        'Menunggu Konfirmasi', 'Dikonfirmasi', 'Diproduksi', 'Siap',
        'Selesai', 'Dibatalkan', 'Ditolak',
    ];

    /** Status yang tidak menghitung kuota (kuota otomatis kembali, BR-04). */
    public const INACTIVE_STATUSES = ['Dibatalkan', 'Ditolak'];

    /** Alias kompatibilitas jika ada pemanggilan konstanta lama. */
    public const RELEASED_STATUSES = self::INACTIVE_STATUSES;

    /** Alur status yang boleh dijalankan Admin: status sekarang => status berikutnya. */
    public const FLOW = [
        'Menunggu Konfirmasi' => 'Dikonfirmasi',
        'Dikonfirmasi'        => 'Diproduksi',
        'Diproduksi'          => 'Siap',
        'Siap'                => 'Selesai',
    ];

    /** Tanggal siap masih boleh diubah selama produksi belum dimulai. */
    public const RESCHEDULABLE = ['Menunggu Konfirmasi', 'Dikonfirmasi'];

    protected $table = 'orders';
    protected $primaryKey = 'id_order';

    protected $fillable = [
        'order_code', 'user_id', 'created_by', 'schedule_id',
        'guest_name', 'guest_phone', 'guest_address',
        'order_date', 'requested_date', 'total_quota_units', 'total_amount',
        'order_status', 'customer_notes', 'cancel_reject_reason', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'order_date'        => 'datetime',
            'requested_date'    => 'date',
            'completed_at'      => 'datetime',
            'total_quota_units' => 'integer',
            'total_amount'      => 'decimal:2',
        ];
    }

    // Supaya Laravel pakai id_order saat route model binding (bukan 'id')
    public function getRouteKeyName()
    {
        return 'id_order';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ProductionSchedule::class, 'schedule_id', 'id_schedule');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id_order');
    }

    public function bill(): HasOne
    {
        return $this->hasOne(Bill::class, 'order_id', 'id_order');
    }

    /** Pesanan guest bila user_id kosong. */
    public function customerName(): string
    {
        return $this->user?->name ?? $this->guest_name ?? '-';
    }

    public function customerPhone(): string
    {
        return $this->user?->phone ?? $this->guest_phone ?? '-';
    }

    public function customerAddress(): string
    {
        return $this->user?->address ?? $this->guest_address ?? '-';
    }

    public function nextStatus(): ?string
    {
        return self::FLOW[$this->order_status] ?? null;
    }

    public function canReschedule(): bool
    {
        return in_array($this->order_status, self::RESCHEDULABLE, true);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->order_status) {
            'Menunggu Konfirmasi' => 'text-bg-warning',
            'Dikonfirmasi'        => 'text-bg-info',
            'Diproduksi'          => 'text-bg-primary',
            'Siap'                => 'text-bg-success',
            'Selesai'             => 'text-bg-dark',
            default               => 'text-bg-danger',   // Dibatalkan, Ditolak
        };
    }

    /** Pesanan aktif yang menghitung pemakaian kuota produksi. */
    public function scopeActiveQuota(Builder $query): Builder
    {
        return $query->whereNotIn('order_status', self::INACTIVE_STATUSES);
    }
}