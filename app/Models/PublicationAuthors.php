<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicationAuthors extends Model
{
    use HasFactory;

    protected $table = 'publication_authors';

    protected $fillable = ['publication_id', 'name'];
}
