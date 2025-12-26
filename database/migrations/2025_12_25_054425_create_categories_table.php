<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable(); // Untuk menyimpan nama icon (misal: 'code', 'design', dll)
            $table->string('color')->default('#3B82F6'); // Warna untuk badge/label category
            $table->integer('books_count')->default(0); // Cache untuk jumlah buku
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0); // Untuk sorting urutan kategori
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
