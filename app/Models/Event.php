<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'begin_date', 'event_end_date', 'event_name', 'event_place', 'organizer', 'conditions', 'cepp_participants', 'resolution', 'media', 'news_link', 'user_id'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
