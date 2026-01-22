<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_title',
        'hero_background',
        'address_line1',
        'address_line2',
        'email_primary',
        'email_secondary',
        'phone_number',
        'social_media',
        'map_embed_url',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'social_media' => 'array'
    ];

    public function getMapEmbedUrlAttribute($value)
    {
        return $value ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.501090286544!2d106.8022662160406!3d-6.584460073432261!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5087e52ef0d%3A0x5ce15d4e8478b524!2sNusantara%20Urban%20Advisory!5e0!3m2!1sid!2sid!4v1766561454605!5m2!1sid!2sid';
    }

    /**
     * Get active contact settings
     */
    public static function getSettings()
    {
        return self::first() ?? new self([
            'hero_title' => 'CONTACT',
            'address_line1' => 'Jalan Guntur No 9, Bogor Tengah',
            'address_line2' => 'Kota Bogor. 16128',
            'email_primary' => 'citieslab@nuadvisory.id',
            'email_secondary' => 'nua.citieslab@gmail.com',
            'phone_number' => '+62 51 8365701',
            'social_media' => [
                [
                    'platform' => 'instagram',
                    'name' => 'Instagram',
                    'handle' => '@citieslab',
                    'url' => '#'
                ],
                [
                    'platform' => 'linkedin',
                    'name' => 'LinkedIn',
                    'handle' => 'CitiesLab',
                    'url' => '#'
                ],
                [
                    'platform' => 'youtube',
                    'name' => 'YouTube',
                    'handle' => 'CitiesLab Channel',
                    'url' => '#'
                ]
            ]
        ]);
    }
}