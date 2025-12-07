<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'mobile',
        'experience',
        'skill',
        'gender',
        'profile',
        'status',
        'note',
    ];
    protected $hidden = [  'password',  ];

    protected $casts=[
        'password' => 'hashed',
    ];

       public function takeAnswers(){
        return $this->hasMany(TakeAnswer::class);
       }

}
