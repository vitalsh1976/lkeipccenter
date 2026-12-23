<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transport extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id',
        'car_number',
        'car_model',
        'owner_id',
        'access_mode',
        'target_user',
        "date_time",
        'period',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user');
    }
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
