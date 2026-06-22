<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrows', function (Blueprint $table) {
            $table->dateTime('returned_at')->nullable();
            $table->decimal('fine_amount', 8, 2)->default(0.00);
            $table->decimal('damage_fee', 8, 2)->default(0.00);
            $table->boolean('is_damaged')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('borrows', function (Blueprint $table) {
            $table->dropColumn(['returned_at', 'fine_amount', 'damage_fee', 'is_damaged']);
        });
    }
};