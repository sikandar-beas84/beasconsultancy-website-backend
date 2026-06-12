<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Common extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'image','icon', 'short_desc','long_desc', 'slug', 'type', 'status'];
}
