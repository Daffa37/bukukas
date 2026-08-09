<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'icon',
        'color',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(Budget::class);
    }

    /**
     * Kategori bawaan sistem (is_default=true, user_id null) + kategori custom milik $userId.
     */
    public static function availableFor(int $userId, ?string $type = null)
    {
        return self::query()
            ->where(function ($q) use ($userId) {
                $q->where('is_default', true)->orWhere('user_id', $userId);
            })
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderBy('is_default', 'desc')
            ->orderBy('name')
            ->get();
    }
}
