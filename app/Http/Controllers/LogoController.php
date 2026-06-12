<?php

namespace App\Http\Controllers;

use App\Models\Logo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class LogoController extends Controller
{
    public function index()
    {
        $logos = Logo::get();
        return view('logos.index', compact('logos'));
    }

    public function create()
    {
        $logos = Logo::all();
        return view('logos.create', compact('logos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'image']);

        $path = public_path('assets/img/logo');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/logo/' . $imageName;
            $data['image'] = $imagePath;
        }

        Logo::create($data);
        return redirect()->route('logos.index')->with('success', 'Logo created successfully.');
    }

    public function edit(Logo $logo)
    {
        return view('logos.edit', compact('logo'));
    }

    public function update(Request $request, Logo $logo)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'nullable',
            'image' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'status', 'image']);
        $path = public_path('assets/img/logo');

        if ($request->hasFile('image')) {
            if ($logo->image && File::exists($path . '/' . $logo->image)) {
                File::delete($path . '/' . $logo->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/logo/' . $imageName;
            $data['image'] = $imagePath;
        }
        $logo->update($data);
        return redirect()->route('logos.index')->with('success', 'Logo updated successfully.');
    }

    public function destroy(Logo $logo)
    {

        $logo->status = 0;
        $logo->save();

        return redirect()->route('logos.index')->with('success', 'Logo deleted successfully.');
    }
}
