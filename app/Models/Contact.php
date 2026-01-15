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
        'social_media'
    ];

    protected $casts = [
        'social_media' => 'array'
    ];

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