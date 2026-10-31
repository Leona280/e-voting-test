<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $fillable = [
        'student_id', 'osis_candidate_id', 'mpk_candidate_id', 'voted_at'
    ];
}