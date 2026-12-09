<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Envelope extends Model
{
    public const CATEGORIES = [
        'suami' => 'Suami',
        'istri' => 'Istri',
        'orang_tua_istri' => 'Orang Tua Istri',
        'orang_tua_suami' => 'Orang Tua Suami',
    ];

    protected $fillable = [
        'guest_name',
        'amount',
        'guest_category',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
        ];
    }
}
