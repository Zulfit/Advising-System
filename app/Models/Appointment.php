<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'student_id',
        'lecturer_id',
        'purpose',
        'size',
        'duration',
        'date',
        'time',
        'status',
        'feedback',
        'appointment_id',
    ];

    public function lecturer(){
        return $this->belongsTo(Lecturer::class);
    }

    public function student(){
        return $this->belongsTo(Student::class);
    }
}
