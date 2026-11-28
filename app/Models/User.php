<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'user_type',
        'status', 'nik', 'address', 'stall_address', 'phone', 'stall_number', 'market_zone', 'market_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isVerified(): bool { return $this->status === 'verified'; }
    public function isPending(): bool { return $this->status === 'pending'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }
    public function isMerchant(): bool { return $this->user_type === 'merchant'; }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function getUserTypeLabelAttribute(): string
    {
        return match ($this->user_type) {
            'merchant' => 'Pedagang',
            'visitor' => 'Pengunjung',
            default => 'Pengguna',
        };
    }

    public function market(): BelongsTo { return $this->belongsTo(Market::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
    public function complaints(): HasMany { return $this->hasMany(Complaint::class); }
    public function handledComplaints(): HasMany { return $this->hasMany(Complaint::class, 'handled_by'); }
    public function verifiedPayments(): HasMany { return $this->hasMany(Payment::class, 'verified_by'); }
    public function activityLogs(): HasMany { return $this->hasMany(ActivityLog::class); }
    public function announcements(): HasMany { return $this->hasMany(Announcement::class, 'created_by'); }
}
