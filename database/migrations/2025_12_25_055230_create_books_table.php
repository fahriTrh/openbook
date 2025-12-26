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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('author');
            $table->text('description')->nullable();

            // Category & User Relations
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('uploader_id')->constrained('users')->onDelete('cascade');

            // File Information
            $table->string('file_path'); // Path ke file di storage
            $table->string('file_name'); // Nama file original
            $table->enum('file_type', ['PDF', 'EPUB', 'MOBI'])->default('PDF');
            $table->integer('file_size')->comment('File size in KB');

            // Cover & Metadata
            $table->string('cover_image_path')->nullable();
            $table->string('isbn')->nullable();
            $table->string('publisher')->nullable();
            $table->year('publish_year')->nullable();
            $table->integer('pages')->nullable();
            $table->string('language')->default('id');

            // Statistics
            $table->integer('download_count')->default(0);
            $table->integer('view_count')->default(0);
            $table->decimal('rating', 3, 2)->default(0.00); // Rating 0.00 - 5.00
            $table->integer('review_count')->default(0);

            // Status & Approval
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');

            // SEO & Features
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_popular')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
