<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestResponse extends Model
{
    protected $fillable = ['candidate_id', 'test_id',  'total_questions', 'attempted_questions', 'unattempted_questions', 'correct_answers', 'incorrect_answers'];

    public function test(){
         return $this->belongsTo(Test::class);
    }
}
