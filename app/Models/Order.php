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
    public const MENUNGGU_KONFIRMASI = 'Menunggu Konfirmasi';
    public const DIKONFIRMASI        = 'Dikonfirmasi';
    public const DIPRODUKSI          = 'Diproduksi';
    public const SIAP                = 'Ready';
    public const SELESAI             = 'Selesai';
    public const DIBATALKAN          = 'Dibatalkan';
    public const DITOLAK             = 'Ditolak';

    public const STATUSES = [
        self::MENUNGGU_KONFIRMASI,
        self::DIKONFIRMASI,
        self::DIPRODUKSI,
        self::SIAP,
        self::SELESAI,
        self::DIBATALKAN,
        self::DITOLAK,
    ];

    /** Status yang tidak menghitung kuota (kuota otomatis kembali, BR-04). */
    public const INACTIVE_STATUSES = [
        self::DIBATALKAN,
        self::DITOLAK,
    ];

    /** Alias kompatibilitas untuk referensi konstanta lama. */
    public const RELEASED_STATUSES = self::INACTIVE_STATUSES;

    /** Alur status yang boleh dijalankan Admin: status sekarang => status berikutnya. */
    public const FLOW = [
        self::MENUNGGU_KONFIRMASI => self::DIKONFIRMASI,
        self::DIKONFIRMASI        => self::DIPRODUKSI,
        self::DIPRODUKSI          => self::SIAP,
        self::SIAP                => self::SELESAI,
    ];

    /** Tanggal siap masih boleh diubah selama produksi belum dimulai. */
    public const RESCHEDULABLE = [
        self::MENUNGGU_KONFIRMASI,
        self::DIKONFIRMASI,
    ];

    /** Label tampilan (antarmuka berbahasa Inggris, NFR-05). */
    public const STATUS_LABELS = [
        self::MENUNGGU_KONFIRMASI => 'Pending Confirmation',
        self::DIKONFIRMASI        => 'Confirmed',
        self::DIPRODUKSI          => 'In Production',
        self::SIAP                => 'Ready',
        self::SELESAI             => 'Completed',
        self::DIBATALKAN          => 'Cancelled',
        self::DITOLAK             => 'Rejected',
    ];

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

    /** URL pelanggan memakai order_code (mis. SC-20261112-001). */
    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    /** Mendukung route binding baik menggunakan order_code maupun id_order. */
    public function resolveRouteBinding($value, $field = null)
    {
        if ($field) {
            return $this->where($field, $value)->firstOrFail();
        }

        return $this->where('order_code', $value)
            ->orWhere('id_order', $value)
            ->firstOrFail();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /** Alias relasi user() jika modul lain memanggil Order::with('customer'). */
    public function customer(): BelongsTo
    {
        return $this->user();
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
            self::MENUNGGU_KONFIRMASI => 'text-bg-warning',
            self::DIKONFIRMASI        => 'text-bg-primary',
            self::DIPRODUKSI          => 'text-bg-info',
            self::SIAP                => 'text-bg-success',
            self::SELESAI             => 'text-bg-dark',
            default                   => 'text-bg-danger',   // Dibatalkan, Ditolak
        };
    }

    public function getCustomerNameAttribute(): string
    {
        return $this->customerName();
    }

    public function getCustomerPhoneAttribute(): ?string
    {
        return $this->user?->phone ?? $this->guest_phone;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->order_status] ?? $this->order_status;
    }

    /** Pesanan aktif yang menghitung pemakaian kuota produksi. */
    public function scopeActiveQuota(Builder $query): Builder
    {
        return $query->whereNotIn('order_status', self::INACTIVE_STATUSES);
    }

    /** Transaksi valid laporan (BR-08): status Selesai dalam periode. */
    public function scopeValidSales(Builder $q, $start, $end): Builder
    {
        return $q->where('order_status', self::SELESAI)
            ->whereBetween('completed_at', [$start, $end]);
    }
}