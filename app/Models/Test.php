<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
   protected $fillable=['technology_id'];


   public function questions()
   {
       return $this->belongsToMany(Question::class);
   }

public function technology()
{
    return $this->belongsTo(Technology::class);
}


}
