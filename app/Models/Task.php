<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description',
        'priority', 'status', 'due_date'
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(TaskFile::class);
    }

    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            'high'   => 'bg-danger',
            'medium' => 'bg-warning text-dark',
            'low'    => 'bg-success',
        };
    }

public function getStatusBadgeClassAttribute(): string
{
    return match ($this->status) {
        'new'         => 'status-new',
        'in_progress' => 'status-work',
        'done'        => 'status-done',
    };
}

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new'         => 'Новая',
            'in_progress' => 'В работе',
            'done'        => 'Выполнена',
        };
    }
}