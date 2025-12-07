<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technology extends Model
{
    protected $fillable =['type','technology_name'];


   public function questions()
   {
       return $this->hasMany(Question::class, 'tech_id');
   }


}


