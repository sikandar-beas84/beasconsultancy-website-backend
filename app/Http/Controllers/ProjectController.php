<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('order','desc')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        $projects = Project::all();
        return view('projects.create', compact('projects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'business_need' => 'nullable',
            'beas_solution' => 'nullable',
            'benefits_to_the_customer' => 'nullable',
            'technology_platform' => 'array',
            'technology_platform.*' => 'required',
            'image' => 'nullable|image',
            'samplescreen' => 'nullable|image',
            'order' => 'required|integer',
            'short_desc' => 'nullable',
            'long_desc' => 'nullable',
        ]);

        $order = $request->order;
        $results = Project::where('status',1)->orderBy('order')->get();
        $count_order = 0;
        foreach( $results as $value ){
            if($value->order == $order){
                $count_order++;
            }
        }  
        if( $count_order > 0 ){
            return redirect()->route('projects.create')->withInput()->with('ordererror', 'Order is already reserved.');
        }

        $data = $request->only(['title', 'business_need', 'beas_solution', 'benefits_to_the_customer', 'technology_platform', 'order', 'slug', 'short_desc', 'long_desc']);

        $path = public_path('assets/img/project');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/project/' . $imageName;
            $data['image'] = $imagePath;
        }
        if ($request->hasFile('samplescreen')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/project/' . $imageName;
            $data['samplescreen'] = $imagePath;
        }

        Project::create($data);
        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required',
            'business_need' => 'nullable',
            'beas_solution' => 'nullable',
            'benefits_to_the_customer' => 'nullable',
            'technology_platform' => 'array',
            'technology_platform.*' => 'required',
            'image' => 'nullable|image',
            'samplescreen' => 'nullable|image',
            'order' => 'required|integer',
            'short_desc' => 'nullable',
            'long_desc' => 'nullable',
        ]);

        // $order = $request->order;
        // $data = Project::where('id', $project->id)->first();
        // $results = Project::where('status',1)->orderBy('order')->get();
        // $count_order = 0;
        // if($data->order !== (int)$order){
        //     foreach( $results as $value ){
        //         if($value->order == $order){
        //             $count_order++;
        //         }
        //     }
        // }
        // if( $count_order > 0 ){
        //     return redirect()->route('projects.edit', $project->id)->withInput()->with('ordererror', 'Order is already reserved.');
        // }

        $data = $request->only(['title', 'business_need', 'beas_solution', 'benefits_to_the_customer', 'technology_platform', 'order', 'status', 'slug', 'short_desc', 'long_desc']);

        $path = public_path('assets/img/project');

        if ($request->hasFile('image')) {
            if ($project->image && File::exists($path . '/' . $project->image)) {
                File::delete($path . '/' . $project->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/project/' . $imageName;
            $data['image'] = $imagePath;
        }

        if ($request->hasFile('samplescreen')) {
            if ($project->samplescreen && File::exists($path . '/' . $project->samplescreen)) {
                File::delete($path . '/' . $project->samplescreen);
            }

            $imageName = time() . '_image.' . $request->samplescreen->extension();
            $request->samplescreen->move($path, $imageName);
            $imagePath = 'assets/img/project/' . $imageName;
            $data['samplescreen'] = $imagePath;
        }

        $project->update($data);
        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {

        $project->status = 0;
        $project->save();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
