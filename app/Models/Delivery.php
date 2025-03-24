<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Назовем так КЭР, т.к. кэр непонятный набор букв
class Delivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_date', 'request_time', 'purpose_of_the_trip', 'letter_number', 'creator_id', 'department_id', 'creator_phone',
        'recipient', 'delivery_address', 'contact_person', 'contact_person_phone', 'delivery_date', 'delivery_type', 'power_of_attorney',
        'delivery_status'
    ];

    protected $with = ['department', 'creator'];

    public function department()
    {
        return $this->hasOne(Department::class, 'id', 'department_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
