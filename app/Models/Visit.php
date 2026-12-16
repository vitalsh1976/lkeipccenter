<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visit extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id',
        'visitor',
        'organization',
        'visit_date',
        'start_time',
        'end_time',
        'target_user',
        'visit_purpose',
        'transport_id',
        // 'car_number',
        // 'car_model'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'target_user');
    }
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function transport(): BelongsTo
    {
        return $this->belongsTo(Transport::class, 'transport_id');
    }
    public function guests(): BelongsToMany
    {
        return $this->belongsToMany(Guest::class);
    }
    public function reasons(): HasMany
    {
        return $this->hasMany(Reason::class, 'visit_id');
    }
}
