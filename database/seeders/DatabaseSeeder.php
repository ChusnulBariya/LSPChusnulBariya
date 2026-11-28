<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ComplaintCategory;
use App\Models\ComplaintType;
use App\Models\Market;
use App\Models\PaymentSetting;
use App\Models\Payment;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS =====
        User::updateOrCreate(
            ['email' => 'admin@sip-pasar.test'],
            [
                'name' => 'Administrator SIP-PASAR',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'user_type' => null,
                'status' => 'verified',
                'phone' => '081234567890',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pedagang@sip-pasar.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'user',
                'user_type' => 'merchant',
                'status' => 'verified',
                'nik' => '3201234567890001',
                'phone' => '081234567891',
                'stall_number' => 'A-12',
                'market_zone' => 'Zona A - Sayuran',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pengunjung@sip-pasar.test'],
            [
                'name' => 'Siti Rahayu',
                'password' => Hash::make('password'),
                'role' => 'user',
                'user_type' => 'visitor',
                'status' => 'verified',
                'phone' => '081234567892',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pending@sip-pasar.test'],
            [
                'name' => 'Ahmad Pending',
                'password' => Hash::make('password'),
                'role' => 'user',
                'user_type' => 'merchant',
                'status' => 'pending',
                'nik' => '3201234567890002',
                'phone' => '081234567893',
                'stall_number' => 'B-05',
                'market_zone' => 'Zona B - Daging',
            ]
        );

        // ===== COMPLAINT CATEGORIES & TYPES =====
        $categories = [
            [
                'name' => 'Fasilitas Pasar', 'slug' => 'fasilitas-pasar',
                'description' => 'Pengaduan terkait fasilitas dan infrastruktur pasar',
                'requires_payment' => false,
                'types' => [
                    ['name' => 'Atap Bocor', 'slug' => 'atap-bocor', 'description' => 'Kerusakan pada atap pasar'],
                    ['name' => 'Listrik Mati', 'slug' => 'listrik-mati', 'description' => 'Gangguan aliran listrik'],
                    ['name' => 'Air Tidak Mengalir', 'slug' => 'air-tidak-mengalir', 'description' => 'Gangguan suplai air bersih'],
                    ['name' => 'Toilet Rusak', 'slug' => 'toilet-rusak', 'description' => 'Kerusakan fasilitas toilet'],
                    ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Masalah fasilitas lainnya'],
                ],
            ],
            [
                'name' => 'Kebersihan', 'slug' => 'kebersihan',
                'description' => 'Pengaduan terkait kebersihan area pasar',
                'requires_payment' => false,
                'types' => [
                    ['name' => 'Sampah Menumpuk', 'slug' => 'sampah-menumpuk', 'description' => 'Penumpukan sampah di area pasar'],
                    ['name' => 'Saluran Air Tersumbat', 'slug' => 'saluran-air-tersumbat', 'description' => 'Penyumbatan saluran air/drainase'],
                    ['name' => 'Bau Tidak Sedap', 'slug' => 'bau-tidak-sedap', 'description' => 'Gangguan bau di area pasar'],
                    ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Masalah kebersihan lainnya'],
                ],
            ],
            [
                'name' => 'Keamanan', 'slug' => 'keamanan',
                'description' => 'Pengaduan terkait keamanan pasar',
                'requires_payment' => false,
                'types' => [
                    ['name' => 'Pencurian', 'slug' => 'pencurian', 'description' => 'Kasus pencurian di area pasar'],
                    ['name' => 'Perusakan', 'slug' => 'perusakan', 'description' => 'Perusakan properti atau fasilitas'],
                    ['name' => 'Konflik Antar Pedagang', 'slug' => 'konflik-antar-pedagang', 'description' => 'Perselisihan antar pedagang'],
                    ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Masalah keamanan lainnya'],
                ],
            ],
            [
                'name' => 'Retribusi', 'slug' => 'retribusi',
                'description' => 'Pengaduan terkait pembayaran retribusi pasar',
                'requires_payment' => true,
                'types' => [
                    ['name' => 'Tagihan Tidak Sesuai', 'slug' => 'tagihan-tidak-sesuai', 'description' => 'Perbedaan tagihan dengan yang seharusnya'],
                    ['name' => 'Bukti Pembayaran', 'slug' => 'bukti-pembayaran', 'description' => 'Masalah terkait bukti pembayaran retribusi'],
                    ['name' => 'Petugas Retribusi', 'slug' => 'petugas-retribusi', 'description' => 'Keluhan terkait petugas retribusi'],
                    ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Masalah retribusi lainnya'],
                ],
            ],
            [
                'name' => 'Parkir', 'slug' => 'parkir',
                'description' => 'Pengaduan terkait area parkir pasar',
                'requires_payment' => false,
                'types' => [
                    ['name' => 'Lahan Parkir Penuh', 'slug' => 'lahan-parkir-penuh', 'description' => 'Kapasitas parkir tidak memadai'],
                    ['name' => 'Tarif Parkir', 'slug' => 'tarif-parkir', 'description' => 'Keluhan terkait tarif parkir'],
                    ['name' => 'Kendaraan Hilang/Rusak', 'slug' => 'kendaraan-hilang-rusak', 'description' => 'Kehilangan atau kerusakan kendaraan'],
                    ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Masalah parkir lainnya'],
                ],
            ],
            [
                'name' => 'Pelayanan Petugas', 'slug' => 'pelayanan-petugas',
                'description' => 'Pengaduan terkait pelayanan petugas pasar',
                'requires_payment' => false,
                'types' => [
                    ['name' => 'Petugas Tidak Ramah', 'slug' => 'petugas-tidak-ramah', 'description' => 'Sikap petugas yang kurang profesional'],
                    ['name' => 'Petugas Tidak Hadir', 'slug' => 'petugas-tidak-hadir', 'description' => 'Petugas tidak berada di pos'],
                    ['name' => 'Respon Lambat', 'slug' => 'respon-lambat', 'description' => 'Petugas lambat merespons keluhan'],
                    ['name' => 'Lainnya', 'slug' => 'lainnya', 'description' => 'Masalah pelayanan lainnya'],
                ],
            ],
        ];

        foreach ($categories as $catData) {
            $types = $catData['types'];
            unset($catData['types']);

            $category = ComplaintCategory::updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );

            foreach ($types as $type) {
                $category->complaintTypes()->updateOrCreate(
                    ['slug' => $type['slug']],
                    $type
                );
            }
        }

        // ===== MARKETS (KOTA PALEMBANG) =====
        $markets = [
            ['name' => 'Pasar 16 Ilir Palembang', 'code' => 'P16I', 'location' => 'Kawasan 16 Ilir, Palembang', 'is_active' => true],
            ['name' => 'Pasar Cinde Palembang', 'code' => 'PCIN', 'location' => 'Jl. Jend. Sudirman, Palembang', 'is_active' => true],
            ['name' => 'Pasar Sekanak Palembang', 'code' => 'PSEK', 'location' => 'Jl. Depaten Baru, 27 Ilir, Palembang', 'is_active' => true],
            ['name' => 'Pasar Lemabang Palembang', 'code' => 'PLEM', 'location' => 'Jl. R.E. Martadinata, Palembang', 'is_active' => true],
            ['name' => 'Pasar KM 5 Palembang', 'code' => 'PKM5', 'location' => 'Jl. Kol. H. Burlian KM 5, Palembang', 'is_active' => true],
            ['name' => 'Pasar Rakyat Induk', 'code' => 'PRI', 'location' => 'Jl. Pasar Raya Utama No. 1', 'is_active' => true],
        ];

        foreach ($markets as $m) {
            Market::updateOrCreate(['code' => $m['code']], $m);
        }

        // ===== PAYMENT SETTINGS =====
        $setting = PaymentSetting::getSettings();

        // ===== DEMO BILLS FOR MERCHANT =====
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $market = Market::first();

        if ($merchant && $market && $admin) {
            Payment::updateOrCreate(
                ['bill_number' => 'TAG-202611-0001'],
                [
                    'user_id' => $merchant->id,
                    'market_id' => $market->id,
                    'payment_type' => 'Pembayaran Layanan Kebersihan Pasar',
                    'billing_period' => 'November 2026',
                    'amount' => 50000.00,
                    'due_date' => now()->endOfMonth()->toDateString(),
                    'status' => 'unpaid',
                    'created_by' => $admin->id,
                    'admin_notes' => 'Tagihan layanan kebersihan pasar periode November 2026 (Simulasi).',
                ]
            );

            Payment::updateOrCreate(
                ['bill_number' => 'TAG-202610-0001'],
                [
                    'user_id' => $merchant->id,
                    'market_id' => $market->id,
                    'payment_type' => 'Pembayaran Layanan Kebersihan Pasar',
                    'billing_period' => 'Oktober 2026',
                    'amount' => 50000.00,
                    'due_date' => now()->subMonth()->endOfMonth()->toDateString(),
                    'transfer_date' => now()->subMonth()->addDays(5)->toDateString(),
                    'status' => 'verified',
                    'verified_by' => $admin->id,
                    'verified_at' => now()->subMonth()->addDays(6),
                    'created_by' => $admin->id,
                    'admin_notes' => 'Pembayaran periode Oktober 2026 telah diverifikasi.',
                ]
            );
        }
    }
}
