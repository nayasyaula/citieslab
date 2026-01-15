<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contact;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Contact::create([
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
                    'url' => 'https://instagram.com/citieslab'
                ],
                [
                    'platform' => 'linkedin',
                    'name' => 'LinkedIn',
                    'handle' => 'CitiesLab',
                    'url' => 'https://linkedin.com/company/citieslab'
                ],
                [
                    'platform' => 'youtube',
                    'name' => 'YouTube',
                    'handle' => 'CitiesLab Channel',
                    'url' => 'https://youtube.com/c/citieslab'
                ]
            ]
        ]);
    }
}