<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentLog extends Model
{
    use HasFactory;

    protected $fillable = ['assignment_id', 'user_id', 'text'];

    protected $with = ['user', 'assignment'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}
