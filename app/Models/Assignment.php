<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = ['creator_id', 'start_date', 'assignment_text', 'executor_id', 'end_date', 'assignment_status_id'];

    protected $with = ['comments','creator', 'user', 'status'];

    public function user()
    {
        return $this->belongsToMany(User::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function status()
    {
        return $this->belongsTo(AssignmentStatus::class, 'assignment_status_id');
    }

    public function comments()
    {
        return $this->hasMany(AssignmentComment::class);
    }
}
