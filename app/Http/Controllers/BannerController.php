<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::where('status', 1)->orderBy('order','asc')->get();
        return view('banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $banners = Banner::all();
        return view('banners.create', compact('banners'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->image);

        $request->validate([
            'title' => 'required|string|min:3|max:255',
            'slug' => 'required|string',
            'order' => 'required|integer',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        
        $order = $request->order;
        $results = Banner::where('status',1)->orderBy('order')->get();
        $count_order = 0;
        foreach( $results as $value ){
            if($value->order == $order){
                $count_order++;
            }
        }  
        if( $count_order > 0 ){
            return redirect()->route('banners.create')->withInput()->with('ordererror', 'Order is already reserved.');
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/banner'), $fileName);
        }

        Banner::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'order' => $request->order,
            'image' => !empty($fileName)? 'assets/img/banner/' . $fileName : '',
            'description' => $request->description,
        ]);
    
        return redirect()->route('banners.index')->with('success', 'Banner created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner)
    {
        return view('banners.edit', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {

        $request->validate([
            'title' => 'required|string|min:3|max:255',
            'slug' => 'required|string',
            'order' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);
        
        $order = $request->order;
        $data = Banner::where('status',1)->where('id', $banner->id)->first();
        $results = Banner::where('status',1)->orderBy('order')->get();
        $count_order = 0;
        if($data->order !== (int)$order){
            foreach( $results as $value ){
                if($value->order == $order){
                    $count_order++;
                }
            }
        }
        if( $count_order > 0 ){
            return redirect()->route('banners.edit', $banner->id)->withInput()->with('ordererror', 'Order is already reserved.');
        }

        if ($request->hasFile('image')) {
            // Delete old file if it exists
            $oldFile = public_path($banner->image);
            if (file_exists($oldFile)) {
                unlink($oldFile); // delete the file
            }

            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/banner'), $fileName);

            $banner->image = 'assets/img/banner/' . $fileName;
        }

        $banner->title = $request->title;
        $banner->slug = $request->slug;
        $banner->order = $request->order;
        $banner->description = $request->description;
        $banner->save();
    
        return redirect()->route('banners.index')->with('success', 'Banner updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        // Storage::disk('public')->delete($banner->image);
        // $banner->delete();

        $banner->status = 0;
        $banner->save();

        return back()->with('success', 'Banner deleted successfully.');
    }
}
