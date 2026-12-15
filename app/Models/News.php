<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = ['user_id', 'title', 'text', 'ckecker_id', 'checker_comment', 'comments', 'news_status_id', 'cepp', 'buro'];

    protected $with = ['files', 'user', 'status', 'checker'];

    public function files()
    {
        return $this->hasMany(NewsFile::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function status()
    {
        return $this->belongsTo(NewsStatus::class, 'news_status_id');
    }
    public function checker()
    {
        return $this->belongsTo(User::class, 'ckecker_id');
    }
}
