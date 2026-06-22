<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrows', function (Blueprint $table) {
            $table->id();
            $table->string('member_id'); // BR-1.3
            $table->string('isbn', 13); // BR-1.3
            $table->dateTime('borrow_date');
            $table->dateTime('due_date'); // BR-1.2: Borrow Date + 7 Days
            $table->string('status')->default('active'); // 'active', 'returned'
            $table->timestamps();

            // Link to users table using your dynamic text member fields
            $table->foreign('member_id')->references('member_id')->on('users')->onDelete('cascade');
            // Link to books table unique ISBN identifier code
            $table->foreign('isbn')->references('isbn')->on('books')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrows');
    }
};