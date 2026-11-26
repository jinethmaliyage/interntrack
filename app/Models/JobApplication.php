<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company',
        'position',
        'location',
        'status',
        'applied_date',
        'interview_date',
        'follow_up_date',
        'notes',
    ];

    protected $casts = [
        'applied_date' => 'date',
        'interview_date' => 'date',
        'follow_up_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}