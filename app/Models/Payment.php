<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_number',
        'user_id',
        'market_id',
        'payment_type',
        'billing_period',
        'amount',
        'due_date',
        'transfer_date',
        'proof_path',
        'status',
        'rejection_reason',
        'user_notes',
        'verified_by',
        'verified_at',
        'admin_notes',
        'created_by',

        // Legacy / Complaint backward-compat fields
        'complaint_id',
        'payment_method',
        'bank_name',
        'reference_number',
        'stall_number',
        'payment_proof',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'transfer_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function complaint(): BelongsTo
    {
        return $this->belongsTo(Complaint::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Status helpers
    public function isUnpaid(): bool
    {
        return $this->status === 'unpaid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isVerified(): bool
    {
        return in_array($this->status, ['verified', 'approved']);
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'unpaid' => 'Belum Dibayar',
            'pending' => 'Menunggu Verifikasi',
            'verified', 'approved' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'unpaid' => 'bg-slate-100 text-slate-700 border border-slate-200',
            'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
            'verified', 'approved' => 'bg-[#E8F5ED] text-[#087443] border border-green-200',
            'rejected' => 'bg-red-50 text-red-700 border border-red-200',
            'cancelled' => 'bg-gray-100 text-gray-500 border border-gray-200',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public static function generateBillNumber(): string
    {
        $prefix = 'TAG-' . date('Ym') . '-';
        $latest = self::where('bill_number', 'LIKE', $prefix . '%')->latest('id')->first();

        if ($latest && preg_match('/-(\d+)$/', $latest->bill_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
