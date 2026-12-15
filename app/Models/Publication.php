<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
// use App\Models\PublicationAuthors;

class Publication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shortName', 'articleTitle', 'publicationTitle', 'annotation', 'publicationType',
         'industry', 'accessType', 'publicationYear','user_id', 'image_path', 'pdf_path', 'pdf_path_site'
    ];


    protected $with = ['user', 'authors', 'filters', 'series'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function authors()
    {
        return $this->hasMany(PublicationAuthors::class, 'publication_id', 'id');
    }

    public function filters()
    {
        return $this->belongsToMany(Filter::class, 'publication_filter');
    }
    public function series()
    {
        return $this->belongsToMany(Serie::class, 'publications_series');
    }
}
