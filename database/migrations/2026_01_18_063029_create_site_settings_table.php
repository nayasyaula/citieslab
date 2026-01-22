<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, image, file, etc
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default favicon data
        DB::table('site_settings')->insert([
            [
                'key' => 'favicon',
                'value' => 'images/fav.png',
                'type' => 'image',
                'description' => 'Website favicon (16x16, 32x32, or 64x64 PNG)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'apple_touch_icon',
                'value' => 'images/apple-touch-icon.png',
                'type' => 'image',
                'description' => 'Apple touch icon (180x180 PNG)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'site_logo',
                'value' => 'images/logo.png',
                'type' => 'image',
                'description' => 'Website logo',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('site_settings');
    }
};