<?php

namespace App\Http\Controllers;

use App\Models\CustomerEnquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index()
    {
        $enquiries = CustomerEnquiry::where('status', 1)->get();
        return view('enquiries.index', compact('enquiries'));
    }
}
