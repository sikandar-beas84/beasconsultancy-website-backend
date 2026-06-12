<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ExpertController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $experts = Expert::get();
        return view('experts.index', compact('experts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $experts = Expert::all();
        return view('experts.create', compact('experts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:20480',
        ]);

        $data = $request->only(['title', 'image', 'description']);

        $path = public_path('assets/img/expert');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/expert/' . $imageName;
            $data['image'] = $imagePath;
        }

        $contents = array();
        if(!empty($request->extra_title)) {
            foreach ($request->extra_title as $i => $title) {

                if ($request->hasFile("extra_image.$i")) {

                    $file = $request->file("extra_image.$i");
                    $destinationPath = public_path('assets/img/expert');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0755, true); // true = recursive
                    }
                    $fileName = time() . '_extra_image' . $file->getClientOriginalName();
                    $file->move(public_path('assets/img/expert'), $fileName);
                    $ExtraImagePath = 'assets/img/expert/' . $fileName;
                    $content_extra_image = $ExtraImagePath;
                }
                $contents[] = [
                    'extra_title' => $title,
                    'extra_order' => $request->extra_order[$i] ?? null,
                    'extra_role' => $request->extra_role[$i] ?? null,
                    'extra_description' => $request->extra_description[$i] ?? null,
                    'extra_image' => $content_extra_image ?? null,
                    'extra_status' => 1,
                ];
                $data['contents'] = json_encode($contents);
            }
        }

        
        Expert::create($data);
        return redirect()->route('experts.index')->with('success', 'Expert created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Expert $expert)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Expert $expert)
    {

        $contents = json_decode($expert->contents);
        return view('experts.edit', compact('expert','contents'));
    }

    function returndup($array) 
    {
        $results = array();
        $duplicates = array();
        foreach ($array as $item) {
            if (in_array($item, $results)) {
                $duplicates[] = $item;
            }

            $results[] = $item;
        }

        return $duplicates;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Expert $expert)
    {
        $decode_data = json_decode($expert->contents);
        $new_arr = [];
        if(!empty($request->extra_title)) {
            foreach ($request->extra_title as $i => $title) {
                $extra_order = $request->extra_order[$i] ?? null;
                array_push($new_arr,$extra_order);
            }
        }
        $result = $this->returndup($new_arr);
        if( count($result) > 0 ){
            $extra_order = implode(',',$result);
            return redirect()->back()->with('error', $extra_order.' Order is already reserved.');
        }

        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,svg,webp|max:20480',
        ]);

        $data = $request->only(['title', 'image', 'description', 'status']);

        $path = public_path('assets/img/expert');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/expert/' . $imageName;
            $data['image'] = $imagePath;
        }

        $contents = array();
        if(!empty($request->extra_title)) {
            foreach ($request->extra_title as $i => $title) {
                $content_extra_image = $request->extra_edited_image[$i] ?? null;
                if ($request->hasFile("extra_image.$i")) {

                    $file = $request->file("extra_image.$i");
                    $destinationPath = public_path('assets/img/expert');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0755, true); // true = recursive
                    }
                    $fileName = time() . '_extra_image' . $file->getClientOriginalName();
                    $file->move(public_path('assets/img/expert'), $fileName);
                    $ExtraImagePath = 'assets/img/expert/' . $fileName;
                    $content_extra_image = $ExtraImagePath;
                }
                $contents[] = [
                    'extra_title' => $title,
                    'extra_role' => $request->extra_role[$i] ?? null,
                    'extra_order' => $request->extra_order[$i] ?? null,
                    'extra_description' => $request->extra_description[$i] ?? null,
                    'extra_status' => $request->extra_status[$i] ?? 0,
                    'extra_image' => $content_extra_image ?? null,
                ];
                $data['contents'] = json_encode($contents);
            }
        }
        //dd($data);
        $expert->update($data);
        return redirect()->route('experts.index')->with('success', 'Expert updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expert $expert)
    {
        $expert->status = 0;
        $expert->save();

        return redirect()->route('experts.index')->with('success', 'Expert deleted successfully.');
    }
}
