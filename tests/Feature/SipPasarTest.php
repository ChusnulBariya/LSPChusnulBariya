<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintType;
use App\Models\Payment;
use App\Models\Market;
use App\Models\PaymentSetting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SipPasarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_landing_page_and_auth_pages_are_accessible(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('Pelayanan Pasar Rakyat');
        $home->assertDontSee('Ajukan Pengaduan');
        $home->assertDontSee('Pantau Perkembangan');
        $home->assertDontSee('Info Pengumuman');
        $this->get('/login')->assertStatus(200)
            ->assertSee('id="toggle_password"', false)
            ->assertSee('aria-label="Lihat kata sandi"', false)
            ->assertDontSee('Lihat Kata Sandi')
            ->assertDontSee('Lupa Password?');
        $this->get('/forgot-password')->assertStatus(200);
        $registerPage = $this->get('/register');
        $registerPage->assertStatus(200);
        $registerPage->assertDontSee('Wajib diisi');
        $registerPage->assertDontSee('Area/Zona Pasar');
        $registerPage->assertSee('Nomor Kios/Lapak');
        $registerPage->assertSee('Nama Lengkap <span class="text-red-600 text-xs">*</span>', false);
        $registerPage->assertSee('<label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>', false);
        $registerPage->assertSee('<label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>', false);
        $registerPage->assertSee("toggleRegisterPassword('password'", false);
        $registerPage->assertSee("toggleRegisterPassword('password_confirmation'", false);
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_user_registration_creates_pending_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pedagang Baru',
            'address' => 'Jl. Pasar Baru No. 12',
            'phone' => '081299998888',
            'email' => 'baru@sip-pasar.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'user_type' => 'merchant',
            'stall_number' => 'C-10',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'email' => 'baru@sip-pasar.test',
            'address' => 'Jl. Pasar Baru No. 12',
            'role' => 'user',
            'user_type' => 'merchant',
            'status' => 'pending',
        ]);

        // Registrasi tanpa alamat dan tanpa nomor telepon (keduanya opsional) tetap berhasil
        $this->post('/register', [
            'name' => 'Pengunjung Tanpa Alamat',
            'email' => 'tanpaalamat@sip-pasar.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'user_type' => 'visitor',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'tanpaalamat@sip-pasar.test',
            'address' => null,
            'phone' => null,
            'status' => 'pending',
        ]);
    }

    public function test_user_and_admin_login_and_logout(): void
    {
        // User login
        $response = $this->post('/login', [
            'email' => 'pedagang@sip-pasar.test',
            'password' => 'password',
        ]);
        $response->assertRedirect('/user/dashboard');
        $this->assertAuthenticated();

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->get('/user/dashboard')->assertRedirect('/login');

        // Guest pages & authenticated pages send no-store cache headers
        $loginRes = $this->get('/login');
        $loginRes->assertStatus(200);
        $this->assertStringContainsString('no-store', $loginRes->headers->get('Cache-Control'));

        // Authenticated merchant/visitor redirected away from /login, /register, /admin/login to user.dashboard
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();
        $admin = User::where('email', 'admin@sip-pasar.test')->first();

        foreach ([$merchant, $visitor] as $u) {
            $this->actingAs($u)->get('/login')->assertRedirect('/user/dashboard');
            $this->actingAs($u)->get('/register')->assertRedirect('/user/dashboard');
            $this->actingAs($u)->get('/admin/login')->assertRedirect('/user/dashboard');
            $dashRes = $this->actingAs($u)->get('/user/dashboard');
            $dashRes->assertStatus(200);
            $this->assertStringContainsString('no-store', $dashRes->headers->get('Cache-Control'));
        }

        // Authenticated admin redirected away from /login, /register, /admin/login to admin.dashboard
        $this->actingAs($admin)->get('/login')->assertRedirect('/admin/dashboard');
        $this->actingAs($admin)->get('/register')->assertRedirect('/admin/dashboard');
        $this->actingAs($admin)->get('/admin/login')->assertRedirect('/admin/dashboard');
        $adminDashRes = $this->actingAs($admin)->get('/admin/dashboard');
        $adminDashRes->assertStatus(200);
        $this->assertStringContainsString('no-store', $adminDashRes->headers->get('Cache-Control'));

        // Ensure guest before testing admin login
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Non-admin cannot login via admin login
        $this->post('/admin/login', [
            'email' => 'pedagang@sip-pasar.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Admin login
        $this->post('/admin/login', [
            'email' => 'admin@sip-pasar.test',
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
    }

    public function test_role_and_status_middleware_restrictions(): void
    {
        $pending = User::where('email', 'pending@sip-pasar.test')->first();
        $verified = User::where('email', 'pedagang@sip-pasar.test')->first();

        // Pending user cannot access complaint creation
        $this->actingAs($pending)->get('/user/complaints/create')
            ->assertRedirect('/user/dashboard');

        // Verified user cannot access admin dashboard
        $this->actingAs($verified)->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_admin_can_verify_and_reject_user_with_activity_log(): void
    {
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $pending = User::where('email', 'pending@sip-pasar.test')->first();

        $this->actingAs($admin)->patch("/admin/users/{$pending->id}/verify")
            ->assertRedirect();

        $this->assertEquals('verified', $pending->fresh()->status);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'verify_user',
            'subject_id' => $pending->id,
        ]);

        $this->actingAs($admin)->get('/admin/users')
            ->assertStatus(200)
            ->assertSee('Filter')
            ->assertDontSee('Atur Ulang');

        $this->actingAs($admin)->patch("/admin/users/{$pending->id}/reject")
            ->assertRedirect();

        $this->assertEquals('rejected', $pending->fresh()->status);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'reject_user',
            'subject_id' => $pending->id,
        ]);
    }

    public function test_dynamic_complaint_types_api_and_complaint_creation_with_payment(): void
    {
        Storage::fake('local');

        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $retribusi = ComplaintCategory::where('slug', 'retribusi')->first();
        $type = $retribusi->complaintTypes()->first();

        // Dynamic types endpoint
        $this->actingAs($merchant)->get("/user/api/categories/{$retribusi->id}/types")
            ->assertStatus(200)
            ->assertJson(['requires_payment' => true]);

        // Check create form view
        $createView = $this->actingAs($merchant)->get('/user/complaints/create');
        $createView->assertStatus(200);
        $createView->assertSee('Kategori Pengaduan');
        $createView->assertSee('Nama atau Alamat Pasar Tujuan');
        $createView->assertSee('Tuliskan nama atau alamat pasar tempat masalah terjadi.');
        $createView->assertSee('Detail Lokasi / Blok Kios di Pasar (Opsional)');
        $createView->assertSee('Kronologi Pengaduan');
        $createView->assertSee('Kirim Pengaduan');
        $createView->assertDontSee('— Pilih Pasar Tujuan Pengaduan —');
        $createView->assertDontSee('Jenis Kendala');
        $createView->assertDontSee('Judul Pengaduan');
        $createView->assertDontSee('>Batal<', false);

        // Validation fails if target_market_name is missing
        $this->actingAs($merchant)->post('/user/complaints', [
            'category_id' => $retribusi->id,
            'description' => 'Description here',
        ])->assertSessionHasErrors(['target_market_name']);

        // Create complaint with attachment & payment proof (no title, no complaint_type_id)
        $response = $this->actingAs($merchant)->post('/user/complaints', [
            'category_id' => $retribusi->id,
            'target_market_name' => 'Pasar 16 Ilir, Palembang',
            'description' => 'Saya ditagih dua kali pada tanggal yang sama.',
            'market_location' => 'Blok A-12',
            'incident_at' => '2026-11-20',
            'attachment' => UploadedFile::fake()->create('dokumentasi-retribusi.mp4', 1024, 'video/mp4'),
            'has_payment' => '1',
            'payment_method' => 'bank_transfer',
            'bank_name' => 'BRI',
            'reference_number' => 'REF-998877',
            'payment_stall_number' => 'A-12',
            'payment_proof' => UploadedFile::fake()->image('struk_bri.jpg'),
        ]);

        $response->assertRedirect('/user/complaints');

        $complaint = Complaint::where('description', 'Saya ditagih dua kali pada tanggal yang sama.')->first();
        $this->assertNotNull($complaint);
        $this->assertNull($complaint->title);
        $this->assertNull($complaint->complaint_type_id);
        $this->assertEquals('Pasar 16 Ilir, Palembang', $complaint->target_market_name);
        $this->assertEquals('Blok A-12', $complaint->market_location);
        $this->assertNotNull($complaint->attachment_path);
        Storage::disk('local')->assertExists($complaint->attachment_path);

        $this->assertNotNull($complaint->payment);
        $this->assertEquals('bank_transfer', $complaint->payment->payment_method);
        Storage::disk('local')->assertExists($complaint->payment->payment_proof);
    }

    public function test_idor_protection_on_complaints_and_files(): void
    {
        Storage::fake('local');

        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();
        $category = ComplaintCategory::first();

        $path = UploadedFile::fake()->image('rahasia.jpg')->store('complaints/attachments', 'local');

        $complaint = Complaint::create([
            'user_id' => $merchant->id,
            'category_id' => $category->id,
            'title' => 'Keluhan Privat Pedagang',
            'description' => 'Deskripsi keluhan.',
            'attachment_path' => $path,
            'status' => 'pending',
        ]);

        // Owner can view & download
        $this->actingAs($merchant)->get("/user/dashboard")
            ->assertStatus(200)
            ->assertSee($category->name)
            ->assertDontSee("{$complaint->id} &mdash; {$category->name}", false);
        $this->actingAs($merchant)->get("/user/complaints")
            ->assertStatus(200)
            ->assertSee('Kategori')
            ->assertSee('Pasar Tujuan')
            ->assertSee('Tanggal')
            ->assertSee('Status')
            ->assertSee('Aksi')
            ->assertSee('Rincian')
            ->assertDontSee('Nomor Pengaduan');
        $this->actingAs($merchant)->get("/user/complaints/{$complaint->id}")
            ->assertStatus(200)
            ->assertDontSee('Unduh Lampiran');
        $this->actingAs($merchant)->get("/user/complaints/{$complaint->id}/attachment")->assertStatus(404);

        // Another user cannot view (IDOR prevention) and attachment download route is disabled
        $this->actingAs($visitor)->get("/user/complaints/{$complaint->id}")->assertStatus(403);
        $this->actingAs($visitor)->get("/user/complaints/{$complaint->id}/attachment")->assertStatus(404);
    }

    public function test_admin_can_update_complaint_and_verify_payment(): void
    {
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $category = ComplaintCategory::where('slug', 'retribusi')->first();

        $complaint = Complaint::create([
            'user_id' => $merchant->id,
            'category_id' => $category->id,
            'target_market_name' => 'Pasar Cinde Palembang',
            'market_location' => 'Lantai 1, Kios B-05',
            'title' => 'Cek Pembayaran',
            'description' => 'Mohon dicek.',
            'status' => 'pending',
        ]);

        // Admin dashboard shows simplified 4 complaint cards & 2 payment cards
        $adminDash = $this->actingAs($admin)->get('/admin/dashboard');
        $adminDash->assertStatus(200);
        $adminDash->assertSee('Total Pengaduan');
        $adminDash->assertSee('Menunggu Keputusan');
        $adminDash->assertSee('Pengaduan Diterima');
        $adminDash->assertSee('Pengaduan Ditolak');
        $adminDash->assertDontSee('Menunggu Tindakan');
        $adminDash->assertDontSee('Sedang Diproses');
        $adminDash->assertDontSee('Pengaduan Selesai');
        $adminDash->assertSee('Belum Dibayar');
        $adminDash->assertSee('Menunggu Verifikasi Pembayaran');
        $adminDash->assertSee('Pengaduan Terbaru');
        $adminDash->assertSee('1. ' . $category->name);
        $adminDash->assertDontSee('1 &mdash; ' . $category->name, false);
        $adminDash->assertDontSee('Aktivitas Terbaru');
        $adminDash->assertSee('<span>Log Aktivitas</span>', false);
        $adminDash->assertDontSee('Total Pengguna');
        $adminDash->assertDontSee('Total Tagihan');
        $adminDash->assertDontSee('Statistik Pengguna &amp; Pengaduan', false);

        // Admin detail view shows target market name, kiosk location, Terima & Tolak buttons
        $adminDetail = $this->actingAs($admin)->get("/admin/complaints/{$complaint->id}");
        $adminDetail->assertStatus(200);
        $adminDetail->assertSee('Pengaduan ' . $complaint->id);
        $adminDetail->assertDontSee('Pengaduan #' . $complaint->id);
        $adminDetail->assertDontSee('Unduh Lampiran');
        $adminDetail->assertSee('Menunggu Keputusan');
        $adminDetail->assertSee('Terima');
        $this->actingAs($admin)->get("/admin/complaints/{$complaint->id}/attachment")->assertStatus(404);
        $adminDetail->assertSee('Tolak');
        $adminDetail->assertSee('Nama atau Alamat Pasar Tujuan');
        $adminDetail->assertSee('Detail Lokasi / Blok Kios');
        $adminDetail->assertSee('Pasar Cinde Palembang');
        $adminDetail->assertSee('Lantai 1, Kios B-05');
        $adminDetail->assertDontSee('<p class="text-gray-500">Jenis Kendala</p>', false);

        // Admin index search by market name without Nomor Pengaduan column
        $adminSearch = $this->actingAs($admin)->get('/admin/complaints?search=Cinde');
        $adminSearch->assertStatus(200);
        $adminSearch->assertDontSee('Nomor Pengaduan');
        $adminSearch->assertSee('/admin/complaints/' . $complaint->id, false);
        $adminSearch->assertSee('Pasar Cinde Palembang');

        // Verify ascending order on admin complaints list without Nomor Pengaduan column
        $secondComplaint = Complaint::create([
            'user_id' => $merchant->id,
            'category_id' => $category->id,
            'target_market_name' => 'Pasar 16 Ilir Palembang',
            'description' => 'Pengaduan kedua.',
            'status' => 'pending',
        ]);
        $adminList = $this->actingAs($admin)->get('/admin/complaints');
        $adminList->assertStatus(200);
        $adminList->assertDontSee('Nomor Pengaduan');
        $adminList->assertSeeInOrder([
            '/admin/complaints/' . $complaint->id,
            '/admin/complaints/' . $secondComplaint->id,
        ], false);

        // Verify ascending order on user complaints list without Nomor Pengaduan column
        $userList = $this->actingAs($merchant)->get('/user/complaints');
        $userList->assertStatus(200);
        $userList->assertDontSee('Nomor Pengaduan');
        $userList->assertSeeInOrder([
            '/user/complaints/' . $complaint->id,
            '/user/complaints/' . $secondComplaint->id,
        ], false);

        $payment = Payment::create([
            'complaint_id' => $complaint->id,
            'payment_method' => 'qris',
            'reference_number' => 'QR-123',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->patch("/admin/complaints/{$complaint->id}/status", [
            'status' => 'accepted',
            'admin_notes' => 'Pengaduan diterima oleh pengelola.',
        ])->assertRedirect();

        $this->assertEquals('accepted', $complaint->fresh()->status);
        $this->assertEquals($admin->id, $complaint->fresh()->handled_by);
        $this->assertNotNull($complaint->fresh()->decided_at);

        // Pengaduan yang sudah diputuskan tidak dapat diputuskan ulang dan tombol keputusan tidak muncul
        $this->actingAs($admin)->patch("/admin/complaints/{$complaint->id}/status", [
            'status' => 'rejected',
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertEquals('accepted', $complaint->fresh()->status);

        $decidedDetail = $this->actingAs($admin)->get("/admin/complaints/{$complaint->id}");
        $decidedDetail->assertSee('Diterima');
        $decidedDetail->assertDontSee('value="accepted"', false);

        // Admin juga dapat menolak pengaduan kedua
        $this->actingAs($admin)->patch("/admin/complaints/{$secondComplaint->id}/status", [
            'status' => 'rejected',
            'admin_notes' => 'Bukti kurang jelas.',
        ])->assertRedirect();
        $this->assertEquals('rejected', $secondComplaint->fresh()->status);

        $this->actingAs($admin)->patch("/admin/payments/{$payment->id}/approve", [
            'admin_notes' => 'Pembayaran valid.',
        ])->assertRedirect();

        $this->assertEquals('verified', $payment->fresh()->status);
        $this->assertEquals($admin->id, $payment->fresh()->verified_by);
        $this->assertNotNull($payment->fresh()->verified_at);
    }

    public function test_admin_crud_categories_types_and_announcements(): void
    {
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();

        // Category CRUD
        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Sanitasi',
            'description' => 'Masalah sanitasi',
            'requires_payment' => '0',
            'is_active' => '1',
        ])->assertRedirect('/admin/categories');

        $category = ComplaintCategory::where('slug', 'sanitasi')->first();
        $this->assertNotNull($category);

        // Type CRUD
        $this->actingAs($admin)->post('/admin/types', [
            'category_id' => $category->id,
            'name' => 'Wastafel Rusak',
            'is_active' => '1',
        ])->assertRedirect('/admin/types');

        $this->assertDatabaseHas('complaint_types', ['name' => 'Wastafel Rusak']);

        // Announcement CRUD & redesigned create page
        $createAnnPage = $this->actingAs($admin)->get('/admin/announcements/create');
        $createAnnPage->assertStatus(200);
        $createAnnPage->assertSee('Buat Pengumuman');
        $createAnnPage->assertSee('Buat informasi terbaru untuk pengguna SIP-PASAR.');
        $createAnnPage->assertSee('Judul Pengumuman');
        $createAnnPage->assertSee('Isi Pengumuman');
        $createAnnPage->assertDontSee('Status Pengumuman');
        $createAnnPage->assertSee('Simpan Pengumuman');
        $createAnnPage->assertSee('Batal');
        $createAnnPage->assertDontSee('Buat Pengumuman Baru');
        $createAnnPage->assertDontSee('name="slug"', false);

        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Jadwal Pembersihan Pasar',
            'content' => 'Pembersihan dilakukan hari Minggu.',
        ])->assertRedirect('/admin/announcements');

        $this->assertDatabaseHas('announcements', [
            'title' => 'Jadwal Pembersihan Pasar',
            'slug' => 'jadwal-pembersihan-pasar',
            'status' => 'published',
        ]);

        $this->actingAs($merchant)->get('/user/dashboard')
            ->assertStatus(200)
            ->assertSee('Jadwal Pembersihan Pasar');

        // Edit Pengumuman: tampilan selaras dengan Buat Pengumuman & update tanpa duplikat
        $announcement = Announcement::where('slug', 'jadwal-pembersihan-pasar')->first();
        $editAnnPage = $this->actingAs($admin)->get("/admin/announcements/{$announcement->id}/edit");
        $editAnnPage->assertStatus(200);
        $editAnnPage->assertSee('Edit Pengumuman');
        $editAnnPage->assertSee('Judul Pengumuman');
        $editAnnPage->assertSee('Isi Pengumuman');
        $editAnnPage->assertSee('Simpan Perubahan');
        $editAnnPage->assertSee('Batal');
        $editAnnPage->assertSee('Jadwal Pembersihan Pasar');
        $editAnnPage->assertDontSee('name="slug"', false);
        $editAnnPage->assertDontSee('name="status"', false);

        $countBefore = Announcement::count();
        $this->actingAs($admin)->put("/admin/announcements/{$announcement->id}", [
            'title' => 'Jadwal Pembersihan Pasar Terbaru',
            'content' => 'Pembersihan dilakukan hari Minggu pagi.',
        ])->assertRedirect('/admin/announcements');

        $this->assertEquals($countBefore, Announcement::count());
        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Jadwal Pembersihan Pasar Terbaru',
            'slug' => 'jadwal-pembersihan-pasar-terbaru',
            'status' => 'published',
        ]);
        $this->actingAs($merchant)->get('/user/dashboard')
            ->assertStatus(200)
            ->assertSee('Jadwal Pembersihan Pasar Terbaru');
    }

    public function test_user_can_update_profile_and_password(): void
    {
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();
        $market = Market::first();

        // 1. Profil Pengunjung: Tidak menampilkan Informasi Lapak atau Pasar Utama
        $visitorView = $this->actingAs($visitor)->get('/user/profile');
        $visitorView->assertStatus(200);
        $visitorView->assertSee('Pengunjung');
        $visitorView->assertSee('Informasi Pribadi');
        $visitorView->assertSee('Keamanan Akun');
        $visitorView->assertSee('Simpan Kata Sandi');
        $visitorView->assertSee('Kata Sandi Saat Ini');
        $visitorView->assertSee('Kata Sandi Baru');
        $visitorView->assertSee('Konfirmasi Kata Sandi Baru');
        $visitorView->assertDontSee('Informasi Lapak');
        $visitorView->assertDontSee('Pasar Utama');
        $visitorView->assertDontSee('Lokasi/Alamat Kios');

        // Pengunjung update profil
        $this->actingAs($visitor)->put('/user/profile', [
            'name' => 'Siti Rahayu Updated',
            'phone' => '081298765432',
            'address' => 'Jl. Mawar No. 10, RT 01/02',
            'email' => 'hacked@sip-pasar.test', // Percobaan manipulasi email
        ])->assertRedirect();

        $visitor->refresh();
        $this->assertEquals('Siti Rahayu Updated', $visitor->name);
        $this->assertEquals('Jl. Mawar No. 10, RT 01/02', $visitor->address);
        $this->assertEquals('pengunjung@sip-pasar.test', $visitor->email); // Email tidak berubah

        // 2. Profil Pedagang: Menampilkan Informasi Lapak, Lokasi/Alamat Kios & Nomor Kios
        $merchantView = $this->actingAs($merchant)->get('/user/profile');
        $merchantView->assertStatus(200);
        $merchantView->assertSee('Pedagang');
        $merchantView->assertSee('Informasi Pribadi');
        $merchantView->assertSee('Informasi Lapak');
        $merchantView->assertSee('Lokasi/Alamat Kios');
        $merchantView->assertDontSee('Pasar Utama');
        $merchantView->assertSee('Nomor Kios/Lapak');
        $merchantView->assertSee('Keamanan Akun');
        $merchantView->assertSee('Simpan Kata Sandi');
        $merchantView->assertSee('Kata Sandi Saat Ini');
        $merchantView->assertSee('Kata Sandi Baru');
        $merchantView->assertSee('Konfirmasi Kata Sandi Baru');

        // Pedagang update profil
        $this->actingAs($merchant)->put('/user/profile', [
            'name' => 'Budi Santoso Updated',
            'phone' => '081999999999',
            'address' => 'Jl. Pasar Baru No. 5',
            'stall_address' => 'Pasar 16 Ilir, Blok A, dekat pintu utara',
            'stall_number' => 'A-99',
        ])->assertRedirect();

        $merchant->refresh();
        $this->assertEquals('Budi Santoso Updated', $merchant->name);
        $this->assertEquals('Jl. Pasar Baru No. 5', $merchant->address);
        $this->assertEquals('Pasar 16 Ilir, Blok A, dekat pintu utara', $merchant->stall_address);
        $this->assertEquals('A-99', $merchant->stall_number);

        // 3. Update password
        $this->actingAs($merchant)->put('/user/profile/password', [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('newpassword123', $merchant->fresh()->password));
    }

    public function test_cleanliness_service_payment_system_lifecycle_and_security(): void
    {
        Storage::fake('local');

        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();
        $market = Market::first();

        // 1. Pengunjung TIDAK dapat mengakses fitur pembayaran (403)
        $this->actingAs($visitor)->get('/user/payments')->assertStatus(403);

        // 2. Administrator membuka halaman Buat Tagihan Baru (5 kolom sederhana tanpa Jenis Pembayaran & Keterangan)
        $billCreatePage = $this->actingAs($admin)->get('/admin/bills/create');
        $billCreatePage->assertStatus(200);
        $billCreatePage->assertSee('Buat Tagihan Baru');
        $billCreatePage->assertSee('Pilih Pedagang');
        $billCreatePage->assertSee('Pilih Pasar');
        $billCreatePage->assertSee('Periode Tagihan');
        $billCreatePage->assertSee('Nominal Tagihan (Rp)');
        $billCreatePage->assertSee('Tanggal Jatuh Tempo');
        $billCreatePage->assertSee('Simpan Tagihan');
        $billCreatePage->assertDontSee('Jenis Pembayaran');
        $billCreatePage->assertDontSee('Keterangan (opsional)');
        $billCreatePage->assertDontSee('text-red-500">*</span>', false);
        $billCreatePage->assertDontSee('>Batal<', false);

        // Administrator membuat tagihan baru untuk pedagang (tanpa mengirim payment_type)
        $createResponse = $this->actingAs($admin)->post('/admin/bills', [
            'user_id' => $merchant->id,
            'market_id' => $market->id,
            'billing_period' => 'Desember 2026',
            'amount' => 50000,
            'due_date' => '2026-12-31',
        ]);
        $createResponse->assertRedirect('/admin/bills');

        $bill = Payment::where('user_id', $merchant->id)
            ->where('billing_period', 'Desember 2026')
            ->first();

        $this->assertNotNull($bill);
        $this->assertEquals('unpaid', $bill->status);
        $this->assertEquals('Pembayaran Layanan Kebersihan Pasar', $bill->payment_type);
        $this->assertEquals(50000, $bill->amount);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'create_bill',
            'subject_id' => $bill->id,
        ]);

        // 3. Pedagang dapat melihat tagihan pada halaman Pembayaran Saya
        $indexResponse = $this->actingAs($merchant)->get('/user/payments');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Lihat tagihan dan riwayat pembayaran Anda.');
        $indexResponse->assertSee('Nomor Tagihan');
        $indexResponse->assertSee('Periode');
        $indexResponse->assertSee('Jatuh Tempo');
        $indexResponse->assertSee('Nominal');
        $indexResponse->assertSee('Status');
        $indexResponse->assertSee('Aksi');
        $indexResponse->assertSee($bill->bill_number);
        $indexResponse->assertSee('Desember 2026');
        $indexResponse->assertSee('Belum Dibayar');
        $indexResponse->assertSee('Bayar');

        // 4. Pedagang dapat melihat detail tagihan dan info rekening tujuan
        $detailResponse = $this->actingAs($merchant)->get("/user/payments/{$bill->id}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Bank Mandiri');
        $detailResponse->assertSee('123-00-9876543-2');
        $detailResponse->assertSee('UPTD Pengelola Pasar Rakyat');

        // 5. Anti-IDOR: Pengunjung & User lain tidak bisa melihat tagihan ini
        $this->actingAs($visitor)->get("/user/payments/{$bill->id}")->assertStatus(403);

        // 6. Pedagang mengunggah bukti transfer
        $proofFile = UploadedFile::fake()->image('bukti_transfer.jpg');
        $payResponse = $this->actingAs($merchant)->post("/user/payments/{$bill->id}/pay", [
            'transfer_date' => now()->toDateString(),
            'payment_proof' => $proofFile,
            'user_notes' => 'Sudah ditransfer via mobile banking.',
        ]);
        $payResponse->assertRedirect("/user/payments/{$bill->id}");

        $bill->refresh();
        $this->assertEquals('pending', $bill->status);
        $this->assertNotNull($bill->proof_path);
        Storage::disk('local')->assertExists($bill->proof_path);

        // 7. Administrator dapat melihat bukti pembayaran dan halaman Rincian Tagihan (tidak ada menu Verifikasi Pembayaran di sidebar)
        $this->actingAs($admin)->get("/admin/payments/{$bill->id}/proof")->assertStatus(200);
        $adminBillDetail = $this->actingAs($admin)->get("/admin/bills/{$bill->id}");
        $adminBillDetail->assertStatus(200);
        $adminBillDetail->assertSee('Terima');
        $adminBillDetail->assertSee('Tolak');
        $adminBillDetail->assertDontSee('<span>Verifikasi Pembayaran</span>', false);

        // 8. Administrator menolak pembayaran (tanpa wajib mengisi alasan penolakan)
        $rejectResponse = $this->actingAs($admin)->patch("/admin/payments/{$bill->id}/reject", []);
        $rejectResponse->assertRedirect("/admin/bills/{$bill->id}");

        $bill->refresh();
        $this->assertEquals('rejected', $bill->status);
        $this->assertEquals('Pembayaran ditolak oleh administrator.', $bill->rejection_reason);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'reject_payment',
            'subject_id' => $bill->id,
        ]);

        // 9. Pedagang melihat status ditolak pada halaman detail
        $this->actingAs($merchant)->get("/user/payments/{$bill->id}")
            ->assertStatus(200)
            ->assertSee('Pembayaran Sebelumnya Ditolak')
            ->assertSee('Pembayaran ditolak oleh administrator.');

        // 10. Pedagang mengunggah ulang bukti transfer
        $newProof = UploadedFile::fake()->image('bukti_transfer_jelas.png');
        $this->actingAs($merchant)->post("/user/payments/{$bill->id}/pay", [
            'transfer_date' => now()->toDateString(),
            'payment_proof' => $newProof,
            'user_notes' => 'Ini bukti transfer yang sudah jelas.',
        ])->assertRedirect("/user/payments/{$bill->id}");

        $bill->refresh();
        $this->assertEquals('pending', $bill->status);

        // 11. Administrator memverifikasi dan menyetujui pembayaran
        $approveResponse = $this->actingAs($admin)->patch("/admin/payments/{$bill->id}/approve", [
            'admin_notes' => 'Bukti valid, lunas.',
        ]);
        $approveResponse->assertRedirect("/admin/bills/{$bill->id}");

        // Pastikan pembayaran yang sudah terverifikasi tidak dapat diverifikasi ulang
        $this->actingAs($admin)->patch("/admin/payments/{$bill->id}/approve", [])
            ->assertRedirect("/admin/bills/{$bill->id}")
            ->assertSessionHas('error');

        $bill->refresh();
        $this->assertEquals('verified', $bill->status);
        $this->assertEquals($admin->id, $bill->verified_by);
        $this->assertNotNull($bill->verified_at);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'verify_payment',
            'subject_id' => $bill->id,
        ]);

        // 12. Pedagang melihat status terverifikasi dan tidak dapat mengirim ulang
        $this->actingAs($merchant)->get("/user/payments/{$bill->id}")
            ->assertStatus(200)
            ->assertSee('Pembayaran Telah Terverifikasi Resmi');

        // Percobaan kirim ulang pada tagihan yang sudah terverifikasi dicegah
        $this->actingAs($merchant)->post("/user/payments/{$bill->id}/pay", [
            'transfer_date' => now()->toDateString(),
            'payment_proof' => UploadedFile::fake()->image('coba.jpg'),
        ])->assertSessionHas('error');

        // 13. Pedagang dapat mengunduh bukti miliknya sendiri secara aman
        $this->actingAs($merchant)->get("/user/payments/{$bill->id}/proof")->assertStatus(200);

        // User lain tidak dapat mengunduh bukti milik pedagang ini (IDOR prevention)
        $this->actingAs($visitor)->get("/user/payments/{$bill->id}/proof")->assertStatus(403);

        // 14. Admin melihat halaman pengaturan yang disederhanakan dan dapat memperbarui pengaturan
        $settingsPage = $this->actingAs($admin)->get('/admin/payment-settings');
        $settingsPage->assertStatus(200);
        $settingsPage->assertSee('Informasi rekening dan tarif merupakan data simulasi untuk keperluan pengujian sistem SIP-PASAR.');
        $settingsPage->assertSee('Informasi Rekening Tujuan');
        $settingsPage->assertSee('Petunjuk Pembayaran');
        $settingsPage->assertSee('Pengaturan Tarif Pembayaran');
        $settingsPage->assertSee('Simpan Pengaturan');
        $settingsPage->assertDontSee('Catatan Legalitas / Keterangan Simulasi');
        $settingsPage->assertDontSee('Tandai Rekening & Tarif sebagai Data Simulasi');

        $this->actingAs($admin)->put('/admin/payment-settings', [
            'bank_name' => 'Bank Mandiri UPTD',
            'bank_account_number' => '999-00-1111222-3',
            'bank_account_holder' => 'UPTD Pasar Induk',
            'payment_instructions' => "1. Cek tagihan.\n2. Lakukan transfer simulasi.\n3. Unggah bukti.",
            'simulation_rate' => 60000,
            'billing_period_type' => 'Bulanan',
            'is_active' => '1',
        ])->assertRedirect();

        $settings = PaymentSetting::getSettings();
        $this->assertEquals('Bank Mandiri UPTD', $settings->bank_name);
        $this->assertEquals(60000, $settings->simulation_rate);

        // Pedagang melihat petunjuk pembayaran terbaru pada halaman rincian tagihan
        $this->actingAs($merchant)->get("/user/payments/{$bill->id}")
            ->assertStatus(200)
            ->assertSee('Bank Mandiri UPTD')
            ->assertSee('Cek tagihan.')
            ->assertSee('Lakukan transfer simulasi.')
            ->assertSee('Unggah bukti.');
    }

    public function test_video_documentation_upload_validation_and_admin_playback(): void
    {
        Storage::fake('local');

        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();
        $category = ComplaintCategory::where('slug', '!=', 'retribusi')->first() ?? ComplaintCategory::first();

        // 1. Form create menampilkan label & keterangan video dokumentasi
        $this->actingAs($visitor)->get('/user/complaints/create')
            ->assertStatus(200)
            ->assertSee('Video Dokumentasi Pengaduan')
            ->assertSee('Format: MP4 atau WebM. Maksimal ukuran file 100 MB.')
            ->assertDontSee('Lampiran Foto/Dokumen');

        // 2. Tolak format non-video (JPG, PDF)
        $this->actingAs($visitor)->post('/user/complaints', [
            'category_id' => $category->id,
            'target_market_name' => 'Pasar Cinde Palembang',
            'description' => 'Lampiran foto harus ditolak.',
            'attachment' => UploadedFile::fake()->image('foto.jpg'),
        ])->assertSessionHasErrors(['attachment']);

        $this->actingAs($merchant)->post('/user/complaints', [
            'category_id' => $category->id,
            'target_market_name' => 'Pasar 16 Ilir Palembang',
            'description' => 'Lampiran PDF harus ditolak.',
            'attachment' => UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf'),
        ])->assertSessionHasErrors(['attachment']);

        // 3. Tolak video melebihi 100 MB (102400 KB)
        $this->actingAs($visitor)->post('/user/complaints', [
            'category_id' => $category->id,
            'target_market_name' => 'Pasar Cinde Palembang',
            'description' => 'Video terlalu besar.',
            'attachment' => UploadedFile::fake()->create('terlalu-besar.mp4', 102401, 'video/mp4'),
        ])->assertSessionHasErrors(['attachment']);

        // 4. Pengunjung berhasil unggah video MP4
        $this->actingAs($visitor)->post('/user/complaints', [
            'category_id' => $category->id,
            'target_market_name' => 'Pasar Cinde Palembang',
            'description' => 'Video dokumentasi dari pengunjung.',
            'attachment' => UploadedFile::fake()->create('video-pengunjung.mp4', 2048, 'video/mp4'),
        ])->assertRedirect('/user/complaints');

        // 5. Pedagang berhasil unggah video WebM
        $this->actingAs($merchant)->post('/user/complaints', [
            'category_id' => $category->id,
            'target_market_name' => 'Pasar 16 Ilir Palembang',
            'description' => 'Video dokumentasi dari pedagang.',
            'attachment' => UploadedFile::fake()->create('video-pedagang.webm', 3072, 'video/webm'),
        ])->assertRedirect('/user/complaints');

        // 6. Pengaduan tanpa video
        $this->actingAs($visitor)->post('/user/complaints', [
            'category_id' => $category->id,
            'target_market_name' => 'Pasar Km 5 Palembang',
            'description' => 'Pengaduan tanpa video dokumentasi.',
        ])->assertRedirect('/user/complaints');

        $visitorComplaint = Complaint::where('description', 'Video dokumentasi dari pengunjung.')->first();
        $merchantComplaint = Complaint::where('description', 'Video dokumentasi dari pedagang.')->first();
        $noVideoComplaint = Complaint::where('description', 'Pengaduan tanpa video dokumentasi.')->first();

        $this->assertNotNull($visitorComplaint);
        $this->assertNotNull($merchantComplaint);
        $this->assertNotNull($noVideoComplaint);

        Storage::disk('local')->assertExists($visitorComplaint->attachment_path);
        Storage::disk('local')->assertExists($merchantComplaint->attachment_path);

        $this->assertEquals('video-pengunjung.mp4', $visitorComplaint->video_filename);
        $this->assertEquals('video/mp4', $visitorComplaint->video_mime_type);
        $this->assertEquals('video-pedagang.webm', $merchantComplaint->video_filename);
        $this->assertEquals('video/webm', $merchantComplaint->video_mime_type);
        $this->assertNotEquals($visitorComplaint->attachment_path, $merchantComplaint->attachment_path);

        // 7. Admin melihat HTML5 video player langsung pada detail pengaduan masing-masing (tidak tertukar)
        $this->actingAs($admin)->get("/admin/complaints/{$visitorComplaint->id}")
            ->assertStatus(200)
            ->assertSee('Video Dokumentasi Pengaduan')
            ->assertSee('<video controls preload="metadata"', false)
            ->assertSee("/admin/complaints/{$visitorComplaint->id}/video", false)
            ->assertSee('video-pengunjung.mp4')
            ->assertSee('2 MB')
            ->assertDontSee('video-pedagang.webm');

        $this->actingAs($admin)->get("/admin/complaints/{$merchantComplaint->id}")
            ->assertStatus(200)
            ->assertSee('Video Dokumentasi Pengaduan')
            ->assertSee('<video controls preload="metadata"', false)
            ->assertSee("/admin/complaints/{$merchantComplaint->id}/video", false)
            ->assertSee('video-pedagang.webm')
            ->assertSee('3 MB')
            ->assertDontSee('video-pengunjung.mp4');

        // 8. Admin melihat pesan kosong jika tidak ada video
        $this->actingAs($admin)->get("/admin/complaints/{$noVideoComplaint->id}")
            ->assertStatus(200)
            ->assertSee('Video Dokumentasi Pengaduan')
            ->assertSee('Tidak ada video dokumentasi yang dilampirkan.')
            ->assertDontSee('<video controls', false);

        // 9. Endpoint streaming video hanya untuk Admin (inline playback)
        $streamRes = $this->actingAs($admin)->get("/admin/complaints/{$visitorComplaint->id}/video");
        $streamRes->assertStatus(200);
        $this->assertStringContainsString('video/mp4', (string) $streamRes->headers->get('Content-Type'));
        $this->assertStringContainsString('inline', (string) $streamRes->headers->get('Content-Disposition'));

        // Non-admin tidak boleh mengakses endpoint streaming admin
        $this->actingAs($visitor)->get("/admin/complaints/{$visitorComplaint->id}/video")->assertStatus(403);
        $this->actingAs($merchant)->get("/admin/complaints/{$visitorComplaint->id}/video")->assertStatus(403);
    }

    public function test_admin_activity_logs_human_labels_pagination_and_filters(): void
    {
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $secondAdmin = User::create([
            'name' => 'Admin Pasar Kedua',
            'email' => 'admin2@sip-pasar.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'verified',
        ]);

        // Buat 12 log aktivitas lintas waktu (terbaru & lama)
        for ($i = 1; $i <= 12; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            ActivityLog::create([
                'user_id' => $i === 1 ? $secondAdmin->id : $admin->id,
                'action' => match ($i) {
                    1 => 'create_announcement',
                    2 => 'verify_payment',
                    3 => 'update_complaint_status',
                    4 => 'custom_audit_action',
                    default => 'login',
                },
                'description' => "Aktivitas historis nomor {$num}",
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subDays(13 - $i),
            ]);
        }

        // 1. Halaman default: 5 per halaman, tanpa dropdown Tampilkan, tanpa IP Address, label Bahasa Indonesia
        $page1 = $this->actingAs($admin)->get('/admin/activity-logs');
        $page1->assertStatus(200);
        $page1->assertSee('Log Aktivitas Administrator');
        $page1->assertDontSee('IP Address');
        $page1->assertDontSee('127.0.0.1');
        $page1->assertDontSee('font-mono');
        $page1->assertDontSee('name="per_page"', false);
        $page1->assertDontSee('>Tampilkan<', false);
        $page1->assertSee('Menampilkan 1–5 dari 12 aktivitas');
        $page1->assertSee('Sebelumnya');
        $page1->assertSee('Selanjutnya');
        // Terbaru (nomor 12..08) di halaman 1
        $page1->assertSee('Aktivitas historis nomor 12');
        $page1->assertSee('Aktivitas historis nomor 08');
        $page1->assertDontSee('Aktivitas historis nomor 07');

        // 2. Halaman 2 menampilkan aktivitas ke-6..10
        $page2 = $this->actingAs($admin)->get('/admin/activity-logs?page=2');
        $page2->assertStatus(200);
        $page2->assertSee('Menampilkan 6–10 dari 12 aktivitas');
        $page2->assertSee('Aktivitas historis nomor 07');
        $page2->assertSee('Custom Audit Action');
        $page2->assertSee('Mengubah Status Pengaduan');

        // 3. Halaman 3 menampilkan aktivitas ke-11..12 (terlama)
        $page3 = $this->actingAs($admin)->get('/admin/activity-logs?page=3');
        $page3->assertStatus(200);
        $page3->assertSee('Menampilkan 11–12 dari 12 aktivitas');
        $page3->assertSee('Aktivitas historis nomor 02');
        $page3->assertSee('Memverifikasi Pembayaran');
        $page3->assertSee('Aktivitas historis nomor 01');
        $page3->assertSee('Membuat Pengumuman');
        $page3->assertDontSee('>create_announcement<', false);
        $page3->assertDontSee('>verify_payment<', false);

        // 4. Query parameter per_page diabaikan (tetap 5 baris per halaman)
        $forcedPerPage = $this->actingAs($admin)->get('/admin/activity-logs?per_page=20');
        $forcedPerPage->assertStatus(200);
        $forcedPerPage->assertSee('Menampilkan 1–5 dari 12 aktivitas');

        // 5. Pencarian nama administrator & filter jenis aktivitas & tanggal + persistensi pagination
        $searchAdmin = $this->actingAs($admin)->get('/admin/activity-logs?search=Admin+Pasar+Kedua');
        $searchAdmin->assertStatus(200);
        $searchAdmin->assertSee('Aktivitas historis nomor 01');
        $searchAdmin->assertDontSee('Aktivitas historis nomor 02');

        $filterAction = $this->actingAs($admin)->get('/admin/activity-logs?action=login');
        $filterAction->assertStatus(200);
        $filterAction->assertSee('Menampilkan 1–5 dari 8 aktivitas');
        $filterAction->assertSee('action=login&amp;page=2', false);

        $filterActionPage2 = $this->actingAs($admin)->get('/admin/activity-logs?action=login&page=2');
        $filterActionPage2->assertStatus(200);
        $filterActionPage2->assertSee('Menampilkan 6–8 dari 8 aktivitas');

        $targetDate = now()->subDays(11)->toDateString();
        $filterDate = $this->actingAs($admin)->get("/admin/activity-logs?date_from={$targetDate}&date_to={$targetDate}");
        $filterDate->assertStatus(200);
        $filterDate->assertSee('Aktivitas historis nomor 02');
        $filterDate->assertDontSee('Aktivitas historis nomor 12');
    }

    public function test_admin_users_and_complaints_paginate_five_per_page_and_preserve_filters(): void
    {
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $category = ComplaintCategory::first();

        // Buat 6 user tambahan dengan status pending agar total > 5
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            User::create([
                'name' => "Warga Pasar {$num}",
                'email' => "warga{$num}@sip-pasar.test",
                'password' => bcrypt('password'),
                'role' => 'user',
                'user_type' => 'visitor',
                'status' => 'pending',
                'created_at' => now()->subMinutes(10 - $i),
            ]);
        }

        $usersPage1 = $this->actingAs($admin)->get('/admin/users?status=pending&search=Warga+Pasar');
        $usersPage1->assertStatus(200);
        $usersPage1->assertSee('Menampilkan 1–5 dari 6 data');
        $usersPage1->assertSee('Sebelumnya');
        $usersPage1->assertSee('Selanjutnya');
        $usersPage1->assertSee('status=pending&amp;search=Warga%20Pasar&amp;page=2', false);

        $usersPage2 = $this->actingAs($admin)->get('/admin/users?status=pending&search=Warga+Pasar&page=2');
        $usersPage2->assertStatus(200);
        $usersPage2->assertSee('Menampilkan 6–6 dari 6 data');

        // Buat 7 pengaduan agar total > 5
        for ($i = 1; $i <= 7; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Complaint::create([
                'user_id' => $merchant->id,
                'category_id' => $category->id,
                'target_market_name' => "Pasar Uji {$num}",
                'description' => "Deskripsi pengaduan {$num}",
                'status' => 'pending',
            ]);
        }

        $complaintsPage1 = $this->actingAs($admin)->get('/admin/complaints?status=pending');
        $complaintsPage1->assertStatus(200);
        $complaintsPage1->assertDontSee('Nomor Pengaduan');
        $complaintsPage1->assertSee('Nama Pelapor');
        $complaintsPage1->assertSee('Pasar Uji 01');
        $complaintsPage1->assertSee('Pasar Uji 05');
        $complaintsPage1->assertDontSee('Pasar Uji 06');
        $complaintsPage1->assertSee('Sebelumnya');
        $complaintsPage1->assertSee('Selanjutnya');
        $complaintsPage1->assertSee('status=pending&amp;page=2', false);

        $complaintsPage2 = $this->actingAs($admin)->get('/admin/complaints?status=pending&page=2');
        $complaintsPage2->assertStatus(200);
        $complaintsPage2->assertSee('Pasar Uji 06');
        $complaintsPage2->assertSee('Pasar Uji 07');
    }

    public function test_admin_bills_categories_types_announcements_paginate_five_per_page(): void
    {
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $market = Market::first();
        $category = ComplaintCategory::first();

        // 1. Daftar Tagihan: 6 tagihan -> 5 di halaman 1, 1 di halaman 2, filter terjaga
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Payment::create([
                'bill_number' => "TAG-PAGE-{$num}",
                'user_id' => $merchant->id,
                'market_id' => $market->id,
                'created_by' => $admin->id,
                'payment_type' => 'Layanan Kebersihan',
                'billing_period' => 'Desember 2026',
                'amount' => 50000,
                'due_date' => now()->addDays(10),
                'status' => 'unpaid',
            ]);
        }

        $billsPage1 = $this->actingAs($admin)->get('/admin/bills?status=unpaid&search=TAG-PAGE');
        $billsPage1->assertStatus(200);
        $billsPage1->assertSee('Menampilkan 1–5 dari 6 data');
        $billsPage1->assertSee('TAG-PAGE-06');
        $billsPage1->assertSee('TAG-PAGE-02');
        $billsPage1->assertDontSee('TAG-PAGE-01');
        $billsPage1->assertSee('Sebelumnya');
        $billsPage1->assertSee('Selanjutnya');
        $billsPage1->assertSee('status=unpaid&amp;search=TAG-PAGE&amp;page=2', false);

        $billsPage2 = $this->actingAs($admin)->get('/admin/bills?status=unpaid&search=TAG-PAGE&page=2');
        $billsPage2->assertStatus(200);
        $billsPage2->assertSee('Menampilkan 6–6 dari 6 data');
        $billsPage2->assertSee('TAG-PAGE-01');

        // 2. Kategori Pengaduan: pastikan total > 5
        for ($i = 1; $i <= 5; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            ComplaintCategory::create([
                'name' => "Kategori Ekstra {$num}",
                'slug' => "kategori-ekstra-{$num}",
                'is_active' => true,
            ]);
        }

        $catsPage1 = $this->actingAs($admin)->get('/admin/categories');
        $catsPage1->assertStatus(200);
        $catsPage1->assertSee('Menampilkan 1–5 dari 11 data');
        $catsPage1->assertSee('Sebelumnya');
        $catsPage1->assertSee('Selanjutnya');
        $catsPage1->assertDontSee('Kategori Ekstra 04');

        $catsPage2 = $this->actingAs($admin)->get('/admin/categories?page=2');
        $catsPage2->assertStatus(200);
        $catsPage2->assertSee('Menampilkan 6–10 dari 11 data');
        $catsPage2->assertSee('Kategori Ekstra 04');

        // 3. Jenis Kendala: pastikan total > 5
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            ComplaintType::create([
                'category_id' => $category->id,
                'name' => "Kendala Ekstra {$num}",
                'slug' => "kendala-ekstra-{$num}",
                'is_active' => true,
            ]);
        }

        $typesPage1 = $this->actingAs($admin)->get('/admin/types');
        $typesPage1->assertStatus(200);
        $typesPage1->assertSee('Menampilkan 1–5 dari');
        $typesPage1->assertSee('Sebelumnya');
        $typesPage1->assertSee('Selanjutnya');
        $typesPage1->assertDontSee('Kendala Ekstra 06');

        $typesPage2 = $this->actingAs($admin)->get('/admin/types?page=2');
        $typesPage2->assertStatus(200);
        $typesPage2->assertSee('Menampilkan 6–10 dari');
        $typesPage2->assertSee('Keamanan');

        // 4. Pengumuman: 6 pengumuman -> 5 di halaman 1 (terbaru), 1 di halaman 2 (terlama)
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Announcement::create([
                'title' => "Pengumuman Uji {$num}",
                'slug' => "pengumuman-uji-{$num}",
                'content' => "Isi pengumuman {$num}",
                'status' => 'published',
                'published_at' => now()->subDays(10 - $i),
                'created_by' => $admin->id,
            ]);
        }

        $annPage1 = $this->actingAs($admin)->get('/admin/announcements');
        $annPage1->assertStatus(200);
        $annPage1->assertSee('Sebelumnya');
        $annPage1->assertSee('Selanjutnya');
        $annPage1->assertSee('Pengumuman Uji 06');
        $annPage1->assertDontSee('Pengumuman Uji 01');

        $annPage2 = $this->actingAs($admin)->get('/admin/announcements?page=2');
        $annPage2->assertStatus(200);
        $annPage2->assertSee('Pengumuman Uji 01');
    }

    public function test_user_payments_and_complaints_paginate_five_per_page(): void
    {
        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();
        $market = Market::first();
        $category = ComplaintCategory::first();

        // A. Pembayaran Pedagang: 6 tagihan -> 5 di halaman 1, 1 di halaman 2, filter terjaga
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Payment::create([
                'bill_number' => "TAG-USER-{$num}",
                'user_id' => $merchant->id,
                'market_id' => $market->id,
                'created_by' => $admin->id,
                'payment_type' => 'Layanan Kebersihan',
                'billing_period' => 'Januari 2027',
                'amount' => 50000,
                'due_date' => now()->addDays($i),
                'status' => 'unpaid',
            ]);
        }

        $payPage1 = $this->actingAs($merchant)->get('/user/payments?status=unpaid&billing_period=Januari+2027');
        $payPage1->assertStatus(200);
        $payPage1->assertSee('Menampilkan 1–5 dari 6 data');
        $payPage1->assertSee('TAG-USER-06');
        $payPage1->assertSee('TAG-USER-02');
        $payPage1->assertDontSee('TAG-USER-01');
        $payPage1->assertSee('Sebelumnya');
        $payPage1->assertSee('Selanjutnya');
        $payPage1->assertSee('status=unpaid&amp;billing_period=Januari%202027&amp;page=2', false);

        $payPage2 = $this->actingAs($merchant)->get('/user/payments?status=unpaid&billing_period=Januari+2027&page=2');
        $payPage2->assertStatus(200);
        $payPage2->assertSee('Menampilkan 6–6 dari 6 data');
        $payPage2->assertSee('TAG-USER-01');

        // B. Pengaduan Pengunjung: 6 pengaduan milik Pengunjung
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Complaint::create([
                'user_id' => $visitor->id,
                'category_id' => $category->id,
                'target_market_name' => "Pasar Pengunjung {$num}",
                'description' => "Pengaduan pengunjung {$num}",
                'status' => 'pending',
            ]);
        }

        // C. Pengaduan Pedagang: 6 pengaduan milik Pedagang (tidak tercampur dengan Pengunjung)
        for ($i = 1; $i <= 6; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Complaint::create([
                'user_id' => $merchant->id,
                'category_id' => $category->id,
                'target_market_name' => "Pasar Pedagang {$num}",
                'description' => "Pengaduan pedagang {$num}",
                'status' => 'pending',
            ]);
        }

        $visitorPage1 = $this->actingAs($visitor)->get('/user/complaints');
        $visitorPage1->assertStatus(200);
        $visitorPage1->assertSee('Buat Pengaduan');
        $visitorPage1->assertSee('Rincian');
        $visitorPage1->assertSee('Menampilkan 1–5 dari 6 data');
        $visitorPage1->assertSee('Pasar Pengunjung 01');
        $visitorPage1->assertSee('Pasar Pengunjung 05');
        $visitorPage1->assertDontSee('Pasar Pengunjung 06');
        $visitorPage1->assertDontSee('Pasar Pedagang 01');
        $visitorPage1->assertSee('Sebelumnya');
        $visitorPage1->assertSee('Selanjutnya');

        $visitorPage2 = $this->actingAs($visitor)->get('/user/complaints?page=2');
        $visitorPage2->assertStatus(200);
        $visitorPage2->assertSee('Menampilkan 6–6 dari 6 data');
        $visitorPage2->assertSee('Pasar Pengunjung 06');

        $merchantPage1 = $this->actingAs($merchant)->get('/user/complaints');
        $merchantPage1->assertStatus(200);
        $merchantPage1->assertSee('Buat Pengaduan');
        $merchantPage1->assertSee('Rincian');
        $merchantPage1->assertSee('Menampilkan 1–5 dari 6 data');
        $merchantPage1->assertSee('Pasar Pedagang 01');
        $merchantPage1->assertSee('Pasar Pedagang 05');
        $merchantPage1->assertDontSee('Pasar Pedagang 06');
        $merchantPage1->assertDontSee('Pasar Pengunjung 01');
        $merchantPage1->assertSee('Sebelumnya');
        $merchantPage1->assertSee('Selanjutnya');

        $merchantPage2 = $this->actingAs($merchant)->get('/user/complaints?page=2');
        $merchantPage2->assertStatus(200);
        $merchantPage2->assertSee('Menampilkan 6–6 dari 6 data');
        $merchantPage2->assertSee('Pasar Pedagang 06');
    }

    public function test_admin_announcement_video_upload_replace_remove_and_playback(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();

        // 1. Form create & edit memiliki enctype multipart/form-data dan komponen Video Pengumuman
        $this->actingAs($admin)->get('/admin/announcements/create')
            ->assertStatus(200)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('Video Pengumuman')
            ->assertSee('MP4, MOV, dan WebM');

        // 2. Tolak format non-video (JPG) dan ukuran > 100 MB
        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Format Salah',
            'content' => 'Isi pengumuman',
            'video' => UploadedFile::fake()->image('gambar.jpg'),
        ])->assertSessionHasErrors(['video']);

        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Terlalu Besar',
            'content' => 'Isi pengumuman',
            'video' => UploadedFile::fake()->create('terlalu-besar.mp4', 102401, 'video/mp4'),
        ])->assertSessionHasErrors(['video']);

        // 3. Membuat pengumuman tanpa video tetap berfungsi normal
        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Tanpa Video',
            'content' => 'Informasi teks saja tanpa video.',
        ])->assertRedirect('/admin/announcements');

        $noVideo = Announcement::where('title', 'Pengumuman Tanpa Video')->first();
        $this->assertNotNull($noVideo);
        $this->assertNull($noVideo->video_path);

        $this->actingAs($merchant)->get("/user/announcements/{$noVideo->id}")
            ->assertStatus(200)
            ->assertSee('Pengumuman Tanpa Video')
            ->assertDontSee('<video controls', false);

        // 4. Membuat pengumuman dengan video MP4
        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Dengan Video',
            'content' => 'Simak video sosialisasi pasar rakyat.',
            'video' => UploadedFile::fake()->create('sosialisasi.mp4', 2048, 'video/mp4'),
        ])->assertRedirect('/admin/announcements');

        $withVideo = Announcement::where('title', 'Pengumuman Dengan Video')->first();
        $this->assertNotNull($withVideo);
        $this->assertNotNull($withVideo->video_path);
        $this->assertStringStartsWith('videos/announcements/', $withVideo->video_path);
        Storage::disk('public')->assertExists($withVideo->video_path);

        // 5. Video tampil pada daftar Admin, daftar User Dashboard, dan detail pengumuman User
        $this->actingAs($admin)->get('/admin/announcements')
            ->assertStatus(200)
            ->assertSee('Pengumuman Dengan Video')
            ->assertSee('<video controls preload="metadata"', false)
            ->assertSee($withVideo->video_url, false);

        $this->actingAs($merchant)->get('/user/dashboard')
            ->assertStatus(200)
            ->assertSee('Pengumuman Dengan Video')
            ->assertSee('<video controls preload="metadata"', false)
            ->assertSee($withVideo->video_url, false);

        $this->actingAs($merchant)->get("/user/announcements/{$withVideo->id}")
            ->assertStatus(200)
            ->assertSee('Pengumuman Dengan Video')
            ->assertSee('<video controls preload="metadata"', false)
            ->assertSee($withVideo->video_url, false);

        // 6. Edit dan ganti video -> video lama terhapus, video baru tersimpan
        $oldVideoPath = $withVideo->video_path;
        $this->actingAs($admin)->put("/admin/announcements/{$withVideo->id}", [
            'title' => 'Pengumuman Video Baru',
            'content' => 'Video telah diperbarui.',
            'video' => UploadedFile::fake()->create('sosialisasi-baru.webm', 1536, 'video/webm'),
        ])->assertRedirect('/admin/announcements');

        $withVideo->refresh();
        $this->assertNotEquals($oldVideoPath, $withVideo->video_path);
        Storage::disk('public')->assertMissing($oldVideoPath);
        Storage::disk('public')->assertExists($withVideo->video_path);

        // 7. Hapus video tanpa menghapus pengumuman (remove_video = 1)
        $replacedVideoPath = $withVideo->video_path;
        $this->actingAs($admin)->put("/admin/announcements/{$withVideo->id}", [
            'title' => 'Pengumuman Video Dihapus',
            'content' => 'Video dihapus tanpa menghapus pengumuman.',
            'remove_video' => '1',
        ])->assertRedirect('/admin/announcements');

        $withVideo->refresh();
        $this->assertNull($withVideo->video_path);
        Storage::disk('public')->assertMissing($replacedVideoPath);
        $this->assertDatabaseHas('announcements', ['id' => $withVideo->id, 'title' => 'Pengumuman Video Dihapus']);

        // 8. Hapus pengumuman -> file video terkait ikut terhapus
        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Akan Dihapus',
            'content' => 'Akan dihapus bersama videonya.',
            'video' => UploadedFile::fake()->create('hapus.mov', 1024, 'video/quicktime'),
        ])->assertRedirect('/admin/announcements');

        $toDelete = Announcement::where('title', 'Pengumuman Akan Dihapus')->first();
        $deleteVideoPath = $toDelete->video_path;
        Storage::disk('public')->assertExists($deleteVideoPath);

        $this->actingAs($admin)->delete("/admin/announcements/{$toDelete->id}")
            ->assertRedirect('/admin/announcements');

        $this->assertDatabaseMissing('announcements', ['id' => $toDelete->id]);
        Storage::disk('public')->assertMissing($deleteVideoPath);
    }

    public function test_merchant_and_visitor_announcements_page_video_and_pagination(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@sip-pasar.test')->first();
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();

        // Buat 5 pengumuman teks + 1 pengumuman video (total 6 baru -> pasti > 5)
        for ($i = 1; $i <= 5; $i++) {
            $num = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            Announcement::create([
                'title' => "Pengumuman Pasar {$num}",
                'slug' => "pengumuman-pasar-{$num}",
                'content' => "Konten pengumuman pasar {$num}.",
                'status' => 'published',
                'published_at' => now()->subDays(10 - $i),
                'created_by' => $admin->id,
            ]);
        }

        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Video Terbaru',
            'content' => 'Video pengumuman terbaru untuk pedagang dan pengunjung.',
            'video' => UploadedFile::fake()->create('info-pasar.mp4', 1024, 'video/mp4'),
        ])->assertRedirect('/admin/announcements');

        $videoAnnouncement = Announcement::where('title', 'Pengumuman Video Terbaru')->first();
        $this->assertNotNull($videoAnnouncement);

        // 1. Pedagang melihat menu Pengumuman, maksimal 5 pengumuman, video player, & pagination
        $merchantPage1 = $this->actingAs($merchant)->get('/user/announcements');
        $merchantPage1->assertStatus(200);
        $merchantPage1->assertSee('Dasbor');
        $merchantPage1->assertSee('Pengaduan');
        $merchantPage1->assertSee('Pembayaran');
        $merchantPage1->assertSee('Pengumuman');
        $merchantPage1->assertSee('Profil');
        $merchantPage1->assertSee('Pengumuman Video Terbaru');
        $merchantPage1->assertSee('<video controls preload="metadata"', false);
        $merchantPage1->assertSee($videoAnnouncement->video_url, false);
        $merchantPage1->assertSee('Lihat Detail');
        $merchantPage1->assertSee('Sebelumnya');
        $merchantPage1->assertSee('Selanjutnya');
        $merchantPage1->assertDontSee('Pengumuman Pasar 01');

        $merchantPage2 = $this->actingAs($merchant)->get('/user/announcements?page=2');
        $merchantPage2->assertStatus(200);
        $merchantPage2->assertSee('Pengumuman Pasar 01');

        // 2. Pengunjung melihat halaman Pengumuman yang sama (tanpa menu Pembayaran)
        $visitorPage1 = $this->actingAs($visitor)->get('/user/announcements');
        $visitorPage1->assertStatus(200);
        $visitorPage1->assertSee('Pengumuman');
        $visitorPage1->assertDontSee('Pembayaran');
        $visitorPage1->assertSee('Pengumuman Video Terbaru');
        $visitorPage1->assertSee('<video controls preload="metadata"', false);
        $visitorPage1->assertSee('Lihat Detail');
        $visitorPage1->assertDontSee('Pengumuman Pasar 01');

        $visitorPage2 = $this->actingAs($visitor)->get('/user/announcements?page=2');
        $visitorPage2->assertStatus(200);
        $visitorPage2->assertSee('Pengumuman Pasar 01');

        // 3. Halaman detail pengumuman dapat diakses Pedagang & Pengunjung
        $this->actingAs($merchant)->get("/user/announcements/{$videoAnnouncement->id}")
            ->assertStatus(200)
            ->assertSee('Kembali ke Daftar Pengumuman')
            ->assertSee('<video controls preload="metadata"', false);

        $this->actingAs($visitor)->get("/user/announcements/{$videoAnnouncement->id}")
            ->assertStatus(200)
            ->assertSee('Kembali ke Daftar Pengumuman')
            ->assertSee('<video controls preload="metadata"', false);

        // 4. Non-admin tidak boleh mengakses manajemen pengumuman Admin
        $this->actingAs($merchant)->get('/admin/announcements')->assertStatus(403);
        $this->actingAs($visitor)->get('/admin/announcements')->assertStatus(403);

        // 5. Admin mengedit & menghapus pengumuman -> sinkron ke halaman user
        $this->actingAs($admin)->put("/admin/announcements/{$videoAnnouncement->id}", [
            'title' => 'Pengumuman Video Diedit',
            'content' => 'Konten diperbarui oleh admin.',
        ])->assertRedirect('/admin/announcements');

        $this->actingAs($visitor)->get('/user/announcements')
            ->assertStatus(200)
            ->assertSee('Pengumuman Video Diedit');

        $this->actingAs($admin)->delete("/admin/announcements/{$videoAnnouncement->id}")
            ->assertRedirect('/admin/announcements');

        $this->actingAs($merchant)->get('/user/announcements')
            ->assertStatus(200)
            ->assertDontSee('Pengumuman Video Diedit');
    }

    public function test_redesigned_merchant_and_visitor_dashboards_consistency_and_role_isolation(): void
    {
        $merchant = User::where('email', 'pedagang@sip-pasar.test')->first();
        $visitor = User::where('email', 'pengunjung@sip-pasar.test')->first();
        $category = ComplaintCategory::first();

        Complaint::create([
            'user_id' => $merchant->id,
            'category_id' => $category->id,
            'target_market_name' => 'Pasar 16 Ilir Palembang',
            'description' => 'Pengaduan khusus pedagang.',
            'status' => 'accepted',
        ]);

        Complaint::create([
            'user_id' => $visitor->id,
            'category_id' => $category->id,
            'target_market_name' => 'Pasar Cinde Palembang',
            'description' => 'Pengaduan khusus pengunjung.',
            'status' => 'pending',
        ]);

        // 1. Dashboard Pedagang
        $merchantDash = $this->actingAs($merchant)->get('/user/dashboard');
        $merchantDash->assertStatus(200);
        $merchantDash->assertSee('Selamat Datang, ' . $merchant->name . '!');
        $merchantDash->assertSee('Pedagang');
        $merchantDash->assertSee('Buat Pengaduan');
        $merchantDash->assertSee('Total Pengaduan');
        $merchantDash->assertSee('Pengaduan Menunggu');
        $merchantDash->assertSee('Pengaduan Diterima');
        $merchantDash->assertSee('Pengaduan Saya');
        $merchantDash->assertSee('Tagihan Pembayaran');
        $merchantDash->assertSee('Lihat Pembayaran');
        $merchantDash->assertSee('Pengumuman Terbaru');
        $merchantDash->assertSee('Pasar 16 Ilir Palembang');
        $merchantDash->assertDontSee('Pasar Cinde Palembang');
        $merchantDash->assertDontSee('md:grid-cols-3');

        // 2. Dashboard Pengunjung (konsisten tanpa Tagihan Pembayaran & tanpa menu Pembayaran)
        $visitorDash = $this->actingAs($visitor)->get('/user/dashboard');
        $visitorDash->assertStatus(200);
        $visitorDash->assertSee('Selamat Datang, ' . $visitor->name . '!');
        $visitorDash->assertSee('Pengunjung Pasar');
        $visitorDash->assertSee('Buat Pengaduan');
        $visitorDash->assertSee('Total Pengaduan');
        $visitorDash->assertSee('Pengaduan Menunggu');
        $visitorDash->assertSee('Pengaduan Diterima');
        $visitorDash->assertSee('Pengaduan Saya');
        $visitorDash->assertSee('Pengumuman Terbaru');
        $visitorDash->assertSee('Pasar Cinde Palembang');
        $visitorDash->assertDontSee('Pasar 16 Ilir Palembang');
        $visitorDash->assertDontSee('Tagihan Pembayaran');
        $visitorDash->assertDontSee('Lihat Pembayaran');
        $visitorDash->assertDontSee('md:grid-cols-3');

        // 3. Pengunjung tetap diblokir dari /user/payments (backend role enforcement)
        $this->actingAs($visitor)->get('/user/payments')->assertStatus(403);
    }
}
