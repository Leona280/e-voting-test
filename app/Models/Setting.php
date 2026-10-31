<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'school_name', 'period', 'logo_path', 'default_token',
        'voting_start', 'voting_end', 'timezone', 'reset_password'
    ];
}