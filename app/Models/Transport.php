<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
}
