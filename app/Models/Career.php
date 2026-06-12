<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'role', 'level', 'responsibility', 'description',  'image', 'required_skills', 'additional_skills', 'key_responsibilities', 'experience', 'location', 'vacancy', 'duration', 'joining_from', 'status', 'order'];
    protected $casts = [
        'required_skills' => 'array',
        'additional_skills' => 'array',
        'key_responsibilities' => 'array',
    ];
}
