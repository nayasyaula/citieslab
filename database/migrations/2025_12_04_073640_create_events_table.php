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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->text('description');
            $table->string('image_url')->nullable();
            $table->string('image_name')->nullable(); // Nama custom untuk gambar
            $table->string('image_keywords')->nullable(); // Keyword untuk SEO gambar
            $table->string('event_keywords')->nullable(); // Keyword untuk event SEO
            $table->text('meta_description')->nullable(); // Meta description untuk SEO
            $table->string('register_url')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->date('publish_date');
            $table->datetime('start_date')->nullable(); // Waktu mulai
            $table->datetime('end_date')->nullable(); // Waktu selesai
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes untuk performa
            $table->index('slug');
            $table->index('category_id');
            $table->index('status');
            $table->index('publish_date');
            $table->index('start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};