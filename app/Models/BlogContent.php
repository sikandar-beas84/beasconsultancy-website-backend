<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogContent extends Model
{
    use HasFactory;
    protected $fillable = [
        'blog_id',
        'name',
        'email',
        'url',
        'comment',
        'order',
        'status',
    ];
    public function blog()
    {
        return $this->belongsTo('App\Models\Blog');
    }
}
