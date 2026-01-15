<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nua extends Model
{
    use HasFactory;

    protected $fillable = [
        'nua_url'
    ];

    protected $table = 'nuas';

    /**
     * Get the first NUA record
     */
    public static function firstOrCreateDefault()
    {
        return self::firstOrCreate(
            ['id' => 1],
            ['nua_url' => 'https://nu-advisory.com'] // Default URL
        );
    }
}