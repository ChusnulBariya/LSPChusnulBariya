<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'market_id', 'target_market_name', 'category_id', 'complaint_type_id', 'title',
        'description', 'market_location', 'incident_at', 'other_problem',
        'attachment_path', 'status', 'admin_notes', 'handled_by', 'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'incident_at' => 'datetime',
            'decided_at' => 'datetime',
        ];
    }

    public function getMarketNameDisplayAttribute(): string
    {
        return $this->target_market_name ?: ($this->market?->name ?? '-');
    }

    public function getDisplayTitleAttribute(): string
    {
        $categoryName = $this->category?->name ?? 'Pengaduan';
        $marketName = $this->market_name_display;
        if ($marketName && $marketName !== '-') {
            return "{$this->id} — {$categoryName} ({$marketName})";
        }
        return "{$this->id} — {$categoryName}";
    }

    public function isPending(): bool { return $this->status === 'pending'; }
    public function isAccepted(): bool { return $this->status === 'accepted'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
    public function isDecided(): bool { return in_array($this->status, ['accepted', 'rejected']); }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Keputusan',
            'accepted' => 'Diterima',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-slate-100 text-slate-700 border border-slate-200',
            'accepted' => 'bg-[#E8F5ED] text-[#087443] border border-green-200',
            'rejected' => 'bg-red-50 text-red-700 border border-red-200',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function market(): BelongsTo { return $this->belongsTo(Market::class); }
    public function category(): BelongsTo { return $this->belongsTo(ComplaintCategory::class, 'category_id'); }
    public function complaintType(): BelongsTo { return $this->belongsTo(ComplaintType::class); }
    public function handler(): BelongsTo { return $this->belongsTo(User::class, 'handled_by'); }
    public function payment(): HasOne { return $this->hasOne(Payment::class); }
}
