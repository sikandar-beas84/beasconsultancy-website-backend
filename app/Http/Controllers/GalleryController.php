<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    public function index()
    {
        $gallery = Gallery::where('status',1)->get();
        return view('gallery.index', compact('gallery'));
    }

    public function create()
    {
        return view('gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
            'image' => 'required|image',
        ]);

        $data = $request->only(['title', 'image','type','description','slug']);

        $path = public_path('assets/img/gallery');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/gallery/' . $imageName;
            $data['image'] = $imagePath;
        }

        Gallery::create($data);
        return redirect()->route('gallery_list')->with('success', 'Gallery created successfully.');
    }

    public function edit($id)
    {
        $gallery = Gallery::where('status',1)->where('id',$id)->first();
        return view('gallery.edit', compact('gallery'));
    }

    public function editsave(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
            'image' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'image','type','description','slug']);
        $path = public_path('assets/img/gallery');
        $gallery = Gallery::find($request->id);
        if ($request->hasFile('image')) {
            if ($gallery->image && File::exists($path . '/' . $gallery->image)) {
                File::delete($path . '/' . $gallery->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/gallery/' . $imageName;
            $data['image'] = $imagePath;
        }
        Gallery::where('id',$request->id)->update($data);
        return redirect()->route('gallery_list')->with('success', 'Gallery updated successfully.');
    }

    public function delete(Request $request)
    {
        $gallery = Gallery::find($request->id);
        $gallery->status = 0;
        $gallery->save();

        return redirect()->route('gallery_list')->with('success', 'Gallery deleted successfully.');
    }
}
