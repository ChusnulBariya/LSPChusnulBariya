<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name')->default('Bank Mandiri (Simulasi)');
            $table->string('bank_account_number')->default('123-00-9876543-2');
            $table->string('bank_account_holder')->default('UPTD Pengelola Pasar Rakyat');
            $table->text('payment_instructions')->nullable();
            $table->string('service_name')->default('Pembayaran Layanan Kebersihan Pasar');
            $table->decimal('simulation_rate', 12, 2)->default(50000.00);
            $table->string('billing_period_type')->default('Bulanan');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_simulation')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
