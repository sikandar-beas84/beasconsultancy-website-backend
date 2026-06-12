<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class UsersController extends Controller
{
    public function index() {
        $toReturn = array();
        $toReturn['users'] = User::where('status',1)->orderBy('created_at','ASC')->get();
        // print_r($toReturn);exit;
        return view('manage-users.users')->with('toReturn',$toReturn);
    }

    public function add() {
        return view('manage-users.add');
        // $toReturn = array();
        // return $toReturn;
    }
    public function store(Request $request) {
        $toReturn = array();
        $toReturn['request'] = $request->all();

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'email' => ['required','email','unique:users'],
            'password' => ['required'],
            'phone' => ['nullable','digits:10']
        ], [
            'name.required' => 'Name field is required.',
            'email.required' => 'The Email field is required.',
            'email.unique' => 'The email has already been taken.',
            'password.required' => 'The password field is required.',
            'phone.digits' => 'Phone no. should be 10 digits.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->address = $request->address;
        $user->phone = $request->phone;
        if ($request->hasFile('profile_photo_path')) {
            $file = $request->file('profile_photo_path');
            $destinationPath = public_path('assets/img/user');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/user'), $fileName);

            $user->profile_photo_path = $fileName;
        }
        $user->save();
        session()->flash('success','User has been successfully added.');
        return redirect()->route('users');
        // echo"<pre>";
        // print_r($toReturn);exit;
    }

    public function edit(Request $request, $id) {
        $toReturn = array();
        $toReturn['user'] = User::where('status',1)->where('id',$id)->first();
        return view('manage-users.edit')->with('toReturn',$toReturn);
    }

    public function editsave(Request $request) {
        $toReturn = array();
        $toReturn['request'] = $request->all();

        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'email' => ['required','email','unique:users,email,'.$request->id],
            'phone' => ['nullable','digits:10']
        ], [
            'name.required' => 'Name field is required.',
            'email.required' => 'The Email field is required.',
            'phone.digits' => 'Phone no. should be 10 digits.',
        ]);
        if($validator->fails()){
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::find($request->id);
        $user->name = $request->name;
        $user->email = $request->email;
        if(!empty($request->password) && $request->password != '') {
            $user->password = Hash::make($request->password);
        }
        $user->address = $request->address;
        $user->phone = $request->phone;
        if ($request->hasFile('profile_photo_path')) {
            $file = $request->file('profile_photo_path');
            $destinationPath = public_path('assets/img/user');
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true); // true = recursive
            }
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('assets/img/user'), $fileName);

            $user->profile_photo_path = $fileName;
        }
        $user->save();
        session()->flash('success','User has been successfully Edited.');
        return redirect()->route('users');
        // echo"<pre>";
        // print_r($toReturn);exit;
    }

    public function delete(Request $request) {
        $user = User::find($request->id);
        $user->status = 0;
        $user->save();
        session()->flash('success','User has been successfully deleted.');
        return redirect()->route('users');
    }

    public function profile($id) {
        $toReturn = array();
        $user = User::where('status',1)->where('id',$id)->first();
        // print_r($toReturn);exit;
        return view('profile')->with('user',$user);
    }
}
