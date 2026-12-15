<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = ['creator_id', 'title', 'description', 'file_path', 'date'];


    protected $with = ['user'];

    public function user()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
