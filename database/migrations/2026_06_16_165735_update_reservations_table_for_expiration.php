<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ENUM types using raw SQL to ensure it works flawlessly across MySQL versions
        DB::statement("ALTER TABLE reservations MODIFY COLUMN status ENUM('pending', 'ready', 'fulfilled', 'expired', 'cancelled') DEFAULT 'pending'");

        //  tracking countdown clock column right after the 'reserved_at' timestamp
        Schema::table('reservations', function (Blueprint $table) {
            $table->timestamp('notified_at')->nullable()->after('reserved_at');
        });
    }

    public function down(): void
    {
        // Reverse column additions
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('notified_at');
        });

        // Revert ENUM states back to the original options
        DB::statement("ALTER TABLE reservations MODIFY COLUMN status ENUM('pending', 'fulfilled', 'cancelled') DEFAULT 'pending'");
    }
};