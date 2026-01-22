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
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('author')->nullable();
            $table->string('publisher')->nullable();
            $table->date('publication_date')->nullable();
            $table->integer('pages')->nullable();
            $table->string('pdf_file')->nullable();
            $table->string('pdf_name')->nullable();
            $table->string('image_url')->nullable();
            $table->string('image_name')->nullable();
            $table->text('image_keywords')->nullable();
            $table->text('news_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->boolean('is_external')->default(false);
            $table->string('external_url')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->integer('download_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes untuk performa
            $table->index('status');
            $table->index('category_id');
            $table->index('publication_date');
            $table->index('is_external');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};