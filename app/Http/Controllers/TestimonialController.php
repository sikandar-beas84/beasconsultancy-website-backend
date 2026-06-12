<?php

namespace App\Http\Controllers;

use App\Models\Testimonials;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    public function index() {
        $toReturn = array();
        $toReturn['testimonials'] = Testimonials::where('status',1)->orderBy('created_at','ASC')->get();
        // print_r($toReturn);exit;
        return view('testimonial.testimonials')->with('toReturn',$toReturn);
    }

    public function add() {
        return view('testimonial.add');
        // $toReturn = array();
        // return $toReturn;
    }
    public function store(Request $request) {
        $toReturn = array();
        $toReturn['request'] = $request->all();

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'email' => ['nullable','email'],
            'message' => ['required'],
        ], [
            'name.required' => 'Name field is required.',
            'email.required' => 'Insert valid email.',
            'message.required' => 'The message field is required.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $testimonial = new Testimonials();
        $testimonial->name = $request->name;
        $testimonial->email = $request->email;
        $testimonial->role = $request->role;
        $testimonial->message = $request->message;
        
        if ($request->hasFile('profile_photo_path')) {
            $file = $request->file('profile_photo_path');
            $destinationPath = public_path('assets/img/testimonial');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/testimonial'), $fileName);

            $testimonial->profile_photo_path = $fileName;
        }
        $testimonial->save();
        session()->flash('success','Testimonial has been successfully added.');
        return redirect()->route('testimonials');
        // echo"<pre>";
        // print_r($toReturn);exit;
    }

    public function edit(Request $request, $id) {
        $toReturn = array();
        $toReturn['testimonial'] = Testimonials::where('status',1)->where('id',$id)->first();
        return view('testimonial.edit')->with('toReturn',$toReturn);
    }

    public function editsave(Request $request) {
        $toReturn = array();
        $toReturn['request'] = $request->all();

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'email' => ['nullable','email'],
            'message' => ['required'],
        ], [
            'name.required' => 'Name field is required.',
            'email.required' => 'Insert valid email.',
            'message.required' => 'The message field is required.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $testimonial = Testimonials::find($request->id);
        $testimonial->name = $request->name;
        $testimonial->email = $request->email;
        $testimonial->role = $request->role;
        $testimonial->message = $request->message;
        
        if ($request->hasFile('profile_photo_path')) {
            $file = $request->file('profile_photo_path');
            $destinationPath = public_path('assets/img/testimonial');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/testimonial'), $fileName);

            $testimonial->profile_photo_path = $fileName;
        }
        $testimonial->save();
        session()->flash('success','Testimonial has been successfully Edited.');
        return redirect()->route('testimonials');
        // echo"<pre>";
        // print_r($toReturn);exit;
    }

    public function delete(Request $request) {
        $testimonial = Testimonials::find($request->id);
        $testimonial->status = 0;
        $testimonial->save();
        session()->flash('success','Testimonial has been successfully deleted.');
        return redirect()->route('testimonials');
    }
}
