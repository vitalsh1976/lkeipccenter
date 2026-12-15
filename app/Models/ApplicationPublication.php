<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationPublication extends Model
{
    use HasFactory;

    protected $table = 'application_publications';

    protected $fillable = ['status', 'type', 'authors', 'name', 'chapter', 'edition_name', 'annotation', 'keywords', 'user_id', 'image_path', 'file_path'];

    protected $with = ['user'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
