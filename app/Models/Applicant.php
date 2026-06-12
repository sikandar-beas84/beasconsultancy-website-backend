<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;
    protected $fillable = ['job_id', 'name', 'email', 'phone','type', 'dob','address', 'country', 'city', 'state', 'pincode','experience', 'resume', 'cover_letter', 'employment_status'];
}
