<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Назовем так КЭР, т.к. кэр непонятный набор букв
class Bear extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant', 'onv_name', 'onv_code', 'application', 'receipt_date', 'inner_number', 'main_its',
        'submain_its', 'department_id', 'application_type', 'ep_type', 'ep_date', 'ep_kind', 'ep_word_path', 'ep_pdf_path',
        'ep_loading_date', 'application_pretype', 'description', 'celebrity'
    ];

    protected $with = ['department'];

    public function department()
    {
        return $this->hasOne(Department::class, 'id', 'department_id');
    }

    
}