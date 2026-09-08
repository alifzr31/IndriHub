<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'task',
        'priority',
        'due_date',
        'finish_date',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'finish_date' => 'datetime',
        'priority' => \App\Enums\TodoPriority::class,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTranslatedDueDateAttribute()
    {
        return $this->due_date ? \Carbon\Carbon::parse($this->due_date)->translatedFormat('d M') : 'No Date';
    }

    public function getIsOverdueAttribute()
    {
        return $this->due_date && \Carbon\Carbon::parse($this->due_date)->isPast() && $this->finish_date === null;
    }

    public function getFormattedDueDateForInputAttribute()
    {
        return $this->due_date ? \Carbon\Carbon::parse($this->due_date)->format('Y-m-d\TH:i') : '';
    }
}
