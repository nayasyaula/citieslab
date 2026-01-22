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
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('image_url')->nullable();
            $table->string('image_name')->nullable(); // Nama custom untuk gambar
            $table->string('image_keywords')->nullable(); // Keyword untuk SEO gambar
            $table->text('description')->nullable(); // Deskripsi untuk alt text
            $table->string('alt_text')->nullable(); // Alt text khusus
            $table->string('slug')->unique()->nullable(); // Slug untuk URL
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->enum('type', ['hero', 'item'])->default('item');
            $table->timestamps();
            
            // Indexes
            $table->index(['type', 'is_active']);
            $table->index('order');
            $table->index('slug');
            $table->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};