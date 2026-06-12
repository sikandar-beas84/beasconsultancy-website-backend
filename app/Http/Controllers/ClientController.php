<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::where('status',1)->orderBy('order')->get();
        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $clients = Client::all();
        return view('clients.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|integer',
            'name' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image',
            'logo' => 'nullable|image',
            'order' => 'required|integer',
        ]);

        $type = $request->type;
        $order = $request->order;
        if( $type == 1 ){
            $results = Client::where('status',1)->where('type',1)->get();
            $count_order = 0;
            foreach( $results as $value ){
                if($value->order == $order){
                    $count_order++;
                }
            }  
            if( $count_order > 0 ){
                return redirect()->route('clients.create')->withInput()->with('ordererror', 'Order is already reserved for Client.');
            }
        }else{
            $results = Client::where('status',1)->where('type',2)->get();
            $count_order = 0;
            foreach( $results as $value ){
                if($value->order == $order){
                    $count_order++;
                }
            }  
            if( $count_order > 0 ){
                return redirect()->route('clients.create')->withInput()->with('ordererror', 'Order is already reserved for Partner.');
            }
        }

        $data = $request->only(['name', 'title', 'description', 'order', 'type']);

        $path = public_path('assets/img/client');
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true); // true = recursive
        }
        if ($request->hasFile('image')) {
            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/client/' . $imageName;
            $data['image'] = $imagePath;
        }

        if ($request->hasFile('logo')) {
            $logoName = time() . '_logo.' . $request->logo->extension();
            $request->logo->move($path, $logoName);
            $logoPath = 'assets/img/client/' . $logoName;
            $data['logo'] = $logoPath;
        }

        Client::create($data);
        return redirect()->route('clients.index')->with('success', 'Client created successfully.');
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'type' => 'required|integer',
            'name' => 'required',
            'title' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image',
            'logo' => 'nullable|image',
            'order' => 'required|integer',
        ]);

        $type = $request->type;
        $order = $request->order;
        if( $type == 1 ){
            $data = Client::where('status',1)->where('id', $client->id)->first();
            $results = Client::where('status',1)->where('type',1)->get();
            $count_order = 0;
            if($data->order !== (int)$order){
                foreach( $results as $value ){
                    if($value->order == $order){
                        $count_order++;
                    }
                }
            }
            if( $count_order > 0 ){
                return redirect()->route('clients.edit', $client->id)->withInput()->with('ordererror', 'Order is already reserved for Client.');
            }
        }else{
            $data = Client::where('status',1)->where('id', $client->id)->first();
            $results = Client::where('status',1)->where('type',2)->get();
            $count_order = 0;
            if($data->order !== (int)$order){
                foreach( $results as $value ){
                    if($value->order == $order){
                        $count_order++;
                    }
                }
            }
            if( $count_order > 0 ){
                return redirect()->route('clients.edit', $client->id)->withInput()->with('ordererror', 'Order is already reserved for Partner.');
            }
        }

        $data = $request->only(['name', 'title', 'description', 'order', 'type']);

        $path = public_path('assets/img/client');

        if ($request->hasFile('image')) {
            if ($client->image && File::exists($path . '/' . $client->image)) {
                File::delete($path . '/' . $client->image);
            }

            $imageName = time() . '_image.' . $request->image->extension();
            $request->image->move($path, $imageName);
            $imagePath = 'assets/img/client/' . $imageName;
            $data['image'] = $imagePath;
        }

        if ($request->hasFile('logo')) {
            if ($client->logo && File::exists($path . '/' . $client->logo)) {
                File::delete($path . '/' . $client->logo);
            }

            $logoName = time() . '_logo.' . $request->logo->extension();
            $request->logo->move($path, $logoName);
            $logoPath = 'assets/img/client/' . $logoName;
            $data['logo'] = $logoPath;
        }

        $client->update($data);
        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client)
    {
        // $path = public_path('assets/img/client');

        // if ($client->image && File::exists($path . '/' . $client->image)) {
        //     File::delete($path . '/' . $client->image);
        // }

        // if ($client->logo && File::exists($path . '/' . $client->logo)) {
        //     File::delete($path . '/' . $client->logo);
        // }

        // $client->delete();

        $client->status = 0;
        $client->save();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }
}
