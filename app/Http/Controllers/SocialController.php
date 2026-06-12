<?php

namespace App\Http\Controllers;

use App\Models\Social;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SocialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $socials = Social::orderBy('order', 'ASC')->get();
        return view('socials.index', compact('socials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('socials.create');
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|image',
            'url' => 'required|string',
            'order' => 'required|integer',
        ]);
        $data = $request->only(['name', 'icon', 'url', 'status', 'order']);
        $path = public_path('assets/img/social');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('icon')) {
            $imageName = time() . '_image.' . $request->icon->extension();
            $request->icon->move($path, $imageName);
            $imagePath = 'assets/img/social/' . $imageName;
            $data['icon'] = $imagePath;
        }

        Social::create($data);
        return redirect()->route('socials.index')->with('success', 'social created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Social $social)
    {
        return response()->json($social);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Social $social)
    {
        return view('socials.edit', compact('social'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Social $social)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|image',
            'url' => 'required|string',
            'order' => 'required|integer',
        ]);

        $data = $request->only(['name', 'icon', 'url', 'status', 'order']);
        $path = public_path('assets/img/social');
        if ($request->hasFile('icon')) {
            if ($social->icon && File::exists($path . '/' . $social->icon)) {
                File::delete($path . '/' . $social->icon);
            }

            $imageName = time() . '_image.' . $request->icon->extension();
            $request->icon->move($path, $imageName);
            $imagePath = 'assets/img/social/' . $imageName;
            $data['icon'] = $imagePath;
        }
        //dd($data);
        $social->update($data);
        return redirect()->route('socials.index')->with('success', 'Social updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Social $social)
    {
        $social = Social::find($request->id);
        $social->status = 0;
        $social->save();

        return redirect()->route('socials.index')->with('success', 'Social deleted successfully.');
    }
}
