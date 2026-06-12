<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seometa extends Model
{
    use HasFactory;

    protected $fillable = ['page_slug', 'page_name', 'title', 'description', 'keyword', 'image', 'url', 'robots', 'publisheddate', 'author'];
}
