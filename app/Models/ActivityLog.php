<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'action', 'description', 'subject_type',
        'subject_id', 'ip_address', 'user_agent', 'created_at',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public static function actionLabels(): array
    {
        return [
            'create_announcement' => 'Membuat Pengumuman',
            'update_announcement' => 'Memperbarui Pengumuman',
            'delete_announcement' => 'Menghapus Pengumuman',
            'verify_payment' => 'Memverifikasi Pembayaran',
            'reject_payment' => 'Menolak Pembayaran',
            'update_payment' => 'Memperbarui Pembayaran',
            'update_payment_settings' => 'Memperbarui Pengaturan Pembayaran',
            'create_bill' => 'Membuat Tagihan',
            'update_bill' => 'Memperbarui Tagihan',
            'cancel_bill' => 'Membatalkan Tagihan',
            'update_complaint_status' => 'Mengubah Status Pengaduan',
            'create_complaint' => 'Membuat Pengaduan',
            'verify_user' => 'Memverifikasi Akun',
            'verify_account' => 'Memverifikasi Akun',
            'reject_user' => 'Menolak Akun',
            'create_category' => 'Membuat Kategori',
            'update_category' => 'Memperbarui Kategori',
            'delete_category' => 'Menghapus Kategori',
            'create_complaint_type' => 'Membuat Jenis Kendala',
            'update_complaint_type' => 'Memperbarui Jenis Kendala',
            'delete_complaint_type' => 'Menghapus Jenis Kendala',
            'login' => 'Login',
            'logout' => 'Logout',
        ];
    }

    public static function labelForAction(string $action): string
    {
        $labels = self::actionLabels();

        if (isset($labels[$action])) {
            return $labels[$action];
        }

        return ucwords(str_replace(['_', '-'], ' ', $action));
    }

    public function getActionLabelAttribute(): string
    {
        return self::labelForAction((string) $this->action);
    }

    public function getActionBadgeClassAttribute(): string
    {
        $action = (string) $this->action;

        if (str_starts_with($action, 'create_')) {
            return 'bg-[#E8F5ED] text-[#087443] border border-green-200';
        }

        if (str_starts_with($action, 'verify_')) {
            return 'bg-emerald-50 text-emerald-700 border border-emerald-200';
        }

        if (str_starts_with($action, 'update_')) {
            return 'bg-blue-50 text-blue-700 border border-blue-200';
        }

        if (str_starts_with($action, 'delete_') || str_starts_with($action, 'reject_') || str_starts_with($action, 'cancel_')) {
            return 'bg-red-50 text-red-700 border border-red-200';
        }

        return 'bg-slate-100 text-slate-700 border border-slate-200';
    }

    public static function log(string $action, string $description, ?string $subjectType = null, ?int $subjectId = null): self
    {
        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
