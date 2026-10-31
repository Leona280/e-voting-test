<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'number',
        'chairman_name',
        'vice_name',
        'slogan',
        'vision',
        'mission',
        'programs',
        'photo',
        'votes_count'
    ];

    protected $casts = [
        'programs' => 'array',
    ];
}