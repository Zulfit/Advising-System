<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Lecturer extends Authenticatable
{
    use Notifiable;
    protected $fillable = [
        'lecturer_name',
        'lecturer_id',
        'lecturer_email',
        'password'
    ];

    protected $hidden = ['password'];

    public function getAuthIdentifierName()
    {
        return 'lecturer_id';
    }

    public function appointment(){
        return $this->hasMany(Appointment::class);
    }

}
