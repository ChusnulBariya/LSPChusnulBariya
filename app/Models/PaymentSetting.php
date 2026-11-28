<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_name',
        'bank_account_number',
        'bank_account_holder',
        'payment_instructions',
        'service_name',
        'simulation_rate',
        'billing_period_type',
        'is_active',
        'is_simulation',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'simulation_rate' => 'decimal:2',
            'is_active' => 'boolean',
            'is_simulation' => 'boolean',
        ];
    }

    public static function getSettings(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'bank_name' => 'Bank Mandiri (Rekening Simulasi)',
                'bank_account_number' => '123-00-9876543-2',
                'bank_account_holder' => 'UPTD Pengelola Pasar Rakyat',
                'payment_instructions' => "1. Periksa informasi rekening tujuan dan nominal tagihan.\n2. Ikuti proses pembayaran sesuai ketentuan simulasi sistem.\n3. Unggah bukti pembayaran melalui formulir yang tersedia.\n4. Tunggu proses verifikasi oleh administrator pasar.",
                'service_name' => 'Pembayaran Layanan Kebersihan Pasar',
                'simulation_rate' => 50000.00,
                'billing_period_type' => 'Bulanan',
                'is_active' => true,
                'is_simulation' => true,
                'notes' => 'Tarif dan nomor rekening saat ini merupakan data simulasi untuk keperluan operasional sistem informasi sampai ditetapkannya peraturan resmi pengelola pasar.',
            ]
        );
    }

    public function getInstructionListAttribute(): array
    {
        if (empty($this->payment_instructions)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($this->payment_instructions));
        $items = [];
        foreach ($lines as $line) {
            $cleaned = trim(preg_replace('/^\d+[\.\)]\s*/', '', trim($line)));
            if ($cleaned !== '') {
                $items[] = $cleaned;
            }
        }

        return $items;
    }
}
