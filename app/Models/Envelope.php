<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Envelope extends Model
{
    public const CATEGORIES = [
        'aji' => 'aji',
        'carol' => 'carol',
        'orang_tua_carol' => 'Orang Tua carol',
        'orang_tua_aji' => 'Orang Tua aji',
    ];

    protected $fillable = [
        'guest_name',
        'amount',
        'guest_category',
        'is_gift',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'is_gift' => 'boolean',
        ];
    }

    public function scopeApplyFilters(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? null, function (Builder $query, string $search) {
                $query->where('guest_name', 'like', '%'.$search.'%');
            })
            ->when($filters['category'] ?? null, function (Builder $query, string $category) {
                $query->where('guest_category', $category);
            })
            ->when($filters['from'] ?? null, function (Builder $query, string $from) {
                $query->whereDate('created_at', '>=', $from);
            })
            ->when($filters['to'] ?? null, function (Builder $query, string $to) {
                $query->whereDate('created_at', '<=', $to);
            });
    }
}
