<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('member_id');
            $table->string('isbn');
            $table->integer('queue_position')->default(1);
            $table->enum('status', ['pending', 'fulfilled', 'cancelled'])->default('pending');
            $table->timestamp('reserved_at')->useCurrent();
            $table->timestamp('fulfilled_at')->nullable();
            $table->timestamps();

            // Foreign keys matching your existing schema pattern
            $table->foreign('member_id')->references('member_id')->on('users')->onDelete('cascade');
            $table->foreign('isbn')->references('isbn')->on('books')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};