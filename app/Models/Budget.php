<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'amount',
        'period_month',
        'period_year',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Total pengeluaran user pada kategori & periode budget ini.
     */
    public function getSpentAttribute(): float
    {
        return (float) Transaction::query()
            ->where('user_id', $this->user_id)
            ->where('category_id', $this->category_id)
            ->where('type', 'expense')
            ->whereYear('transaction_date', $this->period_year)
            ->whereMonth('transaction_date', $this->period_month)
            ->sum('amount');
    }

    public function getPercentageAttribute(): float
    {
        if ((float) $this->amount <= 0) {
            return 0;
        }

        return min(100, round(($this->spent / (float) $this->amount) * 100, 1));
    }

    /**
     * Status indikator visual: safe (hijau) < 70%, warning (kuning) 70-99%, danger (merah) >=100%
     */
    public function getStatusAttribute(): string
    {
        $pct = $this->percentage;

        if ($pct >= 100) {
            return 'danger';
        }
        if ($pct >= 70) {
            return 'warning';
        }

        return 'safe';
    }
}
