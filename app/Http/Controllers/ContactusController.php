<?php

namespace App\Http\Controllers;

use App\Models\Contactus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ContactusController extends Controller
{
    public function index()
    {
        $contactuses = Contactus::get();
        return view('contactuses.index', compact('contactuses'));
    }

    public function create()
    {
        $contactuses = Contactus::all();
        return view('contactuses.create', compact('contactuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'short_desc' => 'nullable',
            'long_desc' => 'nullable',
            'contactname' => 'nullable',
            'email' => 'nullable',
            'mobile' => 'nullable',
            'phone' => 'nullable',
            'url' => 'nullable',
            'address' => 'nullable',
            'slug' => 'nullable',
            'image' => 'nullable|image',
            'banner' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'short_desc', 'long_desc', 'contactname', 'email', 'mobile', 'phone', 'url', 'address', 'slug']);

        $path = public_path('assets/img/contactus');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/contactus/' . $imageName;
            $data['image'] = $imagePath;
        }

        if ($request->hasFile('banner')) {
            $bannerName = time() . '_banner.' . $request->banner->extension();
            $request->banner->move($path, $bannerName);
            $bannerPath = 'assets/img/contactus/' . $bannerName;
            $data['banner'] = $bannerPath;
        }

        Contactus::create($data);
        return redirect()->route('contactuses.index')->with('success', 'Contactus created successfully.');
    }

    public function edit(Contactus $contactus)
    {
        return view('contactuses.edit', compact('contactus'));
    }

    public function update(Request $request, Contactus $contactus)
    {
        $request->validate([
            'title' => 'required',
            'short_desc' => 'nullable',
            'long_desc' => 'nullable',
            'contactname' => 'nullable',
            'email' => 'nullable',
            'mobile' => 'nullable',
            'phone' => 'nullable',
            'url' => 'nullable',
            'address' => 'nullable',
            'slug' => 'nullable',
            'status' => 'nullable',
            'image' => 'nullable|image',
            'banner' => 'nullable|image',
        ]);

        $data = $request->only(['title', 'short_desc', 'long_desc', 'contactname', 'email', 'mobile', 'phone', 'url', 'address', 'slug', 'status']);

        $path = public_path('assets/img/contactus');

        if ($request->hasFile('image')) {
            if ($contactus->image && File::exists($path . '/' . $contactus->image)) {
                File::delete($path . '/' . $contactus->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/contactus/' . $imageName;
            $data['image'] = $imagePath;
        }

        if ($request->hasFile('banner')) {
            if ($contactus->banner && File::exists($path . '/' . $contactus->banner)) {
                File::delete($path . '/' . $contactus->banner);
            }

            $bannerName = time() . '_banner.' . $request->banner->extension();
            $request->banner->move($path, $bannerName);
            $bannerPath = 'assets/img/contactus/' . $bannerName;
            $data['banner'] = $bannerPath;
        }

        $contactus->update($data);
        return redirect()->route('contactuses.index')->with('success', 'Contactus updated successfully.');
    }

    public function destroy(Contactus $contactus)
    {

        $contactus->status = 0;
        $contactus->save();

        return redirect()->route('contactuses.index')->with('success', 'Contactus deleted successfully.');
    }
}
