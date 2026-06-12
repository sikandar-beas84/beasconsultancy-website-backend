<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::where('status',1)->get();
        return view('blogs.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //return view('blogs.create');
        $blogs_order = Blog::where('status', 1)
    ->orderByDesc('order')
    ->value('order');

        return view('blogs.create', compact('blogs_order'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:blogs,slug',
            'order' => 'required|integer',
        ]);

        $order = $request->order;
        $results = Blog::where('status',1)->orderBy('order')->get();
        $count_order = 0;
        foreach( $results as $value ){
            if($value->order == $order){
                $count_order++;
            }
        }  
        if( $count_order > 0 ){
            return redirect()->route('blogs.create')->withInput()->with('ordererror', 'Order '.$order.' is already reserved.');
        }
        $blogs_order = Blog::where('status', 1)
            ->orderByDesc('order')
            ->value('order');
        //dd($blogs_order);
        $data = $request->only(['title', 'image','icon', 'short_desc','long_desc', 'slug', 'type', 'status','order', 'author_name', 'author_description', 'photo', 'banner', 'quote', 'description']);

        $path = public_path('assets/img/blog');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['image'] = $imagePath;
        }
        if ($request->hasFile('icon')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['icon'] = $imagePath;
        }
        if ($request->hasFile('photo')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['photo'] = $imagePath;
        }
        if ($request->hasFile('banner')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['banner'] = $imagePath;
        }

        Blog::create($data);
        return redirect()->route('blogs.index')->with('success', 'Created successfully.')->with('blogs_order', $blogs_order);;
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('blogs.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:blogs,slug,' . $blog->id,
            'order' => 'required|integer',
        ]);

        $order = $request->order;
        $blog_data = Blog::where('id', $blog->id)->first();
        $results = Blog::where('status',1)->orderBy('order')->get();
        $count_order = 0;
        if($blog_data->order !== (int)$order){
            foreach( $results as $value ){
                if($value->order == $order){
                    $count_order++;
                }
            }
        }
        if( $count_order > 0 ){
            return redirect()->route('blogs.edit', $blog->id)->withInput()->with('ordererror', 'Order '.$order.' is already reserved.');
        }
        
        $data = $request->only(['title', 'image','icon', 'short_desc','long_desc', 'slug', 'type', 'status','order', 'author_name', 'author_description', 'photo', 'banner', 'quote', 'description']);
        $path = public_path('assets/img/blog');
        $blog = Blog::find($request->id);
        if ($request->hasFile('image')) {
            if ($blog->image && File::exists($path . '/' . $blog->image)) {
                File::delete($path . '/' . $blog->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['image'] = $imagePath;
        }
        if ($request->hasFile('icon')) {
            if ($blog->icon && File::exists($path . '/' . $blog->icon)) {
                File::delete($path . '/' . $blog->icon);
            }

            $imageName = time() . '_image.' . $request->icon->extension();
            $request->icon->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['icon'] = $imagePath;
        }
        if ($request->hasFile('photo')) {
            if ($blog->photo && File::exists($path . '/' . $blog->photo)) {
                File::delete($path . '/' . $blog->photo);
            }

            $imageName = time() . '_image.' . $request->photo->extension();
            $request->photo->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['photo'] = $imagePath;
        }
        if ($request->hasFile('banner')) {
            if ($blog->banner && File::exists($path . '/' . $blog->banner)) {
                File::delete($path . '/' . $blog->banner);
            }

            $imageName = time() . '_image.' . $request->banner->extension();
            $request->banner->move($path, $imageName);
            $imagePath = 'assets/img/blog/' . $imageName;
            $data['banner'] = $imagePath;
        }
        Blog::where('id',$request->id)->update($data);
        return redirect()->route('blogs.index')->with('success', 'Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Blog $blog)
    {
        $blog = Blog::find($request->id);
        $blog->status = 0;
        $blog->save();

        return redirect()->route('blogs.index')->with('success', 'Deleted successfully.');
    }

    public function content($id) {
        $toReturn = array();
        //$toReturn['blog'] = Blog::where('id',$id)->first();
        $contents = BlogContent::where('blog_id',$id)->get();

        return view('blogs.content', compact('contents'));
    }
}
