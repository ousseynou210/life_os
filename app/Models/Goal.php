<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Goal extends Model
{
    protected $fillable = [
        'user_id',
        'domain_id',
        'title',
        'target',
        'current',
        'unit',
        'month',
    ];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Pourcentage de progression (0–100).
     */
    public function getProgressPercent(): float
    {
        if ($this->target <= 0) {
            return 0.0;
        }

        return max(0, min(100, round(($this->current / $this->target) * 100, 1)));
    }

    /**
     * Classe couleur selon le niveau de progression.
     */
    public function getColorClass(): string
    {
        $percent = $this->getProgressPercent();

        if ($percent >= 80) {
            return 'green';
        }

        if ($percent >= 40) {
            return 'orange';
        }

        return 'red';
    }
}
