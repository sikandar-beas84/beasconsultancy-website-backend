<?php

namespace App\Http\Controllers;

use App\Models\Seometa;
use App\Models\VisitorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SeometaController extends Controller
{
    public function index()
    {
        $seometas = Seometa::get();
        return view('seometas.index', compact('seometas'));
    }

    public function create()
    {
        $seometas = Seometa::all();
        return view('seometas.create', compact('seometas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'page_slug' => 'nullable|string',
            'page_name' => 'required|string',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'keyword' => 'nullable|string',
            'image' => 'nullable|image',
            'url' => 'nullable|string',
            'robots' => 'nullable|string',
            'publisheddate' => 'nullable|string',
            'author' => 'nullable|string',
        ]);

        $data = $request->only(['page_slug', 'page_name', 'title', 'description', 'keyword', 'image', 'url', 'robots', 'publisheddate', 'author']);

        $path = public_path('assets/img/seometa');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/seometa/' . $imageName;
            $data['image'] = $imagePath;
        }

        Seometa::create($data);
        return redirect()->route('seometas.index')->with('success', 'Seometa created successfully.');
    }

    public function edit(Seometa $seometa)
    {
        return view('seometas.edit', compact('seometa'));
    }

    public function update(Request $request, Seometa $seometa)
    {
        $request->validate([
            'page_slug' => 'nullable|string',
            'page_name' => 'required|string',
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'keyword' => 'nullable|string',
            'image' => 'nullable|image',
            'url' => 'nullable|string',
            'robots' => 'nullable|string',
            'publisheddate' => 'nullable|string',
            'author' => 'nullable|string',
        ]);

        $data = $request->only(['page_slug', 'page_name', 'title', 'description', 'keyword', 'image', 'url', 'robots', 'publisheddate', 'author']);
        $path = public_path('assets/img/seometa');

        if ($request->hasFile('image')) {
            if ($seometa->image && File::exists($path . '/' . $seometa->image)) {
                File::delete($path . '/' . $seometa->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/seometa/' . $imageName;
            $data['image'] = $imagePath;
        }
        $seometa->update($data);
        return redirect()->route('seometas.index')->with('success', 'Seometa updated successfully.');
    }

    public function destroy($id)
    {

        $seo = Seometa::findOrFail($id);

        // Check if image exists and delete from folder
        if ($seo->image && file_exists(public_path($seo->image))) {
            unlink(public_path($seo->image));
        }

        $seo->delete();

        return redirect()->route('seometas.index')->with('success', 'Seometa deleted successfully.');
    }

    public function getVisitorData()
    {
        $visitorLogs = VisitorLog::orderBy('id','desc')->get();
        return view('visitor-logs.index', compact('visitorLogs'));
    }
}
