<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\Menu;
use App\Models\MenuContents;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::whereNull('parent_id')->with('children')->orderby('order','asc')->get();
        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('menus.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string',
            'order' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp',
            'parent_id' => 'nullable|exists:menus,id',
        ]);

        $parent_id = $request->parent_id;
        $order = $request->order;
        
        if(!empty($parent_id)){
            $childrens = Menu::where('parent_id', $parent_id)->get();
            $count_order = 0;
            foreach( $childrens as $value ){
                if($value->order == $order){
                    $count_order++;
                }
            }   
        }else{
            $childrens = Menu::where('parent_id', null)->get();
            $count_order = 0;
            foreach( $childrens as $value ){
                if($value->order == $order){
                    $count_order++;
                }
            }   
        }
        if( $count_order > 0 ){
            return redirect()->route('menus.create')->withInput()->with('ordererror', 'Order is already reserved.');
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $destinationPath = public_path('assets/img/menu');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/menu'), $fileName);
        }

        Menu::create([
            'name' => $request->name,
            'slug' => $request->slug,
            'order' => $request->order,
            'image' => !empty($fileName)? 'assets/img/menu/' . $fileName : '',
            'description' => $request->description,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('menus.index')->with('success', 'Menu created successfully.');
    }

    public function edit(Menu $menu)
    {
        $menus = Menu::where('id', '!=', $menu->id)->get(); // Exclude self to prevent parent_id=self
        return view('menus.edit', compact('menu', 'menus'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string',
            'order' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'parent_id' => 'nullable|exists:menus,id|not_in:'.$menu->id,
        ]);

        $parent_id = $request->parent_id;
        $order = $request->order;
        $result = Menu::where('id', $menu->id)->first();
        
        if(!empty($parent_id)){
            $childrens = Menu::where('parent_id', $parent_id)->get();
            $count_order = 0;
            if($result->order !== (int)$order){
                foreach( $childrens as $value ){
                    if($value->order == $order){
                        $count_order++;
                    }
                }
            }    
        }else{
            $childrens = Menu::where('parent_id', null)->get();
            $count_order = 0;
            if($result->order !== (int)$order){
                foreach( $childrens as $value ){
                    if($value->order == $order){
                        $count_order++;
                    }
                }
            }    
        }
        if( $count_order > 0 ){
            return redirect()->route('menus.edit', $menu->id)->withInput()->with('ordererror', 'Order is already reserved.');
        }
          
        if ($request->hasFile('image')) {
            // Delete old file if it exists
            $oldFile = public_path($menu->image);
            // if (file_exists($oldFile)) {
            //     unlink($oldFile); // delete the file
            // }
            if (File::exists($oldFile) && File::isFile($oldFile)) {
                unlink($oldFile);
            }

            $file = $request->file('image');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/menu'), $fileName);

            $menu->image = 'assets/img/menu/' . $fileName;
        }

        $menu->name = $request->name;
        $menu->slug = $request->slug;
        $menu->order = $request->order;
        $menu->description = $request->description;
        $menu->parent_id = $request->parent_id;
        $menu->save();

        return redirect()->route('menus.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('success', 'Menu deleted successfully.');
    }

    public function contents($id) {
        $toReturn = array();
        $toReturn['menu'] = Menu::where('id',$id)->first();
        $toReturn['menu_contents'] = MenuContents::where('menu_id',$id)->first();
        if(!empty($toReturn['menu_contents']->contents) && $toReturn['menu_contents']->contents != '') {
            $toReturn['menu_contents']->contents = json_decode($toReturn['menu_contents']->contents);
        }
        // echo"<pre>";print_r($toReturn);exit;
        return view('menus.add-menu-content')->with('toReturn',$toReturn);
    }
    public function storeContents(Request $request) {
        $toReturn = array();
        $toReturn['menu'] = $request->all();
        

        $validator = Validator::make($request->all(), [
            'title' => ['required'],
            'image' => ['nullable','image','mimes:jpg,png,jpeg,gif,svg,webp'],
        ], [
            'title.required' => 'Title field is required.',
            'image.image' => 'Imvalid Image.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $contents = array();
        if(!empty($request->extra_title)) {
            foreach ($request->extra_title as $i => $title) {
                $content_icon = $request->extra_edited_icon[$i] ?? null;
                $content_extra_image = $request->extra_edited_image[$i] ?? null;
                $content_extra_order = $request->extra_order[$i] ?? null;
                if ($request->hasFile("extra_icon.$i")) {
                    $file = $request->file("extra_icon.$i");
                    $destinationPath = public_path('assets/img/menu-content');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0755, true); // true = recursive
                    }
                    $fileName = time() . '_extra_icon' . $file->getClientOriginalName();
                    $file->move(public_path('assets/img/menu-content'), $fileName);
        
                    $content_icon = $fileName;
                }
                if ($request->hasFile("extra_image.$i")) {
                    $file = $request->file("extra_image.$i");
                    $destinationPath = public_path('assets/img/menu-content');
                    if (!File::exists($destinationPath)) {
                        File::makeDirectory($destinationPath, 0755, true); // true = recursive
                    }
                    $fileName = time() . '_extra_image' . $file->getClientOriginalName();
                    $file->move(public_path('assets/img/menu-content'), $fileName);
        
                    $content_extra_image = $fileName;
                }
                $contents[] = [
                    'extra_title' => $title,
                    'extra_description' => $request->extra_description[$i] ?? null,
                    'extra_icon' => $content_icon ?? null,
                    'extra_image' => $content_extra_image ?? null,
                    'extra_order' => $content_extra_order ?? null,
                ];
            }
        }
        // echo"<pre>";print_r($contents);exit;
        $menu_contents = MenuContents::where('menu_id',$request->menu_id)->first();
        if (empty($menu_contents)) {
            $content = new MenuContents();
        } else {
            $content = MenuContents::find($menu_contents->id);
        }
        
        $content->menu_id = $request->menu_id;
        $content->title = $request->title;
        $content->slug = $request->slug;
        $content->description = $request->description;
        $content->short_desc = $request->short_desc;
        $content->contents = json_encode($contents);
        
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');
            $destinationPath = public_path('assets/img/menu-content');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/menu-content'), $fileName);

            $content->icon = $fileName;
        }
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $destinationPath = public_path('assets/img/menu-content');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/menu-content'), $fileName);

            $content->image = $fileName;
        }
        if ($request->hasFile('banner')) {
            $file = $request->file('banner');
            $destinationPath = public_path('assets/img/menu-content');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/menu-content'), $fileName);
            
            $content->banner = $fileName;
        }
        $content->save();
        session()->flash('success','Contents has been successfully added.');
        return redirect()->route('menus.index');
        //return redirect()->route('menus.contents', $request->menu_id)->with('success', 'Update Successfull.')->with('toReturn',$toReturn);

        return view('menus.add-menu-content')->with('toReturn',$toReturn);
    }

    public function viewContents($id) {
        $toReturn = array();
        $toReturn['menu'] = Menu::where('id',$id)->first();
        $toReturn['menu_contents'] = MenuContents::where('menu_id',$id)->first();
        if(!empty($toReturn['menu_contents']->contents) && $toReturn['menu_contents']->contents != '') {
            $toReturn['menu_contents']->contents = json_decode($toReturn['menu_contents']->contents);
        }
        // echo"<pre>";print_r($toReturn);exit;
        return view('menus.view-menu-content')->with('toReturn',$toReturn);
    }
}
