<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TakeAnswer extends Model
{
    protected $fillable = ['candidate_id', 'question_id', 'ques_ans_id'];
    public $timestamps = false;


public function question()
{
    return $this->belongsTo(Question::class);
}

public function answer()
{
    return $this->belongsTo(Answer::class, 'ques_ans_id');
}


}
