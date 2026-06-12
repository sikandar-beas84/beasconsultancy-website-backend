<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::whereIn('status', [0, 1])->orderBy('order')->get();
        return view('careers.index', compact('careers'));
    }

    public function create()
    {
        $careers = Career::all();
        return view('careers.create', compact('careers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'role' => 'required',
            'level' => 'required',
            'responsibility' => 'nullable',
            'required_skills' => 'array',
            'required_skills.*' => 'required',
            'additional_skills' => 'array',
            'additional_skills.*' => 'nullable',
            'key_responsibilities' => 'array',
            'key_responsibilities.*' => 'nullable',
            'experience' => 'required',
            'location' => 'required',
            'vacancy' => 'required',
            'duration' => 'required',
            'joining_from' => 'required',
            'image' => 'nullable|image',
            'order' => 'required|integer',
        ]);

        

        $order = $request->order;
        $results = Career::where('status',1)->orderBy('order')->get();
        $count_order = 0;
        foreach( $results as $value ){
            if($value->order == $order){
                $count_order++;
            }
        }  
        if( $count_order > 0 ){
            return redirect()->route('careers.create')->withInput()->with('ordererror', 'Order is already reserved.');
        }

        $data = $request->only(['title', 'role', 'level', 'responsibility', 'description',  'image', 'required_skills', 'additional_skills', 'key_responsibilities', 'experience', 'location', 'vacancy', 'duration', 'joining_from', 'status', 'order']);
        
        $path = public_path('assets/img/career');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/career/' . $imageName;
            $data['image'] = $imagePath;
        }

        Career::create($data);
        return redirect()->route('careers.index')->with('success', 'Career created successfully.');
    }

    public function edit(Career $career)
    {
        return view('careers.edit', compact('career'));
    }

    public function update(Request $request, Career $career)
    {
        $request->validate([
            'title' => 'required',
            'role' => 'required',
            'level' => 'required',
            'responsibility' => 'nullable',
            'required_skills' => 'array',
            'required_skills.*' => 'required',
            'additional_skills' => 'array',
            'additional_skills.*' => 'nullable',
            'key_responsibilities' => 'array',
            'key_responsibilities.*' => 'nullable',
            'experience' => 'required',
            'location' => 'required',
            'vacancy' => 'required',
            'duration' => 'required',
            'joining_from' => 'required',
            'image' => 'nullable|image',
            'order' => 'required|integer',
        ]);

        $order = $request->order;
        $data = Career::where('status',1)->where('id', $career->id)->first();
        $results = Career::where('status',1)->orderBy('order')->get();
        $count_order = 0;
        if($data->order !== (int)$order){
            foreach( $results as $value ){
                if($value->order == $order){
                    $count_order++;
                }
            }
        }
        if( $count_order > 0 ){
            return redirect()->route('careers.edit', $career->id)->withInput()->with('ordererror', 'Order is already reserved.');
        }

        $data = $request->only(['title', 'role', 'level', 'responsibility', 'description',  'image', 'required_skills', 'additional_skills', 'key_responsibilities', 'experience', 'location', 'vacancy', 'duration', 'joining_from', 'status', 'order']);

        $path = public_path('assets/img/career');

        if ($request->hasFile('image')) {
            if ($career->image && File::exists($path . '/' . $career->image)) {
                File::delete($path . '/' . $career->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/career/' . $imageName;
            $data['image'] = $imagePath;
        }

        $career->update($data);
        return redirect()->route('careers.index')->with('success', 'Career updated successfully.');
    }

    public function destroy(Career $career)
    {
        // $path = public_path('assets/img/career');

        // if ($career->image && File::exists($path . '/' . $career->image)) {
        //     File::delete($path . '/' . $career->image);
        // }

        // if ($career->logo && File::exists($path . '/' . $career->logo)) {
        //     File::delete($path . '/' . $career->logo);
        // }

        // $career->delete();

        $career->status = 0;
        $career->save();

        return redirect()->route('careers.index')->with('success', 'Career deleted successfully.');
    }
}
