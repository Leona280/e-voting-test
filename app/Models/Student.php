<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'class', 'nis', 'token', 'has_voted', 'voted_at'
    ];

    // Buat token otomatis
    public static function generateToken(): string
    {
        return substr(md5(uniqid()), 0, 12);
    }

    // Tandai sudah memilih
    public function markAsVoted(): void
    {
        $this->has_voted = true;
        $this->voted_at = now();
        $this->save();
    }
}