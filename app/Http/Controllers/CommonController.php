<?php

namespace App\Http\Controllers;

use App\Models\Common;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CommonController extends Controller
{
    public function index()
    {
        $common = Common::where('status',1)->get();
        return view('common.index', compact('common'));
    }

    public function create()
    {
        return view('common.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $data = $request->only(['title', 'image','icon', 'short_desc','long_desc', 'slug', 'type', 'status']);

        $path = public_path('assets/img/common');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/common/' . $imageName;
            $data['image'] = $imagePath;
        }
        if ($request->hasFile('icon')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/common/' . $imageName;
            $data['icon'] = $imagePath;
        }

        Common::create($data);
        return redirect()->route('common_list')->with('success', 'Created successfully.');
    }

    public function edit($id)
    {
        $common = Common::where('status',1)->where('id',$id)->first();
        return view('common.edit', compact('common'));
    }

    public function editsave(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $data = $request->only(['title', 'image','icon', 'short_desc','long_desc', 'slug', 'type', 'status']);
        $path = public_path('assets/img/common');
        $common = Common::find($request->id);
        if ($request->hasFile('image')) {
            if ($common->image && File::exists($path . '/' . $common->image)) {
                File::delete($path . '/' . $common->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/common/' . $imageName;
            $data['image'] = $imagePath;
        }
        if ($request->hasFile('icon')) {
            if ($common->icon && File::exists($path . '/' . $common->icon)) {
                File::delete($path . '/' . $common->icon);
            }

            $imageName = time() . '_image.' . $request->icon->extension();
            $request->icon->move($path, $imageName);
            $imagePath = 'assets/img/common/' . $imageName;
            $data['icon'] = $imagePath;
        }
        Common::where('id',$request->id)->update($data);
        return redirect()->route('common_list')->with('success', 'Updated successfully.');
    }

    public function delete(Request $request)
    {
        $common = Common::find($request->id);
        $common->status = 0;
        $common->save();

        return redirect()->route('common_list')->with('success', 'Deleted successfully.');
    }
}
