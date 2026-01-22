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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->text('address_line1');
            $table->text('address_line2');
            $table->string('email_primary');
            $table->string('email_secondary')->nullable();
            $table->string('phone_number');
            $table->json('social_media')->nullable();
            $table->text('map_embed_url')->nullable(); // Tambahkan field untuk embed URL
            $table->string('latitude')->nullable(); // Optional: untuk koordinat
            $table->string('longitude')->nullable(); // Optional: untuk koordinat
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
