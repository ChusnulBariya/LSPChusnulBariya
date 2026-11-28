<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('bill_number', 50)->nullable()->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('market_id')->nullable()->constrained('markets')->onDelete('set null');
            $table->string('payment_type', 100)->default('Pembayaran Layanan Kebersihan Pasar');
            $table->string('billing_period', 50)->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->date('transfer_date')->nullable();
            $table->string('proof_path')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('user_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');

            $table->index('user_id');
            $table->index('market_id');
            $table->index('billing_period');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['market_id']);
            $table->dropForeign(['created_by']);
            $table->dropColumn([
                'bill_number',
                'user_id',
                'market_id',
                'payment_type',
                'billing_period',
                'amount',
                'due_date',
                'transfer_date',
                'proof_path',
                'rejection_reason',
                'user_notes',
                'created_by',
            ]);
        });
    }
};
