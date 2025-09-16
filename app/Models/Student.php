<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
        'student_name',
        'student_id',
        'student_email',
        'password'
    ];

    protected $hidden = ['password'];

    public function getAuthIdentifierName()
    {
        return 'student_id';
    }

    public function appointment()
    {
        return $this->hasMany(Appointment::class);
    }


}
