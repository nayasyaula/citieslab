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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique()->nullable();
            $table->text('description');
            $table->string('image_url')->nullable();
            $table->string('image_name')->nullable(); // Nama custom untuk gambar
            $table->text('image_keywords')->nullable(); // Keyword untuk SEO gambar
            $table->text('news_keywords')->nullable(); // Keyword untuk news SEO
            $table->text('meta_description')->nullable(); // Meta description untuk SEO
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->date('publish_date');
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes untuk performa
            $table->index('status');
            $table->index('publish_date');
            $table->index('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};