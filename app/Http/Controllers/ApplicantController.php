<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index()
    {
        $applicants = Applicant::leftjoin('careers','careers.id','applicants.job_id')->select('applicants.*','careers.title')->where('applicants.status', 1)->get();
        return view('applicants.index', compact('applicants'));
    }
}
