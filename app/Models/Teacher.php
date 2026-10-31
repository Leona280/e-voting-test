<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'nip', 'token', 'has_voted', 'voted_at'
    ];

    public static function generateToken(): string
    {
        do {
            $token = substr(md5(uniqid(mt_rand(), true)), 0, 12);
        } while (self::where('token', $token)->exists());

        return $token;
    }

    public function markAsVoted(): void
    {
        $this->has_voted = true;
        $this->voted_at = now();
        $this->save();
    }
}