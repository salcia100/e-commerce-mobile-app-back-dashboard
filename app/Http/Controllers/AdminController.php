<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Avatar;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users =User::all();
        $userCount = $users->count();
        $avatars = Avatar::all();

        return view('dashboard.admin', compact('users', 'userCount', 'avatars'));
    }

}
