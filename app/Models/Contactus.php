<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contactus extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'short_desc', 'long_desc', 'contactname', 'email', 'mobile', 'phone', 'url', 'address', 'slug', 'image', 'banner', 'status'];
}
