<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Client;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;

class dashboardController extends Controller
{
    public function index() {
        $toReturn = array();
        $toReturn['user_count'] = User::where('status',1)->count();
        $toReturn['menu_count'] = Menu::where('status',1)->whereNull('parent_id')->count();
        $toReturn['career_count'] = Career::where('status',1)->count();
        $toReturn['client_count'] = Client::where('type',1)->where('status',1)->count();
        return view('dashboard', compact('toReturn'));
    }
}
