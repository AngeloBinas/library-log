<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id', 'borrower_name', 'borrower_id_number',
        'borrowed_at', 'due_date', 'returned_at',
    ];

    protected $casts = [
        'borrowed_at' => 'date',
        'due_date'    => 'date',
        'returned_at' => 'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /** Borrowed / Overdue / Returned */
    public function getStatusAttribute(): string
    {
        if ($this->returned_at !== null) {
            return 'Returned';
        }

        return $this->due_date->lt(today()) ? 'Overdue' : 'Borrowed';
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        $today = today()->toDateString();

        return match ($status) {
            'borrowed' => $query->whereNull('returned_at')->where('due_date', '>=', $today),
            'overdue'  => $query->whereNull('returned_at')->where('due_date', '<', $today),
            'returned' => $query->whereNotNull('returned_at'),
            default    => $query,
        };
    }
}
