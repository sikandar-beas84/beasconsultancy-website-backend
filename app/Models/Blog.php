<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'image','icon', 'short_desc','long_desc', 'slug', 'type', 'status','order', 'author_name', 'author_description', 'photo', 'banner', 'quote', 'description'];

    public function blog_contents()
    {
        return $this->hasMany('App\Models\BlogContent');
    }
}
