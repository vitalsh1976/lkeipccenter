<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsLog extends Model
{
    use HasFactory;

    protected $fillable = ['news_id', 'user_id', 'text'];

    protected $with = ['user', 'news'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
