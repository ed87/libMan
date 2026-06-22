<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->string('isbn', 13)->unique(); // BR-1.1: 13-char unique ISBN
            $table->integer('publication_year');
            $table->string('publisher')->nullable();
            $table->string('edition')->nullable();
            $table->string('category')->nullable(); // Used for "Subject"
            $table->integer('number_of_copies')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
