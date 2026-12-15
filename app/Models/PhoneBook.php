<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhoneBook extends Model
{
    use HasFactory;

    protected $fillable = ['job_title', 'full_name', 'dob_number', 'corp_mobile_number', 'num', 'department_id', 'town_id'];

    protected $with = ['department', 'town'];

    public function department()
    {
        return $this->hasOne(Department::class, 'id', 'department_id');
    }

    public function town()
    {
        return $this->hasOne(Town::class, 'id', 'town_id');
    }


}
