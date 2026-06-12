<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Technologies;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class TechnologiesController extends Controller
{
    public function index() {
        $toReturn = array();
        $toReturn['technologies'] = Technologies::where('status',1)->orderBy('created_at','ASC')->get();
        // print_r($toReturn);exit;
        return view('technology.technologies')->with('toReturn',$toReturn);
    }

    public function add() {
        return view('technology.add');
        // $toReturn = array();
        // return $toReturn;
    }
    public function store(Request $request) {
        $toReturn = array();
        $toReturn['request'] = $request->all();

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'logo' => ['required'],
        ], [
            'name.required' => 'Name field is required.',
            'logo.required' => 'The logo field is required.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $technology = new Technologies();
        $technology->name = $request->name;
        $technology->order = $request->order;
        $technology->description = $request->description;
        
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $destinationPath = public_path('assets/img/technology');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/technology'), $fileName);

            $technology->logo = $fileName;
        }
        $technology->save();
        session()->flash('success','Technology has been successfully added.');
        return redirect()->route('technologies');
        // echo"<pre>";
        // print_r($toReturn);exit;
    }

    public function edit(Request $request, $id) {
        $toReturn = array();
        $toReturn['technology'] = Technologies::where('status',1)->where('id',$id)->first();
        return view('technology.edit')->with('toReturn',$toReturn);
    }

    public function editsave(Request $request) {
        $toReturn = array();
        $toReturn['request'] = $request->all();

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            // 'logo' => ['required'],
        ], [
            'name.required' => 'Name field is required.',
            // 'logo.required' => 'The logo field is required.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $technology = Technologies::find($request->id);
        $technology->name = $request->name;
        $technology->order = $request->order;
        $technology->description = $request->description;
        
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $destinationPath = public_path('assets/img/technology');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/technology'), $fileName);

            $technology->logo = $fileName;
        }
        $technology->save();
        session()->flash('success','Technology has been successfully Edited.');
        return redirect()->route('technologies');
        // echo"<pre>";
        // print_r($toReturn);exit;
    }

    public function delete(Request $request) {
        $technology = Technologies::find($request->id);
        $technology->status = 0;
        $technology->save();
        session()->flash('success','Technology has been successfully deleted.');
        return redirect()->route('technologies');
    }
}
