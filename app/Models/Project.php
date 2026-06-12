<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'business_need','beas_solution', 'benefits_to_the_customer', 'technology_platform', 'samplescreen', 'image', 'status', 'order','slug', 'short_desc', 'long_desc'];
    protected $casts = [
        'technology_platform' => 'array',
    ];
}
