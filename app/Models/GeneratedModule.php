<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneratedModule extends Model
{
    protected $fillable = [
        'user_id',
        'module_name',
        'display_name',
        'author_name',
        'prestashop_version',
        'config',
        'file_count',
        'file_size',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'array',
            'file_size' => 'integer',
            'file_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForUser($query, ?int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeLatest($query)
    {
        return $query->orderByDesc('created_at');
    }
}
