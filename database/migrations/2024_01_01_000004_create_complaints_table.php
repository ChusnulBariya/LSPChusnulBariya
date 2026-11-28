<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('complaint_categories')->onDelete('restrict');
            $table->foreignId('complaint_type_id')->nullable()->constrained('complaint_types')->onDelete('set null');
            $table->string('title');
            $table->text('description');
            $table->string('market_location')->nullable();
            $table->datetime('incident_at')->nullable();
            $table->string('other_problem', 255)->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('admin_notes')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('user_id');
            $table->index('category_id');
            $table->index('status');
            $table->index('handled_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
