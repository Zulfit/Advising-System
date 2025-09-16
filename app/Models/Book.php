<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'user_id',
        'platform',
        'availability',
        'duration',
        'padding',
        'size',
    ];

    protected $casts = [
        'availability' => 'array' // Automatically converts JSON to PHP array
    ];

    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
}
