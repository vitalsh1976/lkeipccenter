<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationConference extends Model
{
    use HasFactory;

    protected $fillable = ['conf_name', 'conf_type', 'conf_mode', 'conf_date', 'conf_time', 'conf_duration', 'record', 'halls', 'user_id', 'file_path', 'it_presence', 'youtube_transl', 'agreement'];

    protected $with = ['user'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
