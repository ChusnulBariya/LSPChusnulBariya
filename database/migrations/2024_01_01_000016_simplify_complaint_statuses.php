<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->timestamp('decided_at')->nullable()->after('handled_by');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'pending'");
        }

        DB::table('complaints')->whereIn('status', ['submitted', 'investigating'])->update(['status' => 'pending']);
        DB::table('complaints')->where('status', 'resolved')->update(['status' => 'accepted']);
        DB::table('complaints')
            ->whereIn('status', ['accepted', 'rejected'])
            ->whereNull('decided_at')
            ->update(['decided_at' => DB::raw('updated_at')]);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN status ENUM('pending', 'accepted', 'rejected') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN status VARCHAR(30) NOT NULL DEFAULT 'submitted'");
        }

        DB::table('complaints')->where('status', 'pending')->update(['status' => 'submitted']);
        DB::table('complaints')->where('status', 'accepted')->update(['status' => 'resolved']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN status ENUM('submitted', 'investigating', 'resolved', 'rejected') NOT NULL DEFAULT 'submitted'");
        }

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn('decided_at');
        });
    }
};
