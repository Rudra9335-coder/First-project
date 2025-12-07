<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question',
        'summary',
        'tech_id',
        'image',
        'level',
        'status',
    ];

    public function technology(){
        return $this->belongsTo(Technology::class,'tech_id');
    }

    public function answers(){
        return $this->hasMany(Answer::class);
    }

    public function takeAnswers()
      {
         return $this->hasMany(TakeAnswer::class);
      }

    public function tests()
      {
       return $this->belongsToMany(Test::class);
       }

}
