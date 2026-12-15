<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Department extends Model
{
    use HasFactory;

    protected $table = 'departments';

    protected $fillable = [
        'name',
        'num',
        'is_boss',
        'is_deputy',
    ];

    // protected $with = ['boss', 'deputy'];

    public function boss(): BelongsTo
    {
        return $this->belongsTo(User::class, 'is_boss');
    }

    public function deputy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'is_deputy');
    }
}
